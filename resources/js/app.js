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

// Popup Detail Modal (Agenda & Berita)
const detailModal = document.getElementById('detail-modal');
const detailModalPanel = document.getElementById('detail-modal-panel');
const detailModalBackdrop = detailModal?.querySelector('[data-modal-close]');

if (detailModal && detailModalPanel) {
    const els = {
        image: document.getElementById('detail-modal-image'),
        badge: document.getElementById('detail-modal-badge'),
        dateBox: document.getElementById('detail-modal-date-box'),
        dateMonth: document.getElementById('detail-modal-date-month'),
        dateDay: document.getElementById('detail-modal-date-day'),
        eyebrow: document.getElementById('detail-modal-eyebrow'),
        title: document.getElementById('detail-modal-title'),
        metaDateLabel: document.getElementById('detail-modal-meta-date-label'),
        metaDate: document.getElementById('detail-modal-meta-date'),
        metaLocationLabel: document.getElementById('detail-modal-meta-location-label'),
        metaLocation: document.getElementById('detail-modal-meta-location'),
        metaRegionLabel: document.getElementById('detail-modal-meta-region-label'),
        metaRegion: document.getElementById('detail-modal-meta-region'),
        excerptBox: document.getElementById('detail-modal-excerpt-box'),
        excerpt: document.getElementById('detail-modal-excerpt'),
        bodyHeading: document.getElementById('detail-modal-body-heading'),
        body: document.getElementById('detail-modal-body'),
        extraBox: document.getElementById('detail-modal-extra-box'),
        extraHoursWrap: document.getElementById('detail-modal-extra-hours-wrap'),
        extraHours: document.getElementById('detail-modal-extra-hours'),
        extraTicketWrap: document.getElementById('detail-modal-extra-ticket-wrap'),
        extraTicket: document.getElementById('detail-modal-extra-ticket'),
        extraAddressWrap: document.getElementById('detail-modal-extra-address-wrap'),
        extraAddress: document.getElementById('detail-modal-extra-address'),
        mapsLink: document.getElementById('detail-modal-maps-link'),
        facilitiesBox: document.getElementById('detail-modal-facilities-box'),
        facilities: document.getElementById('detail-modal-facilities'),
        link: document.getElementById('detail-modal-link'),
        linkLabel: document.getElementById('detail-modal-link-label'),
    };

    let lastFocusedElement = null;

    const toggleBlock = (el, show, displayClass = 'block') => {
        if (!el) return;
        if (show) {
            el.classList.remove('hidden');
            if (displayClass) el.classList.add(displayClass);
        } else {
            el.classList.add('hidden');
            if (displayClass) el.classList.remove(displayClass);
        }
    };

    const openDetailModal = (payload) => {
        lastFocusedElement = document.activeElement;

        els.image.src = payload.image || '';
        els.image.alt = payload.title || '';
        els.badge.textContent = payload.badge || 'Informasi';
        els.eyebrow.textContent = payload.eyebrow || '';
        els.title.textContent = payload.title || '';

        if (payload.type === 'event' && payload.month && payload.day) {
            toggleBlock(els.dateBox, true, 'flex');
            els.dateMonth.textContent = payload.month;
            els.dateDay.textContent = payload.day;
        } else {
            toggleBlock(els.dateBox, false, 'flex');
        }

        els.metaDateLabel.textContent = payload.metaDateLabel || 'Tanggal';
        els.metaDate.textContent = payload.metaDate || '-';
        els.metaLocationLabel.textContent = payload.metaLocationLabel || 'Lokasi';
        els.metaLocation.textContent = payload.metaLocation || '-';
        els.metaRegionLabel.textContent = payload.metaRegionLabel || 'Wilayah';
        els.metaRegion.textContent = payload.metaRegion || '-';

        if (payload.excerpt) {
            toggleBlock(els.excerptBox, true, 'block');
            els.excerpt.textContent = payload.excerpt;
        } else {
            toggleBlock(els.excerptBox, false, 'block');
            els.excerpt.textContent = '';
        }

        els.bodyHeading.textContent = payload.bodyHeading || 'Pengertian & Penjelasan';
        els.body.textContent = payload.body || '';

        const hasExtra = Boolean(payload.openingHours || payload.ticketInfo || payload.address || payload.mapsUrl);
        toggleBlock(els.extraBox, hasExtra, 'block');
        toggleBlock(els.extraHoursWrap, Boolean(payload.openingHours), 'block');
        if (els.extraHours) els.extraHours.textContent = payload.openingHours || '';
        toggleBlock(els.extraTicketWrap, Boolean(payload.ticketInfo), 'block');
        if (els.extraTicket) els.extraTicket.textContent = payload.ticketInfo || '';
        toggleBlock(els.extraAddressWrap, Boolean(payload.address), 'block');
        if (els.extraAddress) els.extraAddress.textContent = payload.address || '';
        if (els.mapsLink) {
            if (payload.mapsUrl) {
                els.mapsLink.href = payload.mapsUrl;
                toggleBlock(els.mapsLink, true, 'inline-flex');
            } else {
                toggleBlock(els.mapsLink, false, 'inline-flex');
            }
        }

        toggleBlock(els.facilitiesBox, Boolean(payload.facilities), 'block');
        if (els.facilities) els.facilities.textContent = payload.facilities || '';

        if (payload.url) {
            els.link.href = payload.url;
            els.linkLabel.textContent = payload.urlLabel || 'Lihat selengkapnya';
            toggleBlock(els.link, true, 'inline-flex');
        } else {
            toggleBlock(els.link, false, 'inline-flex');
        }

        detailModal.classList.remove('hidden');
        detailModal.classList.add('flex');
        document.body.classList.add('overflow-hidden');

        requestAnimationFrame(() => {
            detailModalBackdrop?.classList.remove('opacity-0');
            detailModalBackdrop?.classList.add('opacity-100');
            detailModalPanel.classList.remove('scale-95', 'opacity-0');
            detailModalPanel.classList.add('scale-100', 'opacity-100');
        });
    };

    const closeDetailModal = () => {
        detailModalBackdrop?.classList.add('opacity-0');
        detailModalBackdrop?.classList.remove('opacity-100');
        detailModalPanel.classList.add('scale-95', 'opacity-0');
        detailModalPanel.classList.remove('scale-100', 'opacity-100');

        window.setTimeout(() => {
            detailModal.classList.add('hidden');
            detailModal.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
            if (lastFocusedElement && typeof lastFocusedElement.focus === 'function') {
                lastFocusedElement.focus();
            }
        }, 180);
    };

    document.addEventListener('click', (event) => {
        const trigger = event.target.closest('[data-detail-trigger]');
        if (trigger) {
            event.preventDefault();
            try {
                const payload = JSON.parse(trigger.dataset.detail || '{}');
                openDetailModal(payload);
            } catch (error) {
                console.error('Gagal membuka detail popup:', error);
            }
            return;
        }

        if (event.target.closest('[data-modal-close]')) {
            closeDetailModal();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !detailModal.classList.contains('hidden')) {
            closeDetailModal();
            return;
        }

        if ((event.key === 'Enter' || event.key === ' ') && document.activeElement?.matches('[data-detail-trigger]')) {
            event.preventDefault();
            document.activeElement.click();
        }
    });
}

// Tab Filter pada halaman Agenda & Berita (tanpa pindah halaman)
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
