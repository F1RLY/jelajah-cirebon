const revealElements = document.querySelectorAll(
    "main > section, main > article",
);

document.documentElement.classList.add("has-js");

if (!window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
    revealElements.forEach((element, index) => {
        element.classList.add("reveal-on-scroll");
        element.style.setProperty(
            "--reveal-delay",
            `${Math.min(index * 70, 280)}ms`,
        );
    });

    const revealObserver = new IntersectionObserver(
        (entries, observer) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add("is-visible");
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.1 },
    );

    revealElements.forEach((element) => revealObserver.observe(element));
} else {
    revealElements.forEach((element) => element.classList.add("is-visible"));
}

// Popup Detail Modal (Agenda & Berita)
const detailModal = document.getElementById("detail-modal");
const detailModalPanel = document.getElementById("detail-modal-panel");
const detailModalBackdrop = detailModal?.querySelector("[data-modal-close]");

if (detailModal && detailModalPanel) {
    const els = {
        image: document.getElementById("detail-modal-image"),
        badge: document.getElementById("detail-modal-badge"),
        dateBox: document.getElementById("detail-modal-date-box"),
        dateMonth: document.getElementById("detail-modal-date-month"),
        dateDay: document.getElementById("detail-modal-date-day"),
        eyebrow: document.getElementById("detail-modal-eyebrow"),
        title: document.getElementById("detail-modal-title"),
        metaDateLabel: document.getElementById("detail-modal-meta-date-label"),
        metaDate: document.getElementById("detail-modal-meta-date"),
        metaLocationLabel: document.getElementById(
            "detail-modal-meta-location-label",
        ),
        metaLocation: document.getElementById("detail-modal-meta-location"),
        metaRegionLabel: document.getElementById(
            "detail-modal-meta-region-label",
        ),
        metaRegion: document.getElementById("detail-modal-meta-region"),
        excerptBox: document.getElementById("detail-modal-excerpt-box"),
        excerpt: document.getElementById("detail-modal-excerpt"),
        bodyHeading: document.getElementById("detail-modal-body-heading"),
        body: document.getElementById("detail-modal-body"),
        extraBox: document.getElementById("detail-modal-extra-box"),
        extraHoursWrap: document.getElementById(
            "detail-modal-extra-hours-wrap",
        ),
        extraHours: document.getElementById("detail-modal-extra-hours"),
        extraTicketWrap: document.getElementById(
            "detail-modal-extra-ticket-wrap",
        ),
        extraTicketLabel: document.getElementById(
            "detail-modal-extra-ticket-label",
        ),
        extraTicket: document.getElementById("detail-modal-extra-ticket"),
        extraAddressWrap: document.getElementById(
            "detail-modal-extra-address-wrap",
        ),
        extraAddress: document.getElementById("detail-modal-extra-address"),
        mapsLink: document.getElementById("detail-modal-maps-link"),
        mapsNotice: document.getElementById("detail-modal-maps-notice"),
        facilitiesBox: document.getElementById("detail-modal-facilities-box"),
        facilities: document.getElementById("detail-modal-facilities"),
        link: document.getElementById("detail-modal-link"),
        linkLabel: document.getElementById("detail-modal-link-label"),
    };

    let lastFocusedElement = null;

    const toggleBlock = (el, show, displayClass = "block") => {
        if (!el) return;
        if (show) {
            el.classList.remove("hidden");
            if (displayClass) el.classList.add(displayClass);
        } else {
            el.classList.add("hidden");
            if (displayClass) el.classList.remove(displayClass);
        }
    };

    const openDetailModal = (payload) => {
        lastFocusedElement = document.activeElement;

        els.image.src = payload.image || "";
        els.image.alt = payload.title || "";
        els.badge.textContent = payload.badge || "Informasi";
        els.eyebrow.textContent = payload.eyebrow || "";
        els.title.textContent = payload.title || "";

        if (payload.type === "event" && payload.month && payload.day) {
            toggleBlock(els.dateBox, true, "flex");
            els.dateMonth.textContent = payload.month;
            els.dateDay.textContent = payload.day;
        } else {
            toggleBlock(els.dateBox, false, "flex");
        }

        els.metaDateLabel.textContent = payload.metaDateLabel || "Tanggal";
        els.metaDate.textContent = payload.metaDate || "-";
        els.metaLocationLabel.textContent =
            payload.metaLocationLabel || "Lokasi";
        els.metaLocation.textContent = payload.metaLocation || "-";
        els.metaRegionLabel.textContent = payload.metaRegionLabel || "Wilayah";
        els.metaRegion.textContent = payload.metaRegion || "-";

        if (payload.excerpt) {
            toggleBlock(els.excerptBox, true, "block");
            els.excerpt.textContent = payload.excerpt;
        } else {
            toggleBlock(els.excerptBox, false, "block");
            els.excerpt.textContent = "";
        }

        els.bodyHeading.textContent =
            payload.bodyHeading || "Pengertian & Penjelasan";
        els.body.textContent = payload.body || "";

        const ticketOrPrice = payload.ticketInfo || payload.priceInfo;
        const hasExtra = Boolean(
            payload.openingHours ||
            ticketOrPrice ||
            payload.address ||
            payload.mapsUrl,
        );
        toggleBlock(els.extraBox, hasExtra, "block");
        toggleBlock(els.extraHoursWrap, Boolean(payload.openingHours), "block");
        if (els.extraHours)
            els.extraHours.textContent = payload.openingHours || "";
        toggleBlock(els.extraTicketWrap, Boolean(ticketOrPrice), "block");
        if (els.extraTicketLabel) {
            els.extraTicketLabel.textContent = payload.priceInfo
                ? "Estimasi Harga"
                : "Informasi Tiket";
        }
        if (els.extraTicket) els.extraTicket.textContent = ticketOrPrice || "";
        toggleBlock(els.extraAddressWrap, Boolean(payload.address), "block");
        if (els.extraAddress)
            els.extraAddress.textContent = payload.address || "";
        if (els.mapsNotice) {
            els.mapsNotice.textContent = "";
            els.mapsNotice.classList.add("hidden");
        }
        if (els.mapsLink) {
            if (payload.mapsUrl) {
                els.mapsLink.href = payload.mapsUrl;
                els.mapsLink.dataset.mapsDestination = payload.mapsTarget || "";
                toggleBlock(els.mapsLink, true, "inline-flex");
            } else {
                els.mapsLink.dataset.mapsDestination = "";
                toggleBlock(els.mapsLink, false, "inline-flex");
            }
        }

        toggleBlock(els.facilitiesBox, Boolean(payload.facilities), "block");
        if (els.facilities)
            els.facilities.textContent = payload.facilities || "";

        if (payload.url) {
            els.link.href = payload.url;
            els.linkLabel.textContent =
                payload.urlLabel || "Lihat selengkapnya";
            toggleBlock(els.link, true, "inline-flex");
        } else {
            toggleBlock(els.link, false, "inline-flex");
        }

        detailModal.classList.remove("hidden");
        detailModal.classList.add("flex");
        document.body.classList.add("overflow-hidden");

        requestAnimationFrame(() => {
            detailModalBackdrop?.classList.remove("opacity-0");
            detailModalBackdrop?.classList.add("opacity-100");
            detailModalPanel.classList.remove("scale-95", "opacity-0");
            detailModalPanel.classList.add("scale-100", "opacity-100");
        });
    };

    const closeDetailModal = () => {
        detailModalBackdrop?.classList.add("opacity-0");
        detailModalBackdrop?.classList.remove("opacity-100");
        detailModalPanel.classList.add("scale-95", "opacity-0");
        detailModalPanel.classList.remove("scale-100", "opacity-100");

        window.setTimeout(() => {
            detailModal.classList.add("hidden");
            detailModal.classList.remove("flex");
            document.body.classList.remove("overflow-hidden");
            if (
                lastFocusedElement &&
                typeof lastFocusedElement.focus === "function"
            ) {
                lastFocusedElement.focus();
            }
        }, 180);
    };

    document.addEventListener("click", (event) => {
        const trigger = event.target.closest("[data-detail-trigger]");
        if (trigger) {
            event.preventDefault();
            try {
                const payload = JSON.parse(trigger.dataset.detail || "{}");
                openDetailModal(payload);
            } catch (error) {
                console.error("Gagal membuka detail popup:", error);
            }
            return;
        }

        if (event.target.closest("[data-modal-close]")) {
            closeDetailModal();
        }
    });

    els.mapsLink?.addEventListener("click", (event) => {
        const url = els.mapsLink.getAttribute("href");
        if (!url || url === "#") {
            event.preventDefault();
            return;
        }
        event.preventDefault();
        window.open(url, "_blank", "noopener,noreferrer");
    });

    document.addEventListener("keydown", (event) => {
        if (
            event.key === "Escape" &&
            !detailModal.classList.contains("hidden")
        ) {
            closeDetailModal();
            return;
        }

        if (
            (event.key === "Enter" || event.key === " ") &&
            document.activeElement?.matches("[data-detail-trigger]")
        ) {
            event.preventDefault();
            document.activeElement.click();
        }
    });
}

