<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Log;
use ZipArchive;

class ProjectTechnologyDetector
{
    /** Limits for safe in-memory or stream-based ZIP inspection */
    protected const MAX_FILES_IN_ZIP = 50000;
    protected const MAX_ENTRY_UNCOMPRESSED_SIZE = 5 * 1024 * 1024; // 5 MB per individual file inspected
    protected const MAX_TOTAL_UNCOMPRESSED_SIZE = 250 * 1024 * 1024; // 250 MB total decompressed limit

    /**
     * Inspect a ZIP archive safely and return evidence-based detected technologies.
     *
     * @param string $absoluteZipPath
     * @return array
     * @throws Exception
     */
    public function detectFromZip(string $absoluteZipPath): array
    {
        if (!is_file($absoluteZipPath) || !is_readable($absoluteZipPath)) {
            throw new Exception("Source ZIP archive is not accessible.");
        }

        $zip = new ZipArchive();
        $openResult = $zip->open($absoluteZipPath, ZipArchive::RDONLY);

        if ($openResult !== true) {
            throw new Exception("Corrupted or invalid ZIP archive (Code: {$openResult}).");
        }

        try {
            $numFiles = $zip->numFiles;
            if ($numFiles > self::MAX_FILES_IN_ZIP) {
                throw new Exception("Archive contains too many files ({$numFiles} > " . self::MAX_FILES_IN_ZIP . "). Extraction rejected.");
            }

            $totalUncompressedSize = 0;
            $filesToRead = [];
            $phpFileCount = 0;
            $hasPhpFilesOutsideVendor = false;

            // Targeted manifest & config patterns
            $targetFiles = [
                'composer.json',
                'composer.lock',
                'package.json',
                'package-lock.json',
                'pnpm-lock.yaml',
                'yarn.lock',
                'requirements.txt',
                'pyproject.toml',
                'pubspec.yaml',
                'pubspec.yml',
                'artisan',
                'manage.py',
                'angular.json',
                'next.config.js',
                'next.config.ts',
                'next.config.mjs',
                'vite.config.js',
                'vite.config.ts',
                'database.php',
                '.env.example',
                'connection.php',
                'db.php',
                'config.php',
                'docker-compose.yml',
                'docker-compose.yaml',
            ];

            // Single fast metadata pass over the ZIP central directory
            for ($i = 0; $i < $numFiles; $i++) {
                $stat = $zip->statIndex($i);
                if (!$stat) {
                    continue;
                }

                $filename = $stat['name'];

                // Security check 1: Prevent Zip Slip / path traversal in entry names
                if (
                    str_contains($filename, '../') ||
                    str_contains($filename, '..\\') ||
                    str_starts_with($filename, '/') ||
                    str_starts_with($filename, '\\')
                ) {
                    throw new Exception("ZIP Slip security violation: illegal path traversal detected in archive entry ({$filename}).");
                }

                // Security check 2: Prevent decompression bombs
                $size = $stat['size'] ?? 0;
                $totalUncompressedSize += $size;
                if ($totalUncompressedSize > self::MAX_TOTAL_UNCOMPRESSED_SIZE) {
                    throw new Exception("Decompression limit exceeded (Potential ZIP bomb detected).");
                }

                $normalizedName = str_replace('\\', '/', $filename);
                $basename = basename($normalizedName);
                $lowerBasename = strtolower($basename);

                // Detect PHP source files in application directory
                if (str_ends_with($lowerBasename, '.php') && !str_contains($normalizedName, 'vendor/')) {
                    $phpFileCount++;
                    $hasPhpFilesOutsideVendor = true;
                }

                if (in_array($lowerBasename, $targetFiles, true)) {
                    // Check individual file size limit
                    if ($size > self::MAX_ENTRY_UNCOMPRESSED_SIZE) {
                        continue; // Skip oversized manifest to prevent memory spike
                    }

                    $filesToRead[] = [
                        'index' => $i,
                        'name' => $filename,
                        'normalized_name' => $normalizedName,
                        'basename' => $lowerBasename,
                        'size' => $size,
                        'depth' => substr_count($normalizedName, '/'),
                    ];
                }
            }

            // Sort filesToRead so that root/application files take precedence over vendor/assets/3rd-party libs
            usort($filesToRead, function ($a, $b) {
                $aVendor = str_contains($a['normalized_name'], 'vendor/') || str_contains($a['normalized_name'], 'node_modules/') || str_contains($a['normalized_name'], 'assets/');
                $bVendor = str_contains($b['normalized_name'], 'vendor/') || str_contains($b['normalized_name'], 'node_modules/') || str_contains($b['normalized_name'], 'assets/');
                if ($aVendor !== $bVendor) {
                    return $aVendor ? 1 : -1;
                }
                return $a['depth'] <=> $b['depth'];
            });

            $detectedTechnologies = [];

            // If project contains standalone PHP files outside third-party vendor directories, record PHP as Language
            if ($hasPhpFilesOutsideVendor) {
                $this->recordTechnology($detectedTechnologies, [
                    'name' => 'PHP',
                    'category' => 'Language',
                    'confidence' => 'high',
                    'version' => null,
                    'version_type' => 'unknown',
                    'evidence' => "Found {$phpFileCount} PHP source files in project",
                    'evidence_file' => 'source-code',
                    'detection_status' => 'detected',
                ]);
            }

            // Read targeted manifest contents directly from stream without full extraction to disk
            foreach ($filesToRead as $entry) {
                $stream = $zip->getStream($entry['name']);
                if (!$stream) {
                    continue;
                }

                $content = stream_get_contents($stream);
                fclose($stream);

                if ($content === false) {
                    continue;
                }

                $this->analyzeEntry(
                    $entry['basename'],
                    $entry['name'],
                    $content,
                    $detectedTechnologies
                );
            }

            // Enrich detections with matching against canonical Technology catalog
            $matchedTechnologies = $this->matchWithCatalog(array_values($detectedTechnologies));

            return $matchedTechnologies;

        } finally {
            $zip->close();
        }
    }

