function escapeHtml(str) {
    return String(str).replace(/[&<>"']/g, (ch) => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;'
    }[ch]));
}

function normalizePage(rawPage) {
    if (rawPage === null || rawPage === '') return 'home';
    const raw = rawPage.toLowerCase().trim().replace(/\.html$/, '');
    if (raw === 'hone') return 'home';
    return /^[a-z0-9_-]+$/.test(raw) ? raw : null;
}

function getPageName() {
    const params = new URLSearchParams(location.search);

    // যদি URL-এ কোনো query parameter থাকে কিন্তু 'page' না থাকে (যেমন ?pages=project), তবে invalid ধরবে
    if ([...params.keys()].length > 0 && !params.has('page')) {
        return null;
    }

    return normalizePage(params.get('page'));
}

function render404(content, requestedPage) {
    const safePage = escapeHtml(requestedPage || 'requested');
    const safePathPage = escapeHtml(requestedPage || 'unknown');

    document.title = 'GreenVision | 404 Not Found';
    content.innerHTML = `
        <div class="flex min-h-[75vh] flex-col items-center justify-center bg-black px-4 py-20 text-center text-white">
            <span class="rounded-full border border-red-500/30 bg-red-500/10 px-4 py-1 text-xs font-semibold uppercase tracking-widest text-red-400">
                Page Not Found
            </span>
            <h2 class="mt-4 text-7xl font-extrabold text-red-500 sm:text-8xl">404</h2>
            <p class="mt-4 max-w-md text-base text-gray-300">
                দুঃখিত, <strong class="text-[#41BA7E]">${safePage}</strong> পেজটি খুঁজে পাওয়া যায়নি বা ফাইলটি অনুপস্থিত।
            </p>
            <p class="mt-1 text-xs text-gray-500">
                Checked path: <code>component/${safePathPage}.html</code>
            </p>
            <a href="?page=home" class="mt-8 inline-flex items-center gap-2 rounded-full bg-[#41BA7E] px-7 py-3 text-sm font-bold text-white transition hover:bg-red-500">
                <i class="bx bx-home-alt text-lg"></i>
                Go to Home
            </a>
        </div>
    `;
}

function replayPageAnimations(container) {
    if (!container) return;
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    container.querySelectorAll('[data-anim]').forEach((el) => {
        const anim = el.dataset.anim;
        el.classList.remove('animate__animated', anim);
        if (!reduceMotion) {
            void el.offsetWidth;
            el.classList.add('animate__animated', anim);
        }
    });
}

function setMobileMenuState(isOpen) {
    const mobileMenu = document.getElementById('mobileMenu');
    const menuToggle = document.getElementById('menuToggle');
    const menuIcon = document.getElementById('menuIcon');

    if (!mobileMenu) return;
    mobileMenu.classList.toggle('hidden', !isOpen);
    menuToggle?.setAttribute('aria-expanded', String(isOpen));

    if (menuIcon) {
        menuIcon.classList.toggle('bx-menu', !isOpen);
        menuIcon.classList.toggle('bx-x', isOpen);
    }
}

function loadScriptOnce(src) {
    return new Promise((resolve) => {
        const existing = document.querySelector(`script[data-dynamic-script="true"][data-script-src="${src}"]`);
        if (existing) {
            existing.remove();
        }

        const script = document.createElement('script');
        script.src = `${src}?t=${Date.now()}`;
        script.setAttribute('data-dynamic-script', 'true');
        script.setAttribute('data-script-src', src);
        script.onload = () => resolve(true);
        script.onerror = () => {
            console.warn(`Optional script not loaded: ${src}`);
            resolve(false);
        };
        document.body.appendChild(script);
    });
}

async function reloadPageScripts() {
    const scripts = [
        'js/script.js',
        'js/services.js',
        'js/projects.js',
        'js/gallery.js',
        'js/career.js',
        'js/client-slider.js'
    ];

    document.querySelectorAll('script[data-dynamic-script="true"]').forEach((s) => s.remove());
    await Promise.all(scripts.map(loadScriptOnce));
}

function safeCall(fnName) {
    try {
        if (typeof window[fnName] === 'function') {
            window[fnName]();
        }
    } catch (err) {
        console.error(`Error running ${fnName}:`, err);
    }
}

function runPageInitializers(page) {
    if (page === 'services') {
        safeCall('initServices');
    }
    if (page === 'home') {
        safeCall('loadHeroSliderData');
    }
    if (page === 'gallery') {
        safeCall('fetchGalleryData');
    }

    safeCall('initClientSlider');
    safeCall('initProjects');
    safeCall('initScrollTicker');
}

let activeNavigationId = 0;