// Tab Filter pada halaman Agenda & Berita (tanpa pindah halaman)
const agendaTabs = document.querySelectorAll("[data-tab-target]");
const agendaSection = document.getElementById("section-agenda");
const newsSection = document.getElementById("section-berita");

if (agendaTabs.length > 0 && agendaSection && newsSection) {
    agendaTabs.forEach((tab) => {
        tab.addEventListener("click", () => {
            const target = tab.dataset.tabTarget;

            agendaTabs.forEach((btn) => {
                btn.classList.remove("bg-[#173d36]", "text-[#fffaf2]");
                btn.classList.add(
                    "border",
                    "border-[#173d36]/15",
                    "bg-[#f5efe5]",
                    "text-[#173d36]",
                );
            });
            tab.classList.add("bg-[#173d36]", "text-[#fffaf2]");
            tab.classList.remove(
                "border",
                "border-[#173d36]/15",
                "bg-[#f5efe5]",
                "text-[#173d36]",
            );

            if (target === "all") {
                agendaSection.classList.remove("hidden");
                newsSection.classList.remove("hidden");
            } else if (target === "agenda") {
                agendaSection.classList.remove("hidden");
                newsSection.classList.add("hidden");
            } else if (target === "berita") {
                agendaSection.classList.add("hidden");
                newsSection.classList.remove("hidden");
            }
        });
    });
}