    /**
     * Safely match detected technology names with canonical master technologies catalog.
     * Maps canonical active technologies without creating arbitrary database rows.
     */
    public function matchWithCatalog(array $detectedItems): array
    {
        // Aliases / normalization map: normalized name => canonical catalog name
        $canonicalAliasMap = [
            'php' => 'PHP',
            'laravel' => 'Laravel',
            'python' => 'Python',
            'django' => 'Django',
            'flask' => 'Flask',
            'fastapi' => 'FastAPI',
            'node.js' => 'Node.js',
            'nodejs' => 'Node.js',
            'node' => 'Node.js',
            'java' => 'Java',
            'go' => 'Go',
            'golang' => 'Go',
            'javascript' => 'JavaScript',
            'js' => 'JavaScript',
            'typescript' => 'TypeScript',
            'ts' => 'TypeScript',
            'react' => 'React',
            'reactjs' => 'React',
            'vue.js' => 'Vue.js',
            'vuejs' => 'Vue.js',
            'vue' => 'Vue.js',
            'angular' => 'Angular',
            'next.js' => 'Next.js',
            'nextjs' => 'Next.js',
            'html5' => 'HTML5',
            'html' => 'HTML5',
            'css3' => 'CSS3',
            'css' => 'CSS3',
            'bootstrap' => 'Bootstrap',
            'tailwind css' => 'Tailwind CSS',
            'tailwindcss' => 'Tailwind CSS',
            'mysql' => 'MySQL',
            'postgresql' => 'PostgreSQL',
            'postgres' => 'PostgreSQL',
            'mongodb' => 'MongoDB',
            'sqlite' => 'SQLite',
            'redis' => 'Redis',
            'flutter' => 'Flutter',
            'dart' => 'Dart',
            'git' => 'Git',
            'docker' => 'Docker',
            'vite' => 'Vite',
        ];

        try {
            $catalogRecords = \App\Models\Technology::all()->keyBy(function ($item) {
                return strtolower(trim($item->name));
            });
        } catch (\Throwable $e) {
            $catalogRecords = collect();
        }

        $enriched = [];
        foreach ($detectedItems as $item) {
            $rawName = trim($item['name'] ?? '');
            $normalized = strtolower($rawName);
            $canonicalName = $canonicalAliasMap[$normalized] ?? $rawName;
            $canonicalKey = strtolower($canonicalName);

            $matchedTech = $catalogRecords->get($canonicalKey);

            $item['canonical_name'] = $canonicalName;
            $item['is_matched'] = ($matchedTech !== null);
            $item['technology_id'] = $matchedTech ? $matchedTech->id : null;
            $item['is_active'] = $matchedTech ? ($matchedTech->status === 'active') : false;
            $item['catalog_category'] = $matchedTech ? $matchedTech->category : ($item['category'] ?? null);
            $item['icon'] = $matchedTech ? $matchedTech->icon : null;

            $enriched[] = $item;
        }

        return $enriched;
    }

