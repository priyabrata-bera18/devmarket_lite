@php
    $doc = isset($project) ? $project->documentation : null;
    $docFiles = isset($project) ? ($project->documentationFiles ?? collect()) : collect();
    $readmeFile = $docFiles->firstWhere('file_type', 'readme');
    $pdfFile = $docFiles->firstWhere('file_type', 'pdf');
    $docScreenshots = $docFiles->where('file_type', 'screenshot');
    $techReq = old('doc_tech_req', $doc?->technical_requirements ?? []);
@endphp

<div class="card border-0 shadow-sm rounded-4 mt-4 mb-4" id="dmDocumentationSection">
    <div class="card-header bg-white border-bottom py-3 px-4">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div>
                <h2 class="h5 fw-bold text-dark mb-1">
                    <i class="bi bi-journal-code text-primary me-2" aria-hidden="true"></i>Project Documentation &amp; Installation Guide
                </h2>
                <p class="text-secondary small mb-0">
                    Providing documentation is recommended to help buyers install and use your project. However, all documentation fields are optional.
                </p>
            </div>
            <span class="badge bg-light text-secondary border rounded-pill px-3 py-1">Optional</span>
        </div>
    </div>

    <div class="card-body p-4">
        @if(isset($project) && $project->documentationReview && ($project->documentationReview->review_status === 'needs_improvement' || !empty($project->documentationReview->feedback)))
            <div class="alert alert-warning border-warning-subtle rounded-3 mb-4 small">
                <div class="fw-bold mb-1">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i>
                    Admin Documentation Review Feedback ({{ ucwords(str_replace('_', ' ', $project->documentationReview->review_status)) }})
                </div>
                @if(!empty($project->documentationReview->feedback))
                    <div>{{ $project->documentationReview->feedback }}</div>
                @endif
            </div>
        @endif

        <!-- A. Installation Guide -->
        <div class="mb-4">
            <label for="doc_installation_guide" class="form-label fw-semibold text-dark">
                Installation Guide
            </label>
            <textarea name="doc_installation_guide" id="doc_installation_guide" rows="5"
                      class="form-control @error('doc_installation_guide') is-invalid @enderror"
                      placeholder="Step-by-step setup instructions, environment configuration, database setup, and run commands...">{{ old('doc_installation_guide', $doc?->installation_guide) }}</textarea>
            <div class="form-text">HTML tags are sanitized server-side for security.</div>
            @error('doc_installation_guide')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- B. Universal Technical Requirements -->
        @php
            $selectedType = $techReq['project_type'] ?? '';
            $languages = $techReq['languages'] ?? (!empty($techReq['language']) ? [['name' => $techReq['language'], 'version' => $techReq['php_version'] ?? '']] : [['name' => '', 'version' => '']]);
            $frameworks = $techReq['frameworks'] ?? (!empty($techReq['framework']) ? [['name' => $techReq['framework'], 'version' => $techReq['framework_version'] ?? '']] : [['name' => '', 'version' => '']]);
            $databases = $techReq['databases'] ?? (!empty($techReq['database']) ? [['name' => $techReq['database'], 'version' => '']] : [['name' => '', 'version' => '']]);
            $otherReqs = $techReq['other_requirements'] ?? (!empty($techReq['other_dependencies']) ? [$techReq['other_dependencies']] : []);
        @endphp
        <div class="mb-4 p-3 bg-light rounded-4 border" id="dmUniversalTechReq">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <h3 class="h6 fw-bold text-dark mb-0">Universal Technical Requirements</h3>
                <span class="small text-secondary">All fields optional — tailored to your software type</span>
            </div>

            <!-- Project Type Selector -->
            <div class="mb-3">
                <label for="doc_project_type" class="form-label small fw-semibold">Software Project Type <span class="text-secondary fw-normal">(Optional)</span></label>
                <select name="doc_tech_req[project_type]" id="doc_project_type" class="form-select form-select-sm" style="max-width: 340px;">
                    <option value="" {{ $selectedType === '' ? 'selected' : '' }}>-- Optional: Select Project Type --</option>
                    @foreach([
                        'web_application' => 'Web Application / Website',
                        'mobile_application' => 'Mobile Application',
                        'desktop_application' => 'Desktop Application',
                        'api_service' => 'API / Backend Service',
                        'game_project' => 'Game Project',
                        'wordpress_plugin_theme' => 'WordPress Plugin / Theme',
                        'library_package' => 'Library / Package',
                        'automation_script' => 'Automation / Script',
                        'other_software' => 'Other Software',
                    ] as $typeKey => $typeLabel)
                        <option value="{{ $typeKey }}" {{ $selectedType === $typeKey ? 'selected' : '' }}>{{ $typeLabel }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Languages (Repeatable) -->
            <div class="mb-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <label class="form-label small fw-semibold mb-0">Programming Languages</label>
                    <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" id="dmAddLangBtn">+ Add Language</button>
                </div>
                <div id="dmLanguagesContainer" class="d-flex flex-column gap-2">
                    @foreach($languages as $i => $lang)
                        <div class="row g-2 align-items-center dm-req-row">
                            <div class="col-sm-6">
                                <input type="text" name="doc_tech_req[languages][{{ $i }}][name]" class="form-control form-control-sm" value="{{ $lang['name'] ?? '' }}" placeholder="Language (e.g. PHP, Kotlin, C#, Python)">
                            </div>
                            <div class="col-sm-4">
                                <input type="text" name="doc_tech_req[languages][{{ $i }}][version]" class="form-control form-control-sm" value="{{ $lang['version'] ?? '' }}" placeholder="Version (e.g. 8.2+, 12, 3.11)">
                            </div>
                            <div class="col-sm-2">
                                <button type="button" class="btn btn-sm btn-outline-danger w-100 dm-remove-row-btn">Remove</button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Frameworks / Engines (Repeatable) -->
            <div class="mb-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <label class="form-label small fw-semibold mb-0">Frameworks / Engines</label>
                    <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" id="dmAddFrameworkBtn">+ Add Framework / Engine</button>
                </div>
                <div id="dmFrameworksContainer" class="d-flex flex-column gap-2">
                    @foreach($frameworks as $i => $fw)
                        <div class="row g-2 align-items-center dm-req-row">
                            <div class="col-sm-6">
                                <input type="text" name="doc_tech_req[frameworks][{{ $i }}][name]" class="form-control form-control-sm" value="{{ $fw['name'] ?? '' }}" placeholder="Framework / Engine (e.g. Laravel, Unity, .NET, React)">
                            </div>
                            <div class="col-sm-4">
                                <input type="text" name="doc_tech_req[frameworks][{{ $i }}][version]" class="form-control form-control-sm" value="{{ $fw['version'] ?? '' }}" placeholder="Version (e.g. 12.x, 2022.3 LTS)">
                            </div>
                            <div class="col-sm-2">
                                <button type="button" class="btn btn-sm btn-outline-danger w-100 dm-remove-row-btn">Remove</button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Runtime & Platform -->
            <div class="row g-2 mb-3">
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Runtime Environment</label>
                    <input type="text" name="doc_tech_req[runtime][environment]" class="form-control form-control-sm" value="{{ $techReq['runtime']['environment'] ?? '' }}" placeholder="e.g. Node.js, JVM, .NET">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Runtime Version</label>
                    <input type="text" name="doc_tech_req[runtime][version]" class="form-control form-control-sm" value="{{ $techReq['runtime']['version'] ?? ($techReq['node_version'] ?? '') }}" placeholder="e.g. 20.x LTS, 17">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Target Platform</label>
                    <input type="text" name="doc_tech_req[runtime][platforms]" class="form-control form-control-sm" value="{{ $techReq['runtime']['platforms'] ?? '' }}" placeholder="e.g. Web, Android, Windows">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">OS Compatibility</label>
                    <input type="text" name="doc_tech_req[runtime][os]" class="form-control form-control-sm" value="{{ $techReq['runtime']['os'] ?? '' }}" placeholder="e.g. Linux, Windows 11, macOS">
                </div>
            </div>

            <!-- Databases & Hardware -->
            <div class="row g-2 mb-3">
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Database</label>
                    <input type="text" name="doc_tech_req[databases][0][name]" class="form-control form-control-sm" value="{{ $databases[0]['name'] ?? '' }}" placeholder="e.g. MySQL, SQLite, None">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Database Version</label>
                    <input type="text" name="doc_tech_req[databases][0][version]" class="form-control form-control-sm" value="{{ $databases[0]['version'] ?? '' }}" placeholder="e.g. 8.0+">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Min RAM</label>
                    <input type="text" name="doc_tech_req[hardware][ram]" class="form-control form-control-sm" value="{{ $techReq['hardware']['ram'] ?? '' }}" placeholder="e.g. 4 GB">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">GPU (if needed)</label>
                    <input type="text" name="doc_tech_req[hardware][gpu]" class="form-control form-control-sm" value="{{ $techReq['hardware']['gpu'] ?? '' }}" placeholder="e.g. DirectX 11">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Storage</label>
                    <input type="text" name="doc_tech_req[hardware][storage]" class="form-control form-control-sm" value="{{ $techReq['hardware']['storage'] ?? '' }}" placeholder="e.g. 500 MB">
                </div>
            </div>

            <!-- Custom / Additional Requirements -->
            <div>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <label class="form-label small fw-semibold mb-0">Custom / Additional Requirements</label>
                    <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" id="dmAddCustomReqBtn">+ Add Requirement</button>
                </div>
                <div id="dmCustomReqContainer" class="d-flex flex-column gap-2">
                    @foreach($otherReqs as $reqText)
                        <div class="row g-2 align-items-center dm-req-row">
                            <div class="col-sm-10">
                                <input type="text" name="doc_tech_req[other_requirements][]" class="form-control form-control-sm" value="{{ $reqText }}" placeholder="e.g. Composer 2.x, Android SDK 34, Redis">
                            </div>
                            <div class="col-sm-2">
                                <button type="button" class="btn btn-sm btn-outline-danger w-100 dm-remove-row-btn">Remove</button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <script>
        document.addEventListener('DOMContentLoaded', function () {
            function bindRemoveButtons(scope) {
                (scope || document).querySelectorAll('.dm-remove-row-btn').forEach(function (btn) {
                    btn.onclick = function () {
                        const row = btn.closest('.dm-req-row');
                        if (row && row.parentElement && row.parentElement.querySelectorAll('.dm-req-row').length > 1) {
                            row.remove();
                        } else if (row) {
                            row.querySelectorAll('input').forEach(i => i.value = '');
                        }
                    };
                });
            }
            bindRemoveButtons(document);

            let langIdx = {{ count($languages) }};
            document.getElementById('dmAddLangBtn')?.addEventListener('click', function () {
                const c = document.getElementById('dmLanguagesContainer');
                const div = document.createElement('div');
                div.className = 'row g-2 align-items-center dm-req-row';
                div.innerHTML = `<div class="col-sm-6"><input type="text" name="doc_tech_req[languages][${langIdx}][name]" class="form-control form-control-sm" placeholder="Language"></div><div class="col-sm-4"><input type="text" name="doc_tech_req[languages][${langIdx}][version]" class="form-control form-control-sm" placeholder="Version"></div><div class="col-sm-2"><button type="button" class="btn btn-sm btn-outline-danger w-100 dm-remove-row-btn">Remove</button></div>`;
                c.appendChild(div);
                langIdx++;
                bindRemoveButtons(div);
            });

            let fwIdx = {{ count($frameworks) }};
            document.getElementById('dmAddFrameworkBtn')?.addEventListener('click', function () {
                const c = document.getElementById('dmFrameworksContainer');
                const div = document.createElement('div');
                div.className = 'row g-2 align-items-center dm-req-row';
                div.innerHTML = `<div class="col-sm-6"><input type="text" name="doc_tech_req[frameworks][${fwIdx}][name]" class="form-control form-control-sm" placeholder="Framework / Engine"></div><div class="col-sm-4"><input type="text" name="doc_tech_req[frameworks][${fwIdx}][version]" class="form-control form-control-sm" placeholder="Version"></div><div class="col-sm-2"><button type="button" class="btn btn-sm btn-outline-danger w-100 dm-remove-row-btn">Remove</button></div>`;
                c.appendChild(div);
                fwIdx++;
                bindRemoveButtons(div);
            });

            document.getElementById('dmAddCustomReqBtn')?.addEventListener('click', function () {
                const c = document.getElementById('dmCustomReqContainer');
                const div = document.createElement('div');
                div.className = 'row g-2 align-items-center dm-req-row';
                div.innerHTML = `<div class="col-sm-10"><input type="text" name="doc_tech_req[other_requirements][]" class="form-control form-control-sm" placeholder="Additional requirement"></div><div class="col-sm-2"><button type="button" class="btn btn-sm btn-outline-danger w-100 dm-remove-row-btn">Remove</button></div>`;
                c.appendChild(div);
                bindRemoveButtons(div);
            });
        });
        </script>

        <!-- C & D. README.md and PDF Documentation -->
        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <label for="doc_readme_file" class="form-label fw-semibold text-dark">README Documentation (.md / .txt, max 2MB)</label>
                <input type="file" name="doc_readme_file" id="doc_readme_file" accept=".md,.markdown,.txt"
                       class="form-control @error('doc_readme_file') is-invalid @enderror">
                @error('doc_readme_file')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                @if($readmeFile)
                    <div class="mt-2 p-2 bg-light border rounded-3 d-flex align-items-center justify-content-between gap-2 small">
                        <span class="text-truncate fw-semibold">
                            <i class="bi bi-file-earmark-text me-1 text-primary"></i>{{ $readmeFile->original_name }}
                        </span>
                        <div class="d-flex align-items-center gap-2 flex-shrink-0">
                            <a href="{{ route('developer.projects.documentation-files.download', [$project->id, $readmeFile->id]) }}" class="btn btn-sm btn-outline-primary py-0 px-2">Download</a>
                            <label class="form-check-label text-danger mb-0">
                                <input type="checkbox" name="remove_doc_readme" value="1" class="form-check-input me-1">Remove
                            </label>
                        </div>
                    </div>
                @endif
            </div>

            <div class="col-md-6">
                <label for="doc_pdf_file" class="form-label fw-semibold text-dark">PDF Documentation (max 10MB)</label>
                <input type="file" name="doc_pdf_file" id="doc_pdf_file" accept=".pdf,application/pdf"
                       class="form-control @error('doc_pdf_file') is-invalid @enderror">
                @error('doc_pdf_file')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                @if($pdfFile)
                    <div class="mt-2 p-2 bg-light border rounded-3 d-flex align-items-center justify-content-between gap-2 small">
                        <span class="text-truncate fw-semibold">
                            <i class="bi bi-file-earmark-pdf me-1 text-danger"></i>{{ $pdfFile->original_name }}
                        </span>
                        <div class="d-flex align-items-center gap-2 flex-shrink-0">
                            <a href="{{ route('developer.projects.documentation-files.download', [$project->id, $pdfFile->id]) }}" class="btn btn-sm btn-outline-primary py-0 px-2">Download</a>
                            <label class="form-check-label text-danger mb-0">
                                <input type="checkbox" name="remove_doc_pdf" value="1" class="form-check-input me-1">Remove
                            </label>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- E. User Guide -->
        <div class="mb-4">
            <label for="doc_user_guide" class="form-label fw-semibold text-dark">User Guide</label>
            <textarea name="doc_user_guide" id="doc_user_guide" rows="4"
                      class="form-control @error('doc_user_guide') is-invalid @enderror"
                      placeholder="Explain main application features, admin panel usage, and user workflows...">{{ old('doc_user_guide', $doc?->user_guide) }}</textarea>
            @error('doc_user_guide')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- F & G. Setup Video URL & Documentation Screenshots -->
        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <label for="doc_setup_video_url" class="form-label fw-semibold text-dark">Setup Video URL <span class="text-secondary fw-normal small">(Optional — YouTube / Vimeo)</span></label>
                <input type="url" name="doc_setup_video_url" id="doc_setup_video_url"
                       class="form-control @error('doc_setup_video_url') is-invalid @enderror"
                       value="{{ old('doc_setup_video_url', $doc?->setup_video_url) }}"
                       placeholder="https://www.youtube.com/watch?v=...">
                @error('doc_setup_video_url')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="doc_screenshots" class="form-label fw-semibold text-dark">Documentation Screenshots <span class="text-secondary fw-normal small">(Optional — max 8 images, 4MB each)</span></label>
                <input type="file" name="doc_screenshots[]" id="doc_screenshots" multiple accept="image/jpeg,image/png,image/webp"
                       class="form-control @error('doc_screenshots') is-invalid @enderror @error('doc_screenshots.*') is-invalid @enderror">
                @error('doc_screenshots')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                @error('doc_screenshots.*')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>
        </div>

        @if($docScreenshots->count() > 0)
            <div class="mb-4">
                <div class="small fw-semibold text-secondary mb-2">Existing Documentation Screenshots</div>
                <div class="d-flex flex-wrap gap-3">
                    @foreach($docScreenshots as $shot)
                        <div class="border rounded-3 p-2 bg-light d-flex align-items-center gap-2 small">
                            <i class="bi bi-image text-primary"></i>
                            <span class="text-truncate" style="max-width: 160px;">{{ $shot->original_name }}</span>
                            <a href="{{ route('developer.projects.documentation-files.download', [$project->id, $shot->id]) }}" class="btn btn-sm btn-outline-secondary py-0 px-2">View</a>
                            <label class="form-check-label text-danger mb-0">
                                <input type="checkbox" name="remove_doc_screenshots[]" value="{{ $shot->id }}" class="form-check-input me-1">Remove
                            </label>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- H. Known Issues -->
        <div>
            <label for="doc_known_issues" class="form-label fw-semibold text-dark">Known Issues &amp; Compatibility Notes</label>
            <textarea name="doc_known_issues" id="doc_known_issues" rows="3"
                      class="form-control @error('doc_known_issues') is-invalid @enderror"
                      placeholder="Optional notes on known limitations, OS compatibility, or extra setup requirements...">{{ old('doc_known_issues', $doc?->known_issues) }}</textarea>
            @error('doc_known_issues')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>
