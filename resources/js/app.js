import 'bootstrap';

/**
 * Helper interaksi global Portal Web Terpadu Desa Sukomulyo.
 * Kompatibel dengan Bootstrap 5 & Vite.
 */
const DesaApp = {
    init() {
        this.initNavbarScroll();
        this.initBackToTop();
        this.initTooltips();
        this.initMobileNavAutoClose();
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