    /**
     * Analyze an individual entry safely using evidence-based inspection.
     */
    protected function analyzeEntry(string $basename, string $entryPath, string $content, array &$technologies): void
    {
        switch ($basename) {
            case 'composer.json':
                $this->detectFromComposerJson($content, $entryPath, $technologies);
                break;

            case 'composer.lock':
                $this->detectFromComposerLock($content, $entryPath, $technologies);
                break;

            case 'package.json':
                $this->detectFromPackageJson($content, $entryPath, $technologies);
                break;

            case 'requirements.txt':
                $this->detectFromRequirementsTxt($content, $entryPath, $technologies);
                break;

            case 'pyproject.toml':
                $this->detectFromPyprojectToml($content, $entryPath, $technologies);
                break;

            case 'pubspec.yaml':
            case 'pubspec.yml':
                $this->detectFromPubspecYaml($content, $entryPath, $technologies);
                break;

            case 'artisan':
                $this->detectFromArtisan($content, $entryPath, $technologies);
                break;

            case 'manage.py':
                $this->detectFromManagePy($content, $entryPath, $technologies);
                break;

            case 'database.php':
            case 'connection.php':
            case 'db.php':
            case 'config.php':
                $this->detectDatabaseFromPhpConfig($content, $entryPath, $technologies);
                break;

            case '.env.example':
                $this->detectFromEnvExample($content, $entryPath, $technologies);
                break;

            case 'docker-compose.yml':
            case 'docker-compose.yaml':
                $this->detectFromDockerCompose($content, $entryPath, $technologies);
                break;

            case 'angular.json':
                $this->recordTechnology($technologies, [
                    'name' => 'Angular',
                    'category' => 'Framework',
                    'confidence' => 'high',
                    'version' => null,
                    'version_type' => 'unknown',
                    'evidence' => $entryPath,
                    'evidence_file' => $entryPath,
                    'detection_status' => 'detected',
                ]);
                break;

            case 'next.config.js':
            case 'next.config.ts':
            case 'next.config.mjs':
                $this->recordTechnology($technologies, [
                    'name' => 'Next.js',
                    'category' => 'Framework',
                    'confidence' => 'high',
                    'version' => null,
                    'version_type' => 'unknown',
                    'evidence' => $entryPath,
                    'evidence_file' => $entryPath,
                    'detection_status' => 'detected',
                ]);
                break;

            case 'vite.config.js':
            case 'vite.config.ts':
                $this->recordTechnology($technologies, [
                    'name' => 'Vite',
                    'category' => 'Build Tool',
                    'confidence' => 'high',
                    'version' => null,
                    'version_type' => 'unknown',
                    'evidence' => $entryPath,
                    'evidence_file' => $entryPath,
                    'detection_status' => 'detected',
                ]);
                break;
        }
    }

