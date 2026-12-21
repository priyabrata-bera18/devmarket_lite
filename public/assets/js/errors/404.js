(function () {
    'use strict';

    const root = document.getElementById('dmTermPage');
    const asciiEl = document.getElementById('dmAscii404');
    const outputEl = document.getElementById('dmTerminalBody');
    const inputEl = document.getElementById('dmTerminalInput');
    const formEl = document.getElementById('dmTerminalForm');
    const skipBtn = document.getElementById('dmSkipBtn');
    const canvas = document.getElementById('dmGlyphCanvas');

    if (!root || !asciiEl || !outputEl || !inputEl || !formEl) return;

    const routes = {
        home: root.dataset.home || '/',
        explore: root.dataset.explore || '/projects',
        categories: root.dataset.categories || '/categories',
        technologies: root.dataset.technologies || '/technologies',
        about: root.dataset.about || '/about',
    };
    const requestedPath = root.dataset.path || 'unknown';
    const PROMPT = 'devmarket@lite:~/pages$';
    const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const COMMAND_LIST = [
        { cmd: 'home', desc: 'Go to homepage' },
        { cmd: 'explore', desc: 'Browse marketplace projects' },
        { cmd: 'categories', desc: 'Browse project categories' },
        { cmd: 'technologies', desc: 'Browse tech stacks' },
        { cmd: 'search', desc: 'Open Global Search palette' },
        { cmd: 'about', desc: 'About DevMarket Lite' },
        { cmd: 'clean', desc: 'Clear & reset terminal' },
        { cmd: 'all', desc: 'Replay 404 intro animation' },
        { cmd: 'help', desc: 'Show available commands' },
    ];

    const history = [];
    let historyIndex = -1;
    let introTimers = [];
    let introFinished = false;
    let glitchTimer = null;

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function clearIntroTimers() {
        introTimers.forEach(id => clearTimeout(id));
        introTimers = [];
    }

    function scrollToBottom() {
        outputEl.scrollTop = outputEl.scrollHeight;
    }

    function appendLine(html, extraClass) {
        const div = document.createElement('div');
        div.className = 'dm-term-line' + (extraClass ? ' ' + extraClass : '');
        div.innerHTML = html;
        outputEl.appendChild(div);
        scrollToBottom();
        return div;
    }

    function buildHelpGrid() {
        const items = COMMAND_LIST.map(item =>
            `<button type="button" class="dm-cmd-chip" data-run-cmd="${item.cmd}"><strong>${item.cmd}</strong><span>${item.desc}</span></button>`
        ).join('');
        return `<div class="dm-cmd-grid">${items}</div>`;
    }

    function renderStaticIntro() {
        clearIntroTimers();
        introFinished = true;
        if (skipBtn) skipBtn.classList.add('is-hidden');
        outputEl.innerHTML = '';

        appendLine(`<span class="dm-prompt">${PROMPT}</span> <span class="dm-cmd-text">make 404</span>`);
        appendLine(`<span class="dm-err-strong">ERROR:</span> <span class="dm-err">Requested route could not be resolved.</span>`);
        appendLine(`<span class="dm-err-strong">HTTP STATUS:</span> <span class="dm-err">404 NOT FOUND</span>`);
        appendLine(`<span class="dm-muted">Target: /${escapeHtml(requestedPath)}</span>`);
        appendLine(`<span class="dm-muted">The requested page does not exist in the marketplace.</span>`);
        appendLine(`<span class="dm-prompt">${PROMPT}</span> <span class="dm-cmd-text">make help</span>`, 'is-gap');
        appendLine(buildHelpGrid());
        appendLine(`<span class="dm-muted">Tip: type a command below or click any command above.</span>`);
    }

    function playIntro() {
        clearIntroTimers();
        introFinished = false;
        outputEl.innerHTML = '';

        if (prefersReducedMotion) {
            renderStaticIntro();
            return;
        }

        if (skipBtn) skipBtn.classList.remove('is-hidden');

        const steps = [
            { delay: 80, html: `<span class="dm-prompt">${PROMPT}</span> <span class="dm-cmd-text">make 404</span>` },
            { delay: 320, html: `<span class="dm-err-strong">ERROR:</span> <span class="dm-err">Requested route could not be resolved.</span>` },
            { delay: 560, html: `<span class="dm-err-strong">HTTP STATUS:</span> <span class="dm-err">404 NOT FOUND</span>` },
            { delay: 780, html: `<span class="dm-muted">Target: /${escapeHtml(requestedPath)}</span>` },
            { delay: 980, html: `<span class="dm-muted">The requested page does not exist in the marketplace.</span>` },
            { delay: 1320, html: `<span class="dm-prompt">${PROMPT}</span> <span class="dm-cmd-text">make help</span>`, cls: 'is-gap' },
            { delay: 1580, html: buildHelpGrid() },
            { delay: 1800, html: `<span class="dm-muted">Tip: type a command below or click any command above.</span>`, done: true },
        ];

        steps.forEach(step => {
            const id = setTimeout(() => {
                appendLine(step.html, step.cls || '');
                if (step.done) {
                    introFinished = true;
                    if (skipBtn) skipBtn.classList.add('is-hidden');
                }
            }, step.delay);
            introTimers.push(id);
        });
    }

    function navigateTo(url, label) {
        appendLine(`<span class="dm-ok">Navigating to ${escapeHtml(label)}...</span>`);
        setTimeout(() => {
            window.location.href = url;
        }, 280);
    }

    function runCommand(raw) {
        const trimmed = (raw || '').trim();
        if (!trimmed) return;

        if (!introFinished) {
            renderStaticIntro();
        }

        history.push(trimmed);
        historyIndex = history.length;

        appendLine(`<span class="dm-prompt">${PROMPT}</span> <span class="dm-cmd-text">${escapeHtml(trimmed)}</span>`, 'is-gap');

        const normalized = trimmed.toLowerCase().replace(/^make\s+/, '');

        switch (normalized) {
            case 'help':
            case '?':
                appendLine(`<span class="dm-muted">Available commands:</span>`);
                appendLine(buildHelpGrid());
                break;

            case 'home':
            case 'cd /':
                navigateTo(routes.home, 'DevMarket Lite');
                break;

            case 'explore':
            case 'projects':
                navigateTo(routes.explore, 'Marketplace Projects');
                break;

            case 'categories':
                navigateTo(routes.categories, 'Categories');
                break;

            case 'technologies':
            case 'tech':
            case 'stacks':
                navigateTo(routes.technologies, 'Technologies');
                break;

            case 'about':
                navigateTo(routes.about, 'About DevMarket Lite');
                break;

            case 'search':
                if (typeof window.dmOpenGlobalSearch === 'function') {
                    appendLine(`<span class="dm-ok">Opening Global Search palette...</span>`);
                    window.dmOpenGlobalSearch('');
                } else {
                    appendLine(`<span class="dm-warn">Global Search palette unavailable here. Redirecting to Projects...</span>`);
                    setTimeout(() => { window.location.href = routes.explore; }, 500);
                }
                break;

            case 'clean':
            case 'clear':
                renderStaticIntro();
                break;

            case 'all':
            case 'replay':
                playIntro();
                triggerGlitch();
                break;

            case '404':
                appendLine(`<span class="dm-err-strong">HTTP STATUS:</span> <span class="dm-err">404 NOT FOUND — target /${escapeHtml(requestedPath)}</span>`);
                break;

            default:
                appendLine(`<span class="dm-err">Command not found:</span> <span class="dm-cmd-text">${escapeHtml(trimmed)}</span>`);
                appendLine(`<span class="dm-muted">Type <span class="dm-ok">help</span> to see available commands.</span>`);
                break;
        }
    }

    function triggerGlitch() {
        if (prefersReducedMotion) return;
        asciiEl.classList.add('is-glitch');
        setTimeout(() => asciiEl.classList.remove('is-glitch'), 120);
    }

    function scheduleGlitch() {
        if (prefersReducedMotion) return;
        const wait = 2600 + Math.random() * 4800;
        glitchTimer = setTimeout(() => {
            if (!document.hidden) triggerGlitch();
            scheduleGlitch();
        }, wait);
    }

    /* Live ASCII character shimmer inside the 404 banner */
    const ASCII_ORIGINAL = asciiEl.textContent || '';
    const ASCII_MUTATE_POOL = ['#', '@', '%', '*', '+', '=', ':', '0', '4'];
    let shimmerTimer = null;

    function shimmerAscii() {
        if (prefersReducedMotion || document.hidden || !ASCII_ORIGINAL) return;
        const chars = ASCII_ORIGINAL.split('');
        const mutCount = 8;
        for (let i = 0; i < mutCount; i++) {
            const idx = Math.floor(Math.random() * chars.length);
            const ch = chars[idx];
            if (ch !== ' ' && ch !== '\n') {
                chars[idx] = ASCII_MUTATE_POOL[Math.floor(Math.random() * ASCII_MUTATE_POOL.length)];
            }
        }
        asciiEl.textContent = chars.join('');
    }

    function startShimmer() {
        if (prefersReducedMotion) return;
        shimmerTimer = setInterval(shimmerAscii, 140);
    }

    /* ======================================================================
       Falling Glyph Particle Canvas (disintegrating bottom of ASCII 404)
       ====================================================================== */
    const GLYPHS = ['0', '1', '4', '#', '%', '=', '+', '-', ':', '.', '/', '*', 'x', ';', '|'];
    let ctx = null;
    let width = 0;
    let height = 0;
    let rafId = null;
    let particles = [];
    let ambientParticles = [];
    let lastSpawn = 0;

    function resizeCanvas() {
        if (!canvas) return;
        const dpr = Math.min(window.devicePixelRatio || 1, 2);
        width = window.innerWidth;
        height = window.innerHeight;
        canvas.width = Math.floor(width * dpr);
        canvas.height = Math.floor(height * dpr);
        canvas.style.width = width + 'px';
        canvas.style.height = height + 'px';
        ctx = canvas.getContext('2d');
        if (ctx) ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    }

    function createAmbient() {
        ambientParticles = [];
        const count = width < 640 ? 10 : 18;
        for (let i = 0; i < count; i++) {
            ambientParticles.push({
                x: Math.random() * width,
                y: Math.random() * height,
                vy: -0.15 - Math.random() * 0.25,
                vx: (Math.random() - 0.5) * 0.2,
                size: 1 + Math.random() * 1.6,
                alpha: 0.12 + Math.random() * 0.28,
            });
        }
    }

    function spawnFallingGlyph() {
        const maxCount = width < 640 ? 28 : 56;
        if (particles.length >= maxCount) return;

        const rect = asciiEl.getBoundingClientRect();
        if (rect.width <= 0 || rect.height <= 0) return;

        const x = rect.left + Math.random() * rect.width;
        const y = rect.bottom - Math.random() * Math.min(28, rect.height * 0.28);
        particles.push({
            x,
            y,
            vx: (Math.random() - 0.5) * 0.35,
            vy: 0.75 + Math.random() * 1.65,
            alpha: 0.65 + Math.random() * 0.35,
            fade: 0.004 + Math.random() * 0.006,
            size: width < 640 ? 9 + Math.random() * 3 : 10 + Math.random() * 4,
            char: GLYPHS[Math.floor(Math.random() * GLYPHS.length)],
            pink: Math.random() > 0.55,
        });
    }

    function animateCanvas(ts) {
        if (!ctx || document.hidden || prefersReducedMotion) {
            rafId = null;
            return;
        }

        ctx.clearRect(0, 0, width, height);

        // Ambient floating red dust
        for (let i = 0; i < ambientParticles.length; i++) {
            const p = ambientParticles[i];
            p.x += p.vx;
            p.y += p.vy;
            if (p.y < -10) {
                p.y = height + 10;
                p.x = Math.random() * width;
            }
            if (p.x < -10) p.x = width + 10;
            if (p.x > width + 10) p.x = -10;
            ctx.fillStyle = `rgba(255, 68, 108, ${p.alpha})`;
            ctx.fillRect(p.x, p.y, p.size, p.size);
        }

        // Spawn disintegrating glyphs from bottom edge of 404
        const interval = width < 640 ? 120 : 68;
        if (ts - lastSpawn > interval) {
            spawnFallingGlyph();
            if (width >= 640 && Math.random() > 0.45) spawnFallingGlyph();
            lastSpawn = ts;
        }

        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';

        for (let i = particles.length - 1; i >= 0; i--) {
            const g = particles[i];
            g.x += g.vx;
            g.y += g.vy;
            g.vy += 0.012;
            g.alpha -= g.fade;

            if (g.alpha <= 0.02 || g.y > height + 20) {
                particles.splice(i, 1);
                continue;
            }

            ctx.font = `600 ${g.size}px "JetBrains Mono", monospace`;
            ctx.fillStyle = g.pink
                ? `rgba(255, 107, 139, ${g.alpha})`
                : `rgba(255, 51, 95, ${g.alpha})`;
            ctx.fillText(g.char, g.x, g.y);
        }

        rafId = requestAnimationFrame(animateCanvas);
    }

    function startCanvas() {
        if (!canvas || prefersReducedMotion) return;
        resizeCanvas();
        createAmbient();
        if (!rafId) rafId = requestAnimationFrame(animateCanvas);
    }

    // Event bindings
    formEl.addEventListener('submit', (e) => {
        e.preventDefault();
        const cmd = inputEl.value;
        inputEl.value = '';
        runCommand(cmd);
    });

    inputEl.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowUp') {
            if (!history.length) return;
            e.preventDefault();
            historyIndex = Math.max(0, historyIndex - 1);
            inputEl.value = history[historyIndex] || '';
        } else if (e.key === 'ArrowDown') {
            if (!history.length) return;
            e.preventDefault();
            historyIndex = Math.min(history.length, historyIndex + 1);
            inputEl.value = historyIndex < history.length ? history[historyIndex] : '';
        }
    });

    outputEl.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-run-cmd]');
        if (btn) {
            const cmd = btn.getAttribute('data-run-cmd');
            inputEl.value = '';
            runCommand(cmd);
            inputEl.focus();
            return;
        }
        // Clicking empty terminal space focuses command input
        if (!window.getSelection()?.toString()) {
            inputEl.focus();
        }
    });

    skipBtn?.addEventListener('click', () => {
        renderStaticIntro();
        inputEl.focus();
    });

    window.addEventListener('resize', () => {
        if (prefersReducedMotion) return;
        resizeCanvas();
        createAmbient();
    });

    document.addEventListener('visibilitychange', () => {
        if (!document.hidden && !prefersReducedMotion && !rafId) {
            rafId = requestAnimationFrame(animateCanvas);
        }
    });

    window.addEventListener('beforeunload', () => {
        clearIntroTimers();
        if (glitchTimer) clearTimeout(glitchTimer);
        if (shimmerTimer) clearInterval(shimmerTimer);
        if (rafId) cancelAnimationFrame(rafId);
    });

    // Boot
    playIntro();
    startCanvas();
    scheduleGlitch();
    startShimmer();
})();
