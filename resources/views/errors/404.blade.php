<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 — Page Not Found | DevMarket Lite</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/components/global-search.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/errors/404.css') }}">
</head>

<body>
    <div
        class="dm-term-page"
        id="dmTermPage"
        data-home="{{ route('home.index') }}"
        data-explore="{{ route('projects.index') }}"
        data-categories="{{ route('categories') }}"
        data-technologies="{{ route('technologies.index') }}"
        data-about="{{ route('about.about') }}"
        data-path="{{ e(request()->path()) }}"
    >
        <!-- Falling glyph particle canvas -->
        <canvas id="dmGlyphCanvas" aria-hidden="true"></canvas>

        <!-- Minimal Top Utility Bar -->
        <header class="dm-term-topbar">
            <a href="{{ route('home.index') }}" class="dm-term-brand" aria-label="DevMarket Lite Home">
                <img src="{{ asset('assets/images/Logo-icon.png') }}" alt="DevMarket Lite">
                <span>devmarket<span class="dm-prompt-sep">@</span>lite<span class="dm-brand-path dm-muted">:~/pages</span></span>
            </a>

            <div class="dm-term-top-actions">
                <button type="button" class="dm-term-pill-btn" id="dmSkipBtn" aria-label="Skip intro animation">Skip</button>
                <a href="{{ route('home.index') }}" class="dm-term-pill-btn">&larr; Home</a>
            </div>
        </header>

        <!-- Main Terminal Stage -->
        <main class="dm-term-stage">
            <section class="dm-ascii-wrap" aria-label="404 Page Not Found">
                <h1 class="dm-sr-only">404 — Page Not Found</h1>
                <pre class="dm-ascii-404" id="dmAscii404" aria-hidden="true">        ####@@##      ####@@@@@#####        ####@@##
       ##@%%%%@##    ##@%%######%%@##      ##@%%%%@##
      #@%## ##@%#   #@%##        ##@%#    #@%## ##@%#
     #@%#   ##@%#  #@%#   ####     #@%#  #@%#   ##@%#
    #@%#    ##@%#  #@%#  #%@@%#    #@%# #@%#    ##@%#
   #@%########@%#  #@%# #%## #%#   #@%##@%########@%#
  #@@@@@@@@@@@@@## #@%# #%#  #%#   #@%##@@@@@@@@@@@@@##
   ########%@@%### #@%#  #%##%#    #@%# ########%@@%###
           #@%#     #@%#  ####    #@%#          #@%#
           #@%#      #@%##      ##@%#           #@%#
           #@%#       ##@%%####%%@##            #@%#
           ####         ####@@@@###             ####</pre>
                <p class="dm-ascii-sub">HTTP 404 &middot; Route Not Found</p>
            </section>

            <!-- Interactive Terminal Window -->
            <section class="dm-terminal" aria-label="Interactive Recovery Terminal">
                <div class="dm-terminal-bar">
                    <span class="dm-tb-dot red" aria-hidden="true"></span>
                    <span class="dm-tb-dot yellow" aria-hidden="true"></span>
                    <span class="dm-tb-dot green" aria-hidden="true"></span>
                    <span class="dm-terminal-title">devmarket@lite:~/pages — bash</span>
                    <span class="dm-terminal-status">EXIT 404</span>
                </div>

                <div class="dm-terminal-body" id="dmTerminalBody" role="log" aria-live="polite">
                    <div class="dm-term-line"><span class="dm-prompt">devmarket@lite:~/pages$</span> <span class="dm-cmd-text">make 404</span></div>
                    <div class="dm-term-line"><span class="dm-err-strong">ERROR:</span> <span class="dm-err">Requested route could not be resolved.</span></div>
                    <div class="dm-term-line"><span class="dm-err-strong">HTTP STATUS:</span> <span class="dm-err">404 NOT FOUND</span></div>
                    <div class="dm-term-line"><span class="dm-muted">The requested page does not exist in the marketplace.</span></div>
                    <div class="dm-term-line is-gap"><span class="dm-prompt">devmarket@lite:~/pages$</span> <span class="dm-cmd-text">make help</span></div>
                    <div class="dm-term-line">
                        <div class="dm-cmd-grid">
                            <a class="dm-cmd-chip" href="{{ route('home.index') }}"><strong>home</strong><span>Go to homepage</span></a>
                            <a class="dm-cmd-chip" href="{{ route('projects.index') }}"><strong>explore</strong><span>Marketplace projects</span></a>
                            <a class="dm-cmd-chip" href="{{ route('categories') }}"><strong>categories</strong><span>Browse categories</span></a>
                            <a class="dm-cmd-chip" href="{{ route('technologies.index') }}"><strong>technologies</strong><span>Browse tech stacks</span></a>
                            <a class="dm-cmd-chip" href="{{ route('about.about') }}"><strong>about</strong><span>About DevMarket Lite</span></a>
                        </div>
                    </div>
                </div>

                <form class="dm-terminal-input-row" id="dmTerminalForm" autocomplete="off">
                    <label for="dmTerminalInput" class="dm-terminal-input-prompt">devmarket@lite:~/pages$</label>
                    <div class="dm-terminal-input-wrap">
                        <input
                            type="text"
                            id="dmTerminalInput"
                            class="dm-terminal-input"
                            placeholder="type 'help', 'home', 'explore', 'search'..."
                            aria-label="Terminal command input"
                            spellcheck="false"
                            autocapitalize="off"
                            autocomplete="off"
                        >
                    </div>
                    <button type="submit" class="dm-terminal-submit" aria-label="Execute command">Run</button>
                </form>
            </section>
        </main>

        <!-- Minimal Footer -->
        <footer class="dm-term-footer">
            <span>&copy; 2026 DevMarket Lite</span>
            <span>&middot;</span>
            <a href="{{ route('home.index') }}">home</a>
            <a href="{{ route('projects.index') }}">explore</a>
            <a href="{{ route('categories') }}">categories</a>
            <a href="{{ route('technologies.index') }}">technologies</a>
        </footer>
    </div>

    {{-- Reuse existing Global Search & Command Palette --}}
    @include('components.global-search')
    <script src="{{ asset('assets/js/global-search.js') }}"></script>
    <script src="{{ asset('assets/js/errors/404.js') }}"></script>
</body>

</html>