    /**
     * Inspect composer.json for PHP, Laravel, Symfony, etc.
     */
    protected function detectFromComposerJson(string $jsonContent, string $entryPath, array &$technologies): void
    {
        $data = json_decode($jsonContent, true);
        if (!is_array($data)) {
            return;
        }

        $isVendorManifest = str_contains($entryPath, 'vendor/');

        $require = $data['require'] ?? [];
        $requireDev = $data['require-dev'] ?? [];
        $allDeps = array_merge($requireDev, $require);

        // PHP Language Requirement (Only accept from root/project composer.json, not vendor subpackages)
        if (!$isVendorManifest) {
            if (isset($require['php'])) {
                $constraint = (string) $require['php'];
                $sanitized = $this->sanitizeVersion($constraint);
                $this->recordTechnology($technologies, [
                    'name' => 'PHP',
                    'category' => 'Language',
                    'confidence' => 'high',
                    'version' => $sanitized,
                    'version_type' => 'requirement',
                    'evidence' => "{$entryPath} (require.php: {$constraint})",
                    'evidence_file' => $entryPath,
                    'detection_status' => 'detected',
                ]);
            } else {
                $this->recordTechnology($technologies, [
                    'name' => 'PHP',
                    'category' => 'Language',
                    'confidence' => 'high',
                    'version' => null,
                    'version_type' => 'unknown',
                    'evidence' => $entryPath,
                    'evidence_file' => $entryPath,
                    'detection_status' => 'detected',
                ]);
            }
        }

        // Laravel Framework
        if (isset($allDeps['laravel/framework'])) {
            $verConstraint = (string) $allDeps['laravel/framework'];
            $sanitized = $this->sanitizeVersion($verConstraint);
            $this->recordTechnology($technologies, [
                'name' => 'Laravel',
                'category' => 'Framework',
                'confidence' => 'high',
                'version' => $sanitized,
                'version_type' => 'requirement',
                'evidence' => "{$entryPath} (laravel/framework: {$verConstraint})",
                'evidence_file' => $entryPath,
                'detection_status' => 'detected',
            ]);
        }

        // Symfony
        $hasSymfony = false;
        foreach (array_keys($allDeps) as $dep) {
            if (str_starts_with($dep, 'symfony/')) {
                $hasSymfony = true;
                break;
            }
        }
        if ($hasSymfony && !isset($allDeps['laravel/framework']) && !$isVendorManifest) {
            $this->recordTechnology($technologies, [
                'name' => 'Symfony',
                'category' => 'Framework',
                'confidence' => 'high',
                'version' => null,
                'version_type' => 'unknown',
                'evidence' => "{$entryPath} (symfony components)",
                'evidence_file' => $entryPath,
                'detection_status' => 'detected',
            ]);
        }
    }

    /**
     * Inspect composer.lock for locked package versions (e.g. laravel/framework exact locked version).
     */
    protected function detectFromComposerLock(string $jsonContent, string $entryPath, array &$technologies): void
    {
        $data = json_decode($jsonContent, true);
        if (!is_array($data)) {
            return;
        }

        $packages = array_merge($data['packages'] ?? [], $data['packages-dev'] ?? []);
        foreach ($packages as $pkg) {
            $pkgName = $pkg['name'] ?? '';
            $pkgVersion = $pkg['version'] ?? '';

            if ($pkgName === 'laravel/framework') {
                $sanitized = $this->sanitizeVersion($pkgVersion);
                $this->recordTechnology($technologies, [
                    'name' => 'Laravel',
                    'category' => 'Framework',
                    'confidence' => 'high',
                    'version' => $sanitized,
                    'version_type' => 'locked',
                    'evidence' => "{$entryPath} (laravel/framework: {$pkgVersion})",
                    'evidence_file' => $entryPath,
                    'detection_status' => 'detected',
                ]);
            }
        }
    }