async function loadPage(pushState = false, targetUrl = null) {
    const navigationId = ++activeNavigationId;

    if (targetUrl && pushState) {
        history.pushState({}, '', targetUrl);
    }

    const searchParams = new URLSearchParams(location.search);
    const rawParam = searchParams.get('page');
    const page = getPageName();
    const content = document.getElementById('app-content');

    if (!content) {
        console.error('Error: #app-content element not found in DOM.');
        return;
    }

    setMobileMenuState(false);
    content.innerHTML = '';

    // ভুল প্যারামিটার বা অজানা নাম থাকলে সরাসরি 404 দেখাবে
    if (!page) {
        const invalidLabel = rawParam || [...searchParams.keys()].join(', ') || 'invalid-url';
        updateActiveNav('');
        render404(content, invalidLabel);
        window.scrollTo({ top: 0, behavior: 'smooth' });
        return;
    }

    if (rawParam && rawParam.toLowerCase().trim() !== page) {
        searchParams.set('page', page);
        history.replaceState({ page }, '', `${location.pathname}?${searchParams.toString()}`);
    } else if (pushState) {
        history.replaceState({ page }, '', location.href);
    }

    content.innerHTML = `
        <div class="flex min-h-[70vh] items-center justify-center bg-black">
            <div class="h-10 w-10 animate-spin rounded-full border-4 border-red-500 border-t-[#41BA7E]"></div>
        </div>
    `;

    try {
        const res = await fetch(`component/${page}.html`, { cache: 'no-store' });
        if (navigationId !== activeNavigationId) return;

        if (!res.ok) {
            throw new Error(`HTTP ${res.status} - component/${page}.html not found`);
        }

        const html = await res.text();
        if (navigationId !== activeNavigationId) return;

        content.innerHTML = html;

        const label = page
            .split('-')
            .map((w) => w.charAt(0).toUpperCase() + w.slice(1))
            .join(' ');
        document.title = `GreenVision | ${label}`;

        updateActiveNav(page);
        replayPageAnimations(content);
        await reloadPageScripts();
        if (navigationId !== activeNavigationId) return;

        runPageInitializers(page);
        window.scrollTo({ top: 0, behavior: 'smooth' });
    } catch (err) {
        if (navigationId !== activeNavigationId) return;
        console.error('Page Load Error:', err);
        updateActiveNav('');
        render404(content, page);
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
}

function updateActiveNav(page) {
    document.querySelectorAll('.nav-link, .mobile-link').forEach((link) => {
        const href = link.getAttribute('href') || '';
        if (!href.includes('page')) return;

        let hrefPage = null;
        try {
            const url = new URL(href, location.origin);
            if (url.searchParams.has('page')) {
                hrefPage = normalizePage(url.searchParams.get('page'));
            }
        } catch (_) {}

        const isActive = Boolean(page) && hrefPage === page;
        const isDesktop = link.classList.contains('nav-link');

        link.classList.toggle('active', isActive);
        if (isDesktop) {
            link.classList.toggle('text-red-500', isActive);
        } else {
            link.classList.toggle('text-[#41BA7E]', isActive);
            link.classList.toggle('bg-white/5', isActive);
        }
        link.setAttribute('aria-current', isActive ? 'page' : 'false');
    });
}

function initScrollEffects() {
    const navbar = document.getElementById('navbar');
    const backToTop = document.getElementById('backToTop');
    let lastScroll = window.scrollY || 0;

    function handleScroll() {
        const currentScroll = window.scrollY || document.documentElement.scrollTop || 0;
        const mobileMenu = document.getElementById('mobileMenu');
        const menuOpen = mobileMenu && !mobileMenu.classList.contains('hidden');

        if (navbar) {
            if (currentScroll > 20) {
                navbar.classList.remove('bg-transparent');
                navbar.classList.add('bg-black/90', 'backdrop-blur-md', 'shadow-lg');
            } else {
                navbar.classList.add('bg-transparent');
                navbar.classList.remove('bg-black/90', 'backdrop-blur-md', 'shadow-lg', '-translate-y-full');
            }

            if (!menuOpen && Math.abs(currentScroll - lastScroll) > 10) {
                if (currentScroll > lastScroll && currentScroll > 120) {
                    navbar.classList.add('-translate-y-full');
                } else {
                    navbar.classList.remove('-translate-y-full');
                }
            }
        }

        if (backToTop) {
            const showBtn = currentScroll > 300;
            backToTop.classList.toggle('opacity-0', !showBtn);
            backToTop.classList.toggle('pointer-events-none', !showBtn);
            backToTop.classList.toggle('translate-y-5', !showBtn);
        }

        lastScroll = currentScroll;
    }

    window.addEventListener('scroll', handleScroll, { passive: true });
    handleScroll();
}

if (!window.__greenVisionRouterBound) {
    window.__greenVisionRouterBound = true;

    document.addEventListener('click', (e) => {
        const menuToggle = e.target.closest('#menuToggle');
        if (menuToggle) {
            const mobileMenu = document.getElementById('mobileMenu');
            const isCurrentlyHidden = mobileMenu?.classList.contains('hidden');
            setMobileMenuState(Boolean(isCurrentlyHidden));
            return;
        }

        const pagesToggle = e.target.closest('#pagesToggle');
        if (pagesToggle) {
            const pagesMenu = document.getElementById('pagesMenu');
            const pagesIcon = document.getElementById('pagesIcon');
            if (pagesMenu) {
                const isOpen = !pagesMenu.classList.toggle('hidden');
                pagesToggle.setAttribute('aria-expanded', String(isOpen));
                pagesIcon?.classList.toggle('rotate-180', isOpen);
            }
            return;
        }

        if (e.target.closest('#backToTop')) {
            window.scrollTo({ top: 0, behavior: 'smooth' });
            return;
        }

        const link = e.target.closest('a[href*="page"]');
        if (!link || link.target === '_blank' || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;

        const url = new URL(link.href, location.origin);
        if (url.origin !== location.origin) return;

        const hasPageKey = url.searchParams.has('page');
        const hasWrongKey = [...url.searchParams.keys()].length > 0 && !hasPageKey;
        if (!hasPageKey && !hasWrongKey) return;

        e.preventDefault();
        loadPage(true, `${location.pathname}${url.search}`);
    });

    window.addEventListener('popstate', () => loadPage(false));
}

function initApp() {
    const yearEl = document.getElementById('footerYear');
    if (yearEl) yearEl.textContent = new Date().getFullYear();

    initScrollEffects();
    loadPage(false);
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initApp);
} else {
    initApp();
}