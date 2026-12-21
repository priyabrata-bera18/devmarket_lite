// {{-- Google Translate & Language Selector Engine --}}

    function googleTranslateElementInit() {
        new google.translate.TranslateElement({
            pageLanguage: 'en',
            includedLanguages: 'en,bn',
            autoDisplay: false
        }, 'google_translate_element');
    }

    function changeSiteLanguage(langCode, labelText) {
        // Set cookie for Google Translate
        if (langCode === 'en') {
            document.cookie = "googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;";
            document.cookie = "googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/; domain=" + window.location.hostname;
            document.cookie = "googtrans=/en/en; path=/;";
            document.cookie = "googtrans=/en/en; path=/; domain=" + window.location.hostname;
        } else {
            document.cookie = "googtrans=/en/" + langCode + "; path=/;";
            document.cookie = "googtrans=/en/" + langCode + "; path=/; domain=" + window.location.hostname;
        }
        localStorage.setItem('devmarket_lang', langCode);

        // Update dropdown label and active states
        const label = document.getElementById('currentLangLabel');
        if (label) label.textContent = labelText;

        const optEn = document.getElementById('langOptEn');
        const optBn = document.getElementById('langOptBn');
        if (langCode === 'bn') {
            if (optBn) optBn.classList.add('active');
            if (optEn) optEn.classList.remove('active');
        } else {
            if (optEn) optEn.classList.add('active');
            if (optBn) optBn.classList.remove('active');
        }

        // Trigger Google Translate frame select if available
        const select = document.querySelector('.goog-te-combo');
        if (select) {
            select.value = langCode;
            select.dispatchEvent(new Event('change'));
        } else {
            // Reload to apply cookie translation
            window.location.reload();
        }
    }

    // Restore saved language state on page load
    document.addEventListener('DOMContentLoaded', () => {
        const savedLang = localStorage.getItem('devmarket_lang');
        const label = document.getElementById('currentLangLabel');
        const optEn = document.getElementById('langOptEn');
        const optBn = document.getElementById('langOptBn');

        if (savedLang === 'bn') {
            if (label) label.textContent = 'বাংলা (Bengali)';
            if (optBn) optBn.classList.add('active');
            if (optEn) optEn.classList.remove('active');
        } else {
            if (label) label.textContent = 'English (US)';
            if (optEn) optEn.classList.add('active');
            if (optBn) optBn.classList.remove('active');
        }

        // Floating Animated Rocket Back to Top Button
        const backToTopBtn = document.getElementById('floatingBackToTop');
        if (backToTopBtn) {
            let isLaunching = false;
            let launchTimer = null;

            const toggleBackToTop = () => {
                if (isLaunching) return;
                if (window.scrollY > 300) {
                    backToTopBtn.classList.add('is-visible');
                } else {
                    backToTopBtn.classList.remove('is-visible');
                }
            };

            backToTopBtn.addEventListener('click', () => {
                if (isLaunching) return;
                isLaunching = true;
                backToTopBtn.classList.add('is-launching');

                window.scrollTo({ top: 0, behavior: 'smooth' });

                clearTimeout(launchTimer);
                launchTimer = setTimeout(() => {
                    // Hide immediately while blast-off animation is still at opacity: 0
                    if (window.scrollY <= 300) {
                        backToTopBtn.style.transition = 'none';
                        backToTopBtn.classList.remove('is-visible');
                        backToTopBtn.classList.remove('is-launching');
                        // Force reflow before restoring normal transition
                        void backToTopBtn.offsetWidth;
                        backToTopBtn.style.transition = '';
                    } else {
                        backToTopBtn.classList.remove('is-launching');
                    }
                    isLaunching = false;
                    toggleBackToTop();
                }, 900);
            });

            window.addEventListener('scroll', toggleBackToTop, { passive: true });
            toggleBackToTop(); // Initial check
        }
    });