    /**
     * Inspect package.json accurately without false-positive Node.js backend reporting.
     * Distinguishes Node.js backend runtimes from frontend build tooling.
     */
    protected function detectFromPackageJson(string $jsonContent, string $entryPath, array &$technologies): void
    {
        $data = json_decode($jsonContent, true);
        if (!is_array($data)) {
            return;
        }

        // Discard 3rd-party vendor/asset package.json files (e.g. electro/assets/aos-master/package.json)
        if (
            str_contains($entryPath, 'vendor/') ||
            str_contains($entryPath, 'node_modules/') ||
            str_contains($entryPath, 'assets/') ||
            str_contains($entryPath, 'public/')
        ) {
            return;
        }

        $deps = $data['dependencies'] ?? [];
        $devDependencies = $data['devDependencies'] ?? [];
        $allDeps = array_merge($devDependencies, $deps);
        $scripts = $data['scripts'] ?? [];

        // Check for genuine Node.js backend runtime usage:
        // 1. Explicit backend frameworks (express, fastify, nestjs, koa, hapi, socket.io server)
        // 2. Explicit engines.node field
        // 3. Node server start scripts (e.g., "start": "node index.js", "node server.js")
        $isNodeBackend = false;
        $nodeEvidence = null;

        $backendPackages = [
            'express', 'fastify', '@nestjs/core', 'koa', 'hapi', '@hapi/hapi',
            'socket.io', 'mongoose', 'sequelize', 'typeorm', 'prisma',
        ];

        foreach ($backendPackages as $pkg) {
            if (isset($deps[$pkg])) {
                $isNodeBackend = true;
                $nodeEvidence = "backend dependency: {$pkg}";
                break;
            }
        }

        if (!$isNodeBackend && isset($data['engines']['node'])) {
            $isNodeBackend = true;
            $nodeEvidence = "engines.node: {$data['engines']['node']}";
        }

        if (!$isNodeBackend && isset($scripts['start'])) {
            $startScript = (string) $scripts['start'];
            if (preg_match('/\b(node|nodemon|pm2)\s+[^\s]+/i', $startScript)) {
                $isNodeBackend = true;
                $nodeEvidence = "start script: {$startScript}";
            }
        }

        if ($isNodeBackend) {
            $nodeVersion = isset($data['engines']['node']) ? $this->sanitizeVersion($data['engines']['node']) : null;
            $this->recordTechnology($technologies, [
                'name' => 'Node.js',
                'category' => 'Backend',
                'confidence' => 'high',
                'version' => $nodeVersion,
                'version_type' => $nodeVersion ? 'requirement' : 'unknown',
                'evidence' => "{$entryPath} ({$nodeEvidence})",
                'evidence_file' => $entryPath,
                'detection_status' => 'detected',
            ]);
        }

        // React
        if (isset($allDeps['react'])) {
            $this->recordTechnology($technologies, [
                'name' => 'React',
                'category' => 'Framework',
                'confidence' => 'high',
                'version' => $this->sanitizeVersion($allDeps['react']),
                'version_type' => 'requirement',
                'evidence' => "{$entryPath} (react: {$allDeps['react']})",
                'evidence_file' => $entryPath,
                'detection_status' => 'detected',
            ]);
        }

        // Vue.js
        if (isset($allDeps['vue'])) {
            $this->recordTechnology($technologies, [
                'name' => 'Vue.js',
                'category' => 'Framework',
                'confidence' => 'high',
                'version' => $this->sanitizeVersion($allDeps['vue']),
                'version_type' => 'requirement',
                'evidence' => "{$entryPath} (vue: {$allDeps['vue']})",
                'evidence_file' => $entryPath,
                'detection_status' => 'detected',
            ]);
        }

        // Next.js
        if (isset($allDeps['next'])) {
            $this->recordTechnology($technologies, [
                'name' => 'Next.js',
                'category' => 'Framework',
                'confidence' => 'high',
                'version' => $this->sanitizeVersion($allDeps['next']),
                'version_type' => 'requirement',
                'evidence' => "{$entryPath} (next: {$allDeps['next']})",
                'evidence_file' => $entryPath,
                'detection_status' => 'detected',
            ]);
        }

        // Bootstrap
        if (isset($allDeps['bootstrap'])) {
            $this->recordTechnology($technologies, [
                'name' => 'Bootstrap',
                'category' => 'Frontend',
                'confidence' => 'high',
                'version' => $this->sanitizeVersion($allDeps['bootstrap']),
                'version_type' => 'requirement',
                'evidence' => "{$entryPath} (bootstrap: {$allDeps['bootstrap']})",
                'evidence_file' => $entryPath,
                'detection_status' => 'detected',
            ]);
        }

        // Tailwind CSS
        if (isset($allDeps['tailwindcss'])) {
            $this->recordTechnology($technologies, [
                'name' => 'Tailwind CSS',
                'category' => 'Frontend',
                'confidence' => 'high',
                'version' => $this->sanitizeVersion($allDeps['tailwindcss']),
                'version_type' => 'requirement',
                'evidence' => "{$entryPath} (tailwindcss: {$allDeps['tailwindcss']})",
                'evidence_file' => $entryPath,
                'detection_status' => 'detected',
            ]);
        }

        // Vite
        if (isset($allDeps['vite'])) {
            $this->recordTechnology($technologies, [
                'name' => 'Vite',
                'category' => 'Tool',
                'confidence' => 'high',
                'version' => $this->sanitizeVersion($allDeps['vite']),
                'version_type' => 'requirement',
                'evidence' => "{$entryPath} (vite: {$allDeps['vite']})",
                'evidence_file' => $entryPath,
                'detection_status' => 'detected',
            ]);
        }
    }

