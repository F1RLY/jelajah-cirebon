const revealElements = document.querySelectorAll('main > section, main > article');

document.documentElement.classList.add('has-js');

if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    revealElements.forEach((element, index) => {
        element.classList.add('reveal-on-scroll');
        element.style.setProperty('--reveal-delay', `${Math.min(index * 70, 280)}ms`);
    });

    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
            } else if (entry.boundingClientRect.top > 0) {
                // Saat scroll naik dan elemen berada di bawah viewport, hilangkan class agar saat scroll turun teranimasi ulang
                entry.target.classList.remove('is-visible');
            }
        });
    }, { threshold: 0.1 });

    revealElements.forEach((element) => revealObserver.observe(element));
} else {
    revealElements.forEach((element) => element.classList.add('is-visible'));
}