// Navigasi Google Maps otomatis dengan lokasi pengguna (Geolocation API)
const mapsPermissionModal = document.getElementById("maps-permission-modal");
const mapsPermissionTitle = document.getElementById("maps-permission-title");
const mapsPermissionMessage = document.getElementById(
    "maps-permission-message",
);
const mapsPermissionRetry = document.getElementById("maps-permission-retry");
const mapsPermissionContinue = document.getElementById(
    "maps-permission-continue",
);
const mapsPermissionHint = document.getElementById("maps-permission-hint");

let activeMapsTrigger = null;

const closeMapsPermissionModal = () => {
    if (!mapsPermissionModal) {
        return;
    }
    mapsPermissionModal.classList.add("hidden");
    mapsPermissionModal.classList.remove("flex");
    document.body.classList.remove("overflow-hidden");
};

const openMapsPermissionModal = (
    trigger,
    targetUrl,
    { isDenied = false, isRetry = false, isPopupBlocked = false } = {},
) => {
    if (!mapsPermissionModal) {
        return;
    }

    activeMapsTrigger = trigger;
    if (mapsPermissionContinue) {
        mapsPermissionContinue.href = targetUrl;
    }
    if (mapsPermissionTitle) {
        if (isPopupBlocked) {
            mapsPermissionTitle.textContent = "Rute Google Maps Siap Dibuka";
        } else {
            mapsPermissionTitle.textContent = isDenied
                ? "Izin Lokasi Tidak Diaktifkan"
                : "Lokasi Tidak Dapat Dideteksi";
        }
    }
    if (mapsPermissionMessage) {
        if (isPopupBlocked) {
            mapsPermissionMessage.textContent =
                'Browser menahan pembukaan tab baru otomatis. Klik "Lanjutkan ke Maps" di bawah untuk membuka rute Google Maps di tab baru.';
        } else if (isDenied) {
            mapsPermissionMessage.textContent =
                "Kami tidak dapat mengarahkan rute otomatis dari lokasi Anda karena izin lokasi ditolak. Jika Anda melanjutkan, Google Maps hanya akan menampilkan titik lokasi tujuan.";
        } else {
            mapsPermissionMessage.textContent =
                "Izin lokasi sudah aktif, namun perangkat/browser belum berhasil mendapatkan koordinat Anda saat ini. Klik lanjutkan untuk melihat lokasi tujuan di Google Maps.";
        }
    }
    if (mapsPermissionRetry) {
        mapsPermissionRetry.classList.toggle("hidden", isPopupBlocked);
    }
    if (mapsPermissionHint) {
        mapsPermissionHint.classList.toggle(
            "hidden",
            !(isRetry && isDenied && !isPopupBlocked),
        );
    }

    mapsPermissionModal.classList.remove("hidden");
    mapsPermissionModal.classList.add("flex");
    document.body.classList.add("overflow-hidden");
};

