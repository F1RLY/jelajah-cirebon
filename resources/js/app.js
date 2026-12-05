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

// Tab Filter pada halaman Agenda & Berita
const agendaTabs = document.querySelectorAll('[data-tab-target]');
const agendaSection = document.getElementById('section-agenda');
const newsSection = document.getElementById('section-berita');

if (agendaTabs.length > 0 && agendaSection && newsSection) {
    agendaTabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            const target = tab.dataset.tabTarget;

            agendaTabs.forEach((btn) => {
                btn.classList.remove('bg-[#173d36]', 'text-[#fffaf2]');
                btn.classList.add('border', 'border-[#173d36]/15', 'bg-[#f5efe5]', 'text-[#173d36]');
            });
            tab.classList.add('bg-[#173d36]', 'text-[#fffaf2]');
            tab.classList.remove('border', 'border-[#173d36]/15', 'bg-[#f5efe5]', 'text-[#173d36]');

            if (target === 'all') {
                agendaSection.classList.remove('hidden');
                newsSection.classList.remove('hidden');
            } else if (target === 'agenda') {
                agendaSection.classList.remove('hidden');
                newsSection.classList.add('hidden');
            } else if (target === 'berita') {
                agendaSection.classList.add('hidden');
                newsSection.classList.remove('hidden');
            }
        });
    });
}