    /**
     * Inspect database configuration files (database.php, connection.php, db.php).
     */
    protected function detectDatabaseFromPhpConfig(string $content, string $entryPath, array &$technologies): void
    {
        // Ignore third-party vendor directories
        if (str_contains($entryPath, 'vendor/') || str_contains($entryPath, 'node_modules/')) {
            return;
        }

        // 1. MySQL Direct PHP connections (mysqli_connect, PDO with mysql:, new mysqli)
        if (
            preg_match('/\bmysqli_connect\b/i', $content) ||
            preg_match('/\bnew\s+mysqli\b/i', $content) ||
            preg_match('/[\'"]mysql:host=/i', $content) ||
            preg_match('/[\'"]mysql:dbname=/i', $content)
        ) {
            $this->recordTechnology($technologies, [
                'name' => 'MySQL',
                'category' => 'Database',
                'confidence' => 'high',
                'version' => null,
                'version_type' => 'unknown',
                'evidence' => "{$entryPath} (direct MySQL connection call)",
                'evidence_file' => $entryPath,
                'detection_status' => 'detected',
            ]);
        }

        // 2. PostgreSQL Direct PHP connections
        if (preg_match('/\bpg_connect\b/i', $content) || preg_match('/[\'"]pgsql:host=/i', $content)) {
            $this->recordTechnology($technologies, [
                'name' => 'PostgreSQL',
                'category' => 'Database',
                'confidence' => 'high',
                'version' => null,
                'version_type' => 'unknown',
                'evidence' => "{$entryPath} (direct PostgreSQL connection call)",
                'evidence_file' => $entryPath,
                'detection_status' => 'detected',
            ]);
        }

        // 3. SQLite Direct PHP connections
        if (preg_match('/[\'"]sqlite:/i', $content) || preg_match('/\bnew\s+SQLite3\b/i', $content)) {
            $this->recordTechnology($technologies, [
                'name' => 'SQLite',
                'category' => 'Database',
                'confidence' => 'high',
                'version' => null,
                'version_type' => 'unknown',
                'evidence' => "{$entryPath} (SQLite connection)",
                'evidence_file' => $entryPath,
                'detection_status' => 'detected',
            ]);
        }
    }

    /**
     * Inspect .env.example for configured database connection without reading actual secrets.
     */
    protected function detectFromEnvExample(string $content, string $entryPath, array &$technologies): void
    {
        $lines = explode("\n", $content);
        foreach ($lines as $line) {
            $line = trim($line);
            if (empty($line) || str_starts_with($line, '#')) {
                continue;
            }

            if (preg_match('/^DB_CONNECTION\s*=\s*(mysql|mariadb)\b/i', $line)) {
                $this->recordTechnology($technologies, [
                    'name' => 'MySQL',
                    'category' => 'Database',
                    'confidence' => 'medium',
                    'version' => null,
                    'version_type' => 'unknown',
                    'evidence' => "{$entryPath} (DB_CONNECTION=mysql)",
                    'evidence_file' => $entryPath,
                    'detection_status' => 'configured',
                ]);
            } elseif (preg_match('/^DB_CONNECTION\s*=\s*(pgsql|postgres|postgresql)\b/i', $line)) {
                $this->recordTechnology($technologies, [
                    'name' => 'PostgreSQL',
                    'category' => 'Database',
                    'confidence' => 'medium',
                    'version' => null,
                    'version_type' => 'unknown',
                    'evidence' => "{$entryPath} (DB_CONNECTION=pgsql)",
                    'evidence_file' => $entryPath,
                    'detection_status' => 'configured',
                ]);
            } elseif (preg_match('/^DB_CONNECTION\s*=\s*sqlite\b/i', $line)) {
                $this->recordTechnology($technologies, [
                    'name' => 'SQLite',
                    'category' => 'Database',
                    'confidence' => 'medium',
                    'version' => null,
                    'version_type' => 'unknown',
                    'evidence' => "{$entryPath} (DB_CONNECTION=sqlite)",
                    'evidence_file' => $entryPath,
                    'detection_status' => 'configured',
                ]);
            }
        }
    }

    /**
     * Inspect docker-compose.yml for database services.
     */
    protected function detectFromDockerCompose(string $content, string $entryPath, array &$technologies): void
    {
        if (preg_match('/\bimage:\s*(mysql|mariadb):/i', $content)) {
            $this->recordTechnology($technologies, [
                'name' => 'MySQL',
                'category' => 'Database',
                'confidence' => 'medium',
                'version' => null,
                'version_type' => 'unknown',
                'evidence' => "{$entryPath} (mysql service container)",
                'evidence_file' => $entryPath,
                'detection_status' => 'configured',
            ]);
        }

        if (preg_match('/\bimage:\s*postgres:/i', $content)) {
            $this->recordTechnology($technologies, [
                'name' => 'PostgreSQL',
                'category' => 'Database',
                'confidence' => 'medium',
                'version' => null,
                'version_type' => 'unknown',
                'evidence' => "{$entryPath} (postgres service container)",
                'evidence_file' => $entryPath,
                'detection_status' => 'configured',
            ]);
        }
    }

    /**
     * Inspect requirements.txt for Python, Django, Flask.
     */
    protected function detectFromRequirementsTxt(string $content, string $entryPath, array &$technologies): void
    {
        $this->recordTechnology($technologies, [
            'name' => 'Python',
            'category' => 'Language',
            'confidence' => 'medium',
            'version' => null,
            'version_type' => 'unknown',
            'evidence' => $entryPath,
            'evidence_file' => $entryPath,
            'detection_status' => 'detected',
        ]);

        $lines = explode("\n", $content);
        foreach ($lines as $line) {
            $line = trim($line);
            if (empty($line) || str_starts_with($line, '#')) {
                continue;
            }

            if (preg_match('/^django([><=~]+.*)?$/i', $line, $matches)) {
                $version = isset($matches[1]) ? trim($matches[1], '=~>< ') : null;
                $this->recordTechnology($technologies, [
                    'name' => 'Django',
                    'category' => 'Framework',
                    'confidence' => 'high',
                    'version' => $this->sanitizeVersion($version),
                    'version_type' => $version ? 'requirement' : 'unknown',
                    'evidence' => "{$entryPath} ({$line})",
                    'evidence_file' => $entryPath,
                    'detection_status' => 'detected',
                ]);
            } elseif (preg_match('/^flask([><=~]+.*)?$/i', $line, $matches)) {
                $version = isset($matches[1]) ? trim($matches[1], '=~>< ') : null;
                $this->recordTechnology($technologies, [
                    'name' => 'Flask',
                    'category' => 'Framework',
                    'confidence' => 'high',
                    'version' => $this->sanitizeVersion($version),
                    'version_type' => $version ? 'requirement' : 'unknown',
                    'evidence' => "{$entryPath} ({$line})",
                    'evidence_file' => $entryPath,
                    'detection_status' => 'detected',
                ]);
            }
        }
    }

    /**
     * Inspect pyproject.toml for Python and declared frameworks.
     */
    protected function detectFromPyprojectToml(string $content, string $entryPath, array &$technologies): void
    {
        $this->recordTechnology($technologies, [
            'name' => 'Python',
            'category' => 'Language',
            'confidence' => 'high',
            'version' => null,
            'version_type' => 'unknown',
            'evidence' => $entryPath,
            'evidence_file' => $entryPath,
            'detection_status' => 'detected',
        ]);

        if (stripos($content, 'django') !== false) {
            $this->recordTechnology($technologies, [
                'name' => 'Django',
                'category' => 'Framework',
                'confidence' => 'high',
                'version' => null,
                'version_type' => 'unknown',
                'evidence' => "{$entryPath} (contains django)",
                'evidence_file' => $entryPath,
                'detection_status' => 'detected',
            ]);
        }

        if (stripos($content, 'flask') !== false) {
            $this->recordTechnology($technologies, [
                'name' => 'Flask',
                'category' => 'Framework',
                'confidence' => 'high',
                'version' => null,
                'version_type' => 'unknown',
                'evidence' => "{$entryPath} (contains flask)",
                'evidence_file' => $entryPath,
                'detection_status' => 'detected',
            ]);
        }
    }

    /**
     * Inspect pubspec.yaml for Flutter and Dart.
     */
    protected function detectFromPubspecYaml(string $content, string $entryPath, array &$technologies): void
    {
        $this->recordTechnology($technologies, [
            'name' => 'Dart',
            'category' => 'Language',
            'confidence' => 'high',
            'version' => null,
            'version_type' => 'unknown',
            'evidence' => $entryPath,
            'evidence_file' => $entryPath,
            'detection_status' => 'detected',
        ]);

        if (stripos($content, 'flutter:') !== false || stripos($content, 'sdk: flutter') !== false) {
            $this->recordTechnology($technologies, [
                'name' => 'Flutter',
                'category' => 'Framework',
                'confidence' => 'high',
                'version' => null,
                'version_type' => 'unknown',
                'evidence' => "{$entryPath} (flutter sdk declared)",
                'evidence_file' => $entryPath,
                'detection_status' => 'detected',
            ]);
        }
    }

    /**
     * Inspect artisan CLI file.
     */
    protected function detectFromArtisan(string $content, string $entryPath, array &$technologies): void
    {
        if (str_contains($content, 'Illuminate') || str_contains($content, 'artisan')) {
            $this->recordTechnology($technologies, [
                'name' => 'Laravel',
                'category' => 'Framework',
                'confidence' => 'high',
                'version' => null,
                'version_type' => 'unknown',
                'evidence' => $entryPath,
                'evidence_file' => $entryPath,
                'detection_status' => 'detected',
            ]);
        }
    }

    /**
     * Inspect manage.py CLI file.
     */
    protected function detectFromManagePy(string $content, string $entryPath, array &$technologies): void
    {
        if (str_contains($content, 'django') || str_contains($content, 'DJANGO_SETTINGS_MODULE')) {
            $this->recordTechnology($technologies, [
                'name' => 'Django',
                'category' => 'Framework',
                'confidence' => 'high',
                'version' => null,
                'version_type' => 'unknown',
                'evidence' => $entryPath,
                'evidence_file' => $entryPath,
                'detection_status' => 'detected',
            ]);
            $this->recordTechnology($technologies, [
                'name' => 'Python',
                'category' => 'Language',
                'confidence' => 'high',
                'version' => null,
                'version_type' => 'unknown',
                'evidence' => $entryPath,
                'evidence_file' => $entryPath,
                'detection_status' => 'detected',
            ]);
        }
    }

    /**
     * Merge or record a technology entry without duplicates and preferring highest confidence.
     */
    protected function recordTechnology(array &$technologies, array $item): void
    {
        $name = $item['name'];
        if (isset($technologies[$name])) {
            $existing = $technologies[$name];
            // Promote to higher confidence if applicable
            if ($existing['confidence'] === 'low' && ($item['confidence'] === 'medium' || $item['confidence'] === 'high')) {
                $technologies[$name]['confidence'] = $item['confidence'];
            } elseif ($existing['confidence'] === 'medium' && $item['confidence'] === 'high') {
                $technologies[$name]['confidence'] = 'high';
            }
            if (empty($existing['version']) && !empty($item['version'])) {
                $technologies[$name]['version'] = $item['version'];
                $technologies[$name]['version_type'] = $item['version_type'] ?? 'unknown';
            }
            return;
        }

        $technologies[$name] = $item;
    }

    /**
     * Clean up version strings (e.g., ^12.0 -> 12.0, ~8.3.0 -> 8.3.0, >=8.2 -> 8.2)
     */
    protected function sanitizeVersion(?string $ver): ?string
    {
        if (empty($ver)) {
            return null;
        }

        $cleaned = trim($ver);
        // Strip common semver constraint prefixes: ^, ~, >=, <=, >, <, =
        $cleaned = ltrim($cleaned, '^~>=< ');

        return trim(preg_replace('/[^0-9a-zA-Z\.\-\_\*]/', '', $cleaned));
    }
}