const requestLocationAndOpenMaps = (mapsTrigger, isRetry = false) => {
    const destination = mapsTrigger?.dataset.mapsDestination?.trim();
    if (!destination) {
        return;
    }

    const searchOnlyUrl = `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(destination)}`;

    if (!navigator.geolocation) {
        openMapsPermissionModal(mapsTrigger, searchOnlyUrl, {
            isDenied: false,
            isRetry,
        });
        return;
    }

    if (mapsTrigger.dataset.mapsLoading === "1") {
        return;
    }

    mapsTrigger.dataset.mapsLoading = "1";

    const labelEl =
        mapsTrigger.querySelector("[data-maps-label]") || mapsTrigger;
    const originalLabel = labelEl.textContent;
    labelEl.textContent = "Mencari lokasi...";

    const openInNewTab = (targetUrl) => {
        const opened = window.open(targetUrl, "_blank");
        if (opened) {
            opened.opener = null;
        } else {
            openMapsPermissionModal(mapsTrigger, targetUrl, {
                isPopupBlocked: true,
            });
        }
    };

    const directionsFallbackUrl = `https://www.google.com/maps/dir/?api=1&destination=${encodeURIComponent(destination)}&travelmode=driving`;

    navigator.geolocation.getCurrentPosition(
        (position) => {
            delete mapsTrigger.dataset.mapsLoading;
            labelEl.textContent = originalLabel;

            const origin = `${position.coords.latitude},${position.coords.longitude}`;
            const dirUrl = `https://www.google.com/maps/dir/?api=1&origin=${encodeURIComponent(origin)}&destination=${encodeURIComponent(destination)}&travelmode=driving`;
            openInNewTab(dirUrl);
        },
        (error) => {
            delete mapsTrigger.dataset.mapsLoading;
            labelEl.textContent = originalLabel;

            const isDenied = Boolean(
                error && error.code === error.PERMISSION_DENIED,
            );
            if (isDenied) {
                openMapsPermissionModal(mapsTrigger, searchOnlyUrl, {
                    isDenied: true,
                    isRetry,
                });
                return;
            }

            // Jika izin sudah diberikan tetapi perangkat timeout / gagal mengambil koordinat,
            // langsung arahkan ke rute Google Maps agar Google Maps yang mendeteksi lokasi pengguna.
            openInNewTab(directionsFallbackUrl);
        },
        {
            enableHighAccuracy: false,
            timeout: 4000,
            maximumAge: 300000,
        },
    );
};

document.addEventListener("click", (event) => {
    const mapsTrigger = event.target.closest("[data-maps-navigate]");
    if (mapsTrigger) {
        event.preventDefault();
        requestLocationAndOpenMaps(mapsTrigger, false);
        return;
    }

    if (event.target.closest("[data-maps-modal-close]")) {
        closeMapsPermissionModal();
    }
});

mapsPermissionRetry?.addEventListener("click", () => {
    const trigger = activeMapsTrigger;
    closeMapsPermissionModal();
    if (trigger) {
        requestLocationAndOpenMaps(trigger, true);
    }
});

mapsPermissionContinue?.addEventListener("click", () => {
    closeMapsPermissionModal();
});

document.addEventListener("keydown", (event) => {
    if (
        event.key === "Escape" &&
        mapsPermissionModal &&
        !mapsPermissionModal.classList.contains("hidden")
    ) {
        closeMapsPermissionModal();
    }
});

// Hero Slider
const heroSlider = document.getElementById("hero-slider");
const heroTrack = heroSlider?.querySelector("[data-hero-track]");

if (heroSlider && heroTrack) {
    const heroSlides = [
        {
            badge: "Wisata Sejarah",
            title: "Keraton Kasepuhan",
            desc: "Saksi bisu peradaban keraton & toleransi budaya Nusantara.",
        },
        {
            badge: "Ikon Kota",
            title: "Kantor Walikota Cirebon",
            desc: "Bangunan bersejarah bergaya kolonial yang menjadi pusat pemerintahan kota.",
        },
        {
            badge: "Gerbang Kota",
            title: "Selamat Datang di Cirebon",
            desc: "Pintu gerbang menuju pesona budaya, sejarah, dan kuliner pesisir.",
        },
    ];

    const heroCaption = document.getElementById("hero-caption");
    const heroBadge = document.getElementById("hero-badge");
    const heroTitle = document.getElementById("hero-title");
    const heroDesc = document.getElementById("hero-desc");
    const slideCount = heroTrack.children.length;
    let currentIndex = 0;
    let autoplayTimer = null;

    const goToSlide = (index) => {
        if (slideCount === 0) return;
        currentIndex = (index + slideCount) % slideCount;
        heroTrack.style.transform = `translateX(-${currentIndex * 100}%)`;

        const slideData = heroSlides[currentIndex];
        if (slideData && heroCaption) {
            heroCaption.classList.remove("opacity-100");
            heroCaption.classList.add("opacity-0");
            setTimeout(() => {
                if (heroBadge) heroBadge.textContent = slideData.badge;
                if (heroTitle) heroTitle.textContent = slideData.title;
                if (heroDesc) heroDesc.textContent = slideData.desc;
                heroCaption.classList.remove("opacity-0");
                heroCaption.classList.add("opacity-100");
            }, 200);
        }
    };

    const startAutoplay = () => {
        if (slideCount <= 1 || autoplayTimer) return;
        autoplayTimer = setInterval(() => {
            goToSlide(currentIndex + 1);
        }, 4500);
    };

    const stopAutoplay = () => {
        if (autoplayTimer) {
            clearInterval(autoplayTimer);
            autoplayTimer = null;
        }
    };

    heroSlider.addEventListener("mouseenter", stopAutoplay);
    heroSlider.addEventListener("mouseleave", startAutoplay);
    heroSlider.addEventListener("focusin", stopAutoplay);
    heroSlider.addEventListener("focusout", startAutoplay);

    startAutoplay();
}
