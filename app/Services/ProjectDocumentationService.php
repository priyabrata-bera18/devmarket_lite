<?php

namespace App\Services;

use App\Models\Project;
use App\Models\ProjectDocumentation;
use App\Models\ProjectDocumentationFile;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProjectDocumentationService
{
    /**
     * Validation rules for documentation fields and file uploads.
     */
    public static function validationRules(): array
    {
        return [
            'doc_installation_guide' => 'nullable|string|max:50000',
            'doc_user_guide' => 'nullable|string|max:50000',
            'doc_known_issues' => 'nullable|string|max:10000',
            'doc_setup_video_url' => [
                'nullable',
                'url',
                'max:500',
                function (string $attribute, mixed $value, \Closure $fail) {
                    if (empty($value)) {
                        return;
                    }
                    $host = strtolower((string) parse_url((string) $value, PHP_URL_HOST));
                    $allowedHosts = ['youtube.com', 'www.youtube.com', 'youtu.be', 'vimeo.com', 'player.vimeo.com'];
                    if (!in_array($host, $allowedHosts, true)) {
                        $fail('The setup video URL must be from an approved platform (YouTube or Vimeo).');
                    }
                },
            ],
            'doc_tech_req' => 'nullable|array',
            'doc_tech_req.project_type' => 'nullable|string|in:web_application,mobile_application,desktop_application,api_service,game_project,wordpress_plugin_theme,library_package,automation_script,other_software',
            'doc_tech_req.languages' => 'nullable|array|max:15',
            'doc_tech_req.languages.*.name' => 'nullable|string|max:80',
            'doc_tech_req.languages.*.version' => 'nullable|string|max:40',
            'doc_tech_req.frameworks' => 'nullable|array|max:15',
            'doc_tech_req.frameworks.*.name' => 'nullable|string|max:80',
            'doc_tech_req.frameworks.*.version' => 'nullable|string|max:40',
            'doc_tech_req.databases' => 'nullable|array|max:10',
            'doc_tech_req.databases.*.name' => 'nullable|string|max:80',
            'doc_tech_req.databases.*.version' => 'nullable|string|max:40',
            'doc_tech_req.runtime' => 'nullable|array',
            'doc_tech_req.runtime.environment' => 'nullable|string|max:120',
            'doc_tech_req.runtime.version' => 'nullable|string|max:60',
            'doc_tech_req.runtime.platforms' => 'nullable|string|max:200',
            'doc_tech_req.runtime.os' => 'nullable|string|max:200',
            'doc_tech_req.tools' => 'nullable|array|max:20',
            'doc_tech_req.tools.*' => 'nullable|string|max:100',
            'doc_tech_req.hardware' => 'nullable|array',
            'doc_tech_req.hardware.ram' => 'nullable|string|max:80',
            'doc_tech_req.hardware.cpu' => 'nullable|string|max:120',
            'doc_tech_req.hardware.gpu' => 'nullable|string|max:120',
            'doc_tech_req.hardware.storage' => 'nullable|string|max:80',
            'doc_tech_req.additional' => 'nullable|array',
            'doc_tech_req.additional.external_services' => 'nullable|string|max:500',
            'doc_tech_req.additional.api_dependencies' => 'nullable|string|max:500',
            'doc_tech_req.additional.special_config' => 'nullable|string|max:1000',
            'doc_tech_req.other_requirements' => 'nullable|array|max:20',
            'doc_tech_req.other_requirements.*' => 'nullable|string|max:255',
            // Legacy flat fields (backward compatibility)
            'doc_tech_req.language' => 'nullable|string|max:120',
            'doc_tech_req.framework' => 'nullable|string|max:120',
            'doc_tech_req.framework_version' => 'nullable|string|max:60',
            'doc_tech_req.php_version' => 'nullable|string|max:60',
            'doc_tech_req.database' => 'nullable|string|max:120',
            'doc_tech_req.node_version' => 'nullable|string|max:60',
            'doc_tech_req.composer_required' => 'nullable|in:0,1',
            'doc_tech_req.other_dependencies' => 'nullable|string|max:2000',
            'doc_readme_file' => [
                'nullable',
                'file',
                'max:2048',
                function (string $attribute, mixed $value, \Closure $fail) {
                    if (!$value instanceof UploadedFile) {
                        return;
                    }
                    $ext = strtolower($value->getClientOriginalExtension());
                    $mime = strtolower((string) $value->getMimeType());
                    $allowedMimes = ['text/plain', 'text/markdown', 'text/x-markdown', 'application/octet-stream'];
                    if (!in_array($ext, ['md', 'markdown', 'txt'], true) || !in_array($mime, $allowedMimes, true)) {
                        $fail('The README file must be a valid Markdown (.md) or text file.');
                    }
                },
            ],
            'doc_pdf_file' => 'nullable|file|mimetypes:application/pdf|mimes:pdf|max:10240',
            'doc_screenshots' => 'nullable|array|max:8',
            'doc_screenshots.*' => 'image|mimes:jpeg,png,jpg,webp|max:4096',
            'remove_doc_readme' => 'nullable|in:0,1',
            'remove_doc_pdf' => 'nullable|in:0,1',
            'remove_doc_screenshots' => 'nullable|array',
            'remove_doc_screenshots.*' => 'integer',
        ];
    }

    /**
     * Sanitize rich-text / markdown HTML input to prevent stored XSS.
     */
    public function sanitizeContent(?string $content): ?string
    {
        if ($content === null) {
            return null;
        }
        $trimmed = trim($content);
        if ($trimmed === '') {
            return null;
        }

        // Strip dangerous tags and inline event handlers
        $clean = preg_replace('#<(script|iframe|object|embed|style|form|input)[^>]*>.*?</\1>#is', '', $trimmed);
        $clean = preg_replace('#<(script|iframe|object|embed|style|form|input)[^>]*?/?>#is', '', (string) $clean);
        $clean = preg_replace('/\son[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', (string) $clean);
        $clean = preg_replace('/javascript\s*:/i', '', (string) $clean);

        return strip_tags(
            (string) $clean,
            '<p><br><b><strong><i><em><u><code><pre><ul><ol><li><h1><h2><h3><h4><blockquote><a>'
        );
    }

    /**
     * Persist or update documentation and private files inside an active DB transaction.
     *
     * @param  array<int, string>  $filesToDeleteAfterCommit
     */
    public function sync(Request $request, Project $project, array &$filesToDeleteAfterCommit): void
    {
        $existingDoc = $project->documentation;

        $techReqInput = $request->input('doc_tech_req', []);
        $techReq = $existingDoc?->technical_requirements ?? [];
        if (is_array($techReqInput) && !empty($techReqInput)) {
            $sanitizeStr = fn ($v) => is_string($v) ? trim(strip_tags($v)) : null;

            $languages = collect($techReqInput['languages'] ?? [])
                ->filter(fn ($row) => is_array($row) && !empty(trim((string) ($row['name'] ?? ''))))
                ->map(fn ($row) => [
                    'name' => $sanitizeStr($row['name']),
                    'version' => $sanitizeStr($row['version'] ?? ''),
                ])->values()->all();

            if (empty($languages) && !empty($techReqInput['language'])) {
                $languages[] = [
                    'name' => $sanitizeStr($techReqInput['language']),
                    'version' => $sanitizeStr($techReqInput['php_version'] ?? ''),
                ];
            }

            $frameworks = collect($techReqInput['frameworks'] ?? [])
                ->filter(fn ($row) => is_array($row) && !empty(trim((string) ($row['name'] ?? ''))))
                ->map(fn ($row) => [
                    'name' => $sanitizeStr($row['name']),
                    'version' => $sanitizeStr($row['version'] ?? ''),
                ])->values()->all();

            if (empty($frameworks) && !empty($techReqInput['framework'])) {
                $frameworks[] = [
                    'name' => $sanitizeStr($techReqInput['framework']),
                    'version' => $sanitizeStr($techReqInput['framework_version'] ?? ''),
                ];
            }

            $databases = collect($techReqInput['databases'] ?? [])
                ->filter(fn ($row) => is_array($row) && !empty(trim((string) ($row['name'] ?? ''))))
                ->map(fn ($row) => [
                    'name' => $sanitizeStr($row['name']),
                    'version' => $sanitizeStr($row['version'] ?? ''),
                ])->values()->all();

            if (empty($databases) && !empty($techReqInput['database'])) {
                $databases[] = [
                    'name' => $sanitizeStr($techReqInput['database']),
                    'version' => '',
                ];
            }

            $tools = collect($techReqInput['tools'] ?? [])
                ->map(fn ($t) => $sanitizeStr($t))
                ->filter(fn ($t) => !empty($t))
                ->values()->all();

            $otherReqs = collect($techReqInput['other_requirements'] ?? [])
                ->map(fn ($r) => $sanitizeStr($r))
                ->filter(fn ($r) => !empty($r))
                ->values()->all();

            $techReq = array_filter([
                'project_type' => $techReqInput['project_type'] ?? ($techReq['project_type'] ?? 'web_application'),
                'languages' => $languages ?: ($techReq['languages'] ?? []),
                'frameworks' => $frameworks ?: ($techReq['frameworks'] ?? []),
                'databases' => $databases ?: ($techReq['databases'] ?? []),
                'runtime' => array_filter([
                    'environment' => $sanitizeStr($techReqInput['runtime']['environment'] ?? null),
                    'version' => $sanitizeStr($techReqInput['runtime']['version'] ?? null),
                    'platforms' => $sanitizeStr($techReqInput['runtime']['platforms'] ?? null),
                    'os' => $sanitizeStr($techReqInput['runtime']['os'] ?? null),
                ]),
                'tools' => $tools ?: ($techReq['tools'] ?? []),
                'hardware' => array_filter([
                    'ram' => $sanitizeStr($techReqInput['hardware']['ram'] ?? null),
                    'cpu' => $sanitizeStr($techReqInput['hardware']['cpu'] ?? null),
                    'gpu' => $sanitizeStr($techReqInput['hardware']['gpu'] ?? null),
                    'storage' => $sanitizeStr($techReqInput['hardware']['storage'] ?? null),
                ]),
                'additional' => array_filter([
                    'external_services' => $sanitizeStr($techReqInput['additional']['external_services'] ?? null),
                    'api_dependencies' => $sanitizeStr($techReqInput['additional']['api_dependencies'] ?? null),
                    'special_config' => $sanitizeStr($techReqInput['additional']['special_config'] ?? null),
                ]),
                'other_requirements' => $otherReqs ?: ($techReq['other_requirements'] ?? []),
                // Preserve legacy keys when submitted for backward compatibility
                'language' => $sanitizeStr($techReqInput['language'] ?? ($techReq['language'] ?? null)),
                'framework' => $sanitizeStr($techReqInput['framework'] ?? ($techReq['framework'] ?? null)),
                'framework_version' => $sanitizeStr($techReqInput['framework_version'] ?? ($techReq['framework_version'] ?? null)),
                'php_version' => $sanitizeStr($techReqInput['php_version'] ?? ($techReq['php_version'] ?? null)),
                'database' => $sanitizeStr($techReqInput['database'] ?? ($techReq['database'] ?? null)),
                'node_version' => $sanitizeStr($techReqInput['node_version'] ?? ($techReq['node_version'] ?? null)),
                'composer_required' => isset($techReqInput['composer_required'])
                    ? (bool) $techReqInput['composer_required']
                    : ($techReq['composer_required'] ?? null),
                'other_dependencies' => $sanitizeStr($techReqInput['other_dependencies'] ?? ($techReq['other_dependencies'] ?? null)),
            ], fn ($v) => $v !== null && $v !== []);
        }

        $hasAnyDocInput = $request->hasAny([
            'doc_installation_guide',
            'doc_user_guide',
            'doc_known_issues',
            'doc_setup_video_url',
            'doc_tech_req',
        ]);

        if ($hasAnyDocInput || $existingDoc) {
            ProjectDocumentation::updateOrCreate(
                ['project_id' => $project->id],
                [
                    'installation_guide' => $request->has('doc_installation_guide')
                        ? $this->sanitizeContent($request->input('doc_installation_guide'))
                        : $existingDoc?->installation_guide,
                    'technical_requirements' => !empty($techReq) ? $techReq : $existingDoc?->technical_requirements,
                    'user_guide' => $request->has('doc_user_guide')
                        ? $this->sanitizeContent($request->input('doc_user_guide'))
                        : $existingDoc?->user_guide,
                    'setup_video_url' => $request->has('doc_setup_video_url')
                        ? ($request->input('doc_setup_video_url') ?: null)
                        : $existingDoc?->setup_video_url,
                    'known_issues' => $request->has('doc_known_issues')
                        ? $this->sanitizeContent($request->input('doc_known_issues'))
                        : $existingDoc?->known_issues,
                ]
            );
        }

        // Handle README removal or replacement
        if ($request->input('remove_doc_readme') === '1') {
            $this->queueDeleteByType($project, ProjectDocumentationFile::TYPE_README, $filesToDeleteAfterCommit);
        }
        if ($request->hasFile('doc_readme_file')) {
            $this->queueDeleteByType($project, ProjectDocumentationFile::TYPE_README, $filesToDeleteAfterCommit);
            $this->storeFile($project, $request->file('doc_readme_file'), ProjectDocumentationFile::TYPE_README, 'md');
        }

        // Handle PDF removal or replacement
        if ($request->input('remove_doc_pdf') === '1') {
            $this->queueDeleteByType($project, ProjectDocumentationFile::TYPE_PDF, $filesToDeleteAfterCommit);
        }
        if ($request->hasFile('doc_pdf_file')) {
            $this->queueDeleteByType($project, ProjectDocumentationFile::TYPE_PDF, $filesToDeleteAfterCommit);
            $this->storeFile($project, $request->file('doc_pdf_file'), ProjectDocumentationFile::TYPE_PDF, 'pdf');
        }

        // Handle documentation screenshot removals
        $removeScreenshotIds = $request->input('remove_doc_screenshots', []);
        if (is_array($removeScreenshotIds) && !empty($removeScreenshotIds)) {
            $toRemove = $project->documentationFiles()
                ->where('file_type', ProjectDocumentationFile::TYPE_SCREENSHOT)
                ->whereIn('id', $removeScreenshotIds)
                ->get();
            foreach ($toRemove as $file) {
                $filesToDeleteAfterCommit[] = $file->file_path;
                $file->delete();
            }
        }

        // Handle new documentation screenshots
        if ($request->hasFile('doc_screenshots')) {
            foreach ($request->file('doc_screenshots') as $shot) {
                if ($shot instanceof UploadedFile && $shot->isValid()) {
                    $ext = strtolower($shot->getClientOriginalExtension() ?: 'png');
                    $this->storeFile($project, $shot, ProjectDocumentationFile::TYPE_SCREENSHOT, $ext);
                }
            }
        }
    }

    protected function queueDeleteByType(Project $project, string $type, array &$filesToDeleteAfterCommit): void
    {
        $existing = $project->documentationFiles()->where('file_type', $type)->get();
        foreach ($existing as $file) {
            $filesToDeleteAfterCommit[] = $file->file_path;
            $file->delete();
        }
    }

    protected function storeFile(Project $project, UploadedFile $file, string $type, string $safeExt): ProjectDocumentationFile
    {
        $directory = "project-documentation/{$project->id}";
        $serverFilename = $type . '_' . time() . '_' . Str::random(16) . '.' . $safeExt;
        $storedPath = $file->storeAs($directory, $serverFilename, 'local');

        return ProjectDocumentationFile::create([
            'project_id' => $project->id,
            'file_type' => $type,
            'original_name' => Str::limit(basename($file->getClientOriginalName()), 240, ''),
            'file_path' => $storedPath,
            'mime_type' => (string) ($file->getMimeType() ?: 'application/octet-stream'),
            'file_size' => (int) $file->getSize(),
        ]);
    }

    public function deleteStoredFiles(array $paths): void
    {
        foreach ($paths as $path) {
            if (!empty($path) && Storage::disk('local')->exists($path)) {
                Storage::disk('local')->delete($path);
            }
        }
    }
}
