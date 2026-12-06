const revealElements = document.querySelectorAll('main > section, main > article');

document.documentElement.classList.add('has-js');

if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    revealElements.forEach((element, index) => {
        element.classList.add('reveal-on-scroll');
        element.style.setProperty('--reveal-delay', `${Math.min(index * 70, 280)}ms`);
    });

    const revealObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });

    revealElements.forEach((element) => revealObserver.observe(element));
} else {
    revealElements.forEach((element) => element.classList.add('is-visible'));
}

const replaceSearchResults = async (url, replaceHistory = true) => {
    const target = document.getElementById('hasil-pencarian');
    if (!target) return;

    const resultTop = target.getBoundingClientRect().top + window.scrollY - 24;
    target.setAttribute('aria-busy', 'true');

    try {
        const response = await fetch(url, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
        });
        if (!response.ok) throw new Error(`Search request failed: ${response.status}`);

        const html = await response.text();
        const documentParser = new DOMParser();
        const nextTarget = documentParser.parseFromString(html, 'text/html').getElementById('hasil-pencarian');
        if (!nextTarget) throw new Error('Search results target missing');

        target.replaceWith(nextTarget);
        if (replaceHistory) window.history.pushState({}, '', url);
        window.scrollTo({ top: resultTop, behavior: 'auto' });
        bindSearchNavigation();
    } catch (error) {
        window.location.assign(url);
    }
};

const bindSearchNavigation = () => {
    const target = document.getElementById('hasil-pencarian');
    if (!target || target.dataset.ajaxBound === 'true') return;
    target.dataset.ajaxBound = 'true';

    target.querySelectorAll('form[action*="#hasil-pencarian"]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            event.preventDefault();
            const url = new URL(form.action, window.location.origin);
            url.search = new URLSearchParams(new FormData(form)).toString();
            replaceSearchResults(url.toString());
        });
    });

    target.querySelectorAll('a[href*="#hasil-pencarian"], a[href*="#section-agenda"], a[href*="#section-berita"]').forEach((link) => {
        link.addEventListener('click', (event) => {
            event.preventDefault();
            replaceSearchResults(link.href);
        });
    });
};

bindSearchNavigation();

// Tab Filter pada halaman Agenda & Berita
const bindAgendaTabs = () => {
    const agendaTabs = document.querySelectorAll('[data-tab-target]');

    agendaTabs.forEach((tab) => {
        if (tab.dataset.tabBound === 'true') return;
        tab.dataset.tabBound = 'true';

        tab.addEventListener('click', () => {
            const agendaSection = document.getElementById('section-agenda');
            const newsSection = document.getElementById('section-berita');
            const agendaSortControls = document.getElementById('agenda-sort-controls');
            if (!agendaSection || !newsSection) return;

            const target = tab.dataset.tabTarget;

            agendaTabs.forEach((btn) => {
                btn.classList.remove('bg-[#d76642]', 'text-white', 'shadow-sm');
                btn.classList.add('border', 'border-[#173d36]/15', 'bg-[#f5efe5]', 'text-[#173d36]');
            });
            tab.classList.add('bg-[#d76642]', 'text-white', 'shadow-sm');
            tab.classList.remove('border', 'border-[#173d36]/15', 'bg-[#f5efe5]', 'text-[#173d36]');

            if (target === 'agenda') {
                agendaSection.classList.remove('hidden');
                newsSection.classList.add('hidden');
                agendaSortControls?.classList.remove('hidden');
            } else if (target === 'berita') {
                agendaSection.classList.add('hidden');
                newsSection.classList.remove('hidden');
                agendaSortControls?.classList.add('hidden');
            }
        });
    });
};

bindAgendaTabs();
