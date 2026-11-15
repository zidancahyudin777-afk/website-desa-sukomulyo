import 'bootstrap';

/**
 * Helper interaksi global Portal Web Terpadu Desa Sukomulyo.
 * Menggabungkan helper Bootstrap 5 & fitur interaktif adaptasi Bistro Elegance.
 */
document.documentElement.classList.add('js');

const DesaApp = {
    init() {
        this.initNavbarScroll();
        this.initBackToTop();
        this.initTooltips();
        this.initMobileNavAutoClose();
        this.initFilterGroups();
        this.initLightbox();
        this.initDetailModal();
        this.initReveal();
    },

    /**
     * Menambahkan class elevasi saat halaman digulir.
     */
    initNavbarScroll() {
        const navbar = document.querySelector('.js-site-navbar');
        if (!navbar) return;

        const toggleScrolled = () => {
            navbar.classList.toggle('is-scrolled', window.scrollY > 24);
        };

        toggleScrolled();
        window.addEventListener('scroll', toggleScrolled, { passive: true });
    },

    /**
     * Mengatur visibilitas dan aksi tombol kembali ke atas.
     */
    initBackToTop() {
        const btn = document.querySelector('.js-back-to-top');
        if (!btn) return;

        const toggleVisibility = () => {
            btn.classList.toggle('is-visible', window.scrollY > 320);
        };

        toggleVisibility();
        window.addEventListener('scroll', toggleVisibility, { passive: true });

        btn.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    },

    /**
     * Menginisialisasi Bootstrap Tooltip jika terdapat elemen pemicu.
     */
    initTooltips() {
        const bootstrap = window.bootstrap;
        if (!bootstrap || !bootstrap.Tooltip) return;

        document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach((el) => {
            new bootstrap.Tooltip(el);
        });
    },

    /**
     * Menutup menu collapse navbar di mobile setelah tautan non-dropdown diklik.
     */
    initMobileNavAutoClose() {
        const navCollapse = document.querySelector('.js-navbar-collapse');
        const bootstrap = window.bootstrap;
        if (!navCollapse || !bootstrap || !bootstrap.Collapse) return;

        navCollapse.querySelectorAll('a.nav-link:not(.dropdown-toggle)').forEach((link) => {
            link.addEventListener('click', () => {
                if (navCollapse.classList.contains('show')) {
                    bootstrap.Collapse.getOrCreateInstance(navCollapse).hide();
                }
            });
        });
    },

    /**
     * Filter kategori (Berita, Galeri, Potensi Desa, Layanan).
     * Adaptasi dari Bistro Elegance [data-filter-group].
     */
    initFilterGroups() {
        document.querySelectorAll('[data-filter-group]').forEach((group) => {
            const targetSelector = group.getAttribute('data-filter-target');
            if (!targetSelector) return;

            const items = document.querySelectorAll(targetSelector);
            const countEl = group.parentElement?.querySelector('[data-filter-count]');
            const noun = group.getAttribute('data-filter-noun') || 'item';

            const apply = (value) => {
                let shown = 0;
                items.forEach((item) => {
                    const match = value === 'all' || item.getAttribute('data-category') === value;
                    item.hidden = !match;
                    if (match) shown += 1;
                });

                group.querySelectorAll('[data-filter]').forEach((btn) => {
                    btn.setAttribute('aria-pressed', String(btn.getAttribute('data-filter') === value));
                });

                if (countEl) {
                    countEl.textContent = `Menampilkan ${shown} ${noun}`;
                }
            };

            group.addEventListener('click', (e) => {
                const btn = e.target.closest('[data-filter]');
                if (btn) apply(btn.getAttribute('data-filter'));
            });

            const initialBtn = group.querySelector('[data-filter][aria-pressed="true"]');
            apply(initialBtn ? initialBtn.getAttribute('data-filter') : 'all');
        });
    },

    /**
     * Lightbox galeri menggunakan native <dialog>.
     * Adaptasi dari Bistro Elegance [data-lightbox-dialog].
     */
    initLightbox() {
        const lightbox = document.querySelector('[data-lightbox-dialog]');
        if (!lightbox || typeof lightbox.showModal !== 'function') return;

        const img = lightbox.querySelector('[data-lightbox-img]');
        const caption = lightbox.querySelector('[data-lightbox-caption]');
        let lastTrigger = null;

        document.addEventListener('click', (e) => {
            const trigger = e.target.closest('[data-lightbox]');
            if (!trigger || !img) return;

            const thumb = trigger.querySelector('img');
            img.src = trigger.getAttribute('data-lightbox') || '';
            img.alt = thumb ? thumb.alt : '';
            if (caption) caption.textContent = trigger.getAttribute('data-caption') || '';
            lastTrigger = trigger;
            lightbox.showModal();
        });

        lightbox.querySelector('[data-lightbox-close]')?.addEventListener('click', () => lightbox.close());
        lightbox.addEventListener('click', (e) => {
            if (e.target === lightbox) lightbox.close();
        });
        lightbox.addEventListener('close', () => lastTrigger?.focus());
    },

    /**
     * Modal detail persyaratan / informasi menggunakan native <dialog>.
     * Adaptasi dari Bistro Elegance [data-detail-dialog].
     */
    initDetailModal() {
        const modal = document.querySelector('[data-detail-dialog]');
        if (!modal || typeof modal.showModal !== 'function') return;

        const titleEl = modal.querySelector('[data-detail-title]');
        const listEl = modal.querySelector('[data-detail-list]');
        let lastTrigger = null;

        document.addEventListener('click', (e) => {
            const btn = e.target.closest('[data-detail-trigger]');
            if (!btn) return;

            const card = btn.closest('[data-detail-card]');
            if (!card) return;

            if (titleEl) {
                titleEl.textContent = card.querySelector('[data-detail-source-title]')?.textContent || '';
            }
            if (listEl) {
                const items = Array.from(card.querySelectorAll('[data-detail-source-list] li')).map((li) => {
                    const el = document.createElement('li');
                    el.textContent = li.textContent;
                    return el;
                });
                listEl.replaceChildren(...items);
            }

            lastTrigger = btn;
            modal.showModal();
        });

        modal.querySelector('[data-detail-close]')?.addEventListener('click', () => modal.close());
        modal.addEventListener('click', (e) => {
            if (e.target === modal) modal.close();
        });
        modal.addEventListener('close', () => lastTrigger?.focus());
    },

    /**
     * Animasi muncul halus saat elemen masuk viewport.
     */
    initReveal() {
        const els = document.querySelectorAll('.desa-reveal');
        if (!els.length) return;

        if ('IntersectionObserver' in window) {
            const io = new IntersectionObserver(
                (entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            io.unobserve(entry.target);
                        }
                    });
                },
                { rootMargin: '0px 0px -6% 0px', threshold: 0.08 }
            );

            els.forEach((el) => io.observe(el));
        } else {
            els.forEach((el) => el.classList.add('is-visible'));
        }
    },

    /**
     * Helper menyalin teks (misal nomor tiket E-Lapor / kode pengajuan E-Surat).
     */
    async copyText(text, feedbackEl = null) {
        if (!navigator.clipboard) return false;
        try {
            await navigator.clipboard.writeText(text);
            if (feedbackEl) {
                const original = feedbackEl.textContent;
                feedbackEl.textContent = 'Tersalin';
                setTimeout(() => {
                    feedbackEl.textContent = original;
                }, 1800);
            }
            return true;
        } catch {
            return false;
        }
    },
};

window.DesaApp = DesaApp;

document.addEventListener('DOMContentLoaded', () => {
    DesaApp.init();
});
