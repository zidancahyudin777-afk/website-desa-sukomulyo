import * as bootstrap from 'bootstrap';

/**
 * Helper interaksi global Portal Web Terpadu Desa Sukomulyo.
 * Menggabungkan helper Bootstrap 5 & fitur interaktif adaptasi Bistro Elegance.
 */
document.documentElement.classList.add('js');

const DesaApp = {
    init() {
        this.initNavbarScroll();
        this.initHeroSlider();
        this.initBackToTop();
        this.initTooltips();
        this.initMobileNavAutoClose();
        this.initSubnavTabs();
        this.initFilterGroups();
        this.initLightbox();
        this.initDetailModal();
        this.initReveal();
        this.initScrollReveal();
        this.initCounters();
        this.initCopyButtons();
    },

    /**
     * Menambahkan class elevasi saat halaman digulir.
     */
    initNavbarScroll() {
        const navbar = document.querySelector('.js-site-navbar');
        const heroHeader = document.querySelector('.js-hero-header');
        const heroSection = document.querySelector('.home-hero-portal');
        if (!navbar && !heroHeader) return;

        const toggleScrolled = () => {
            if (navbar) {
                navbar.classList.toggle('is-scrolled', window.scrollY > 24);
            }

            if (heroHeader) {
                const threshold = heroSection
                    ? Math.max(120, heroSection.offsetHeight - heroHeader.offsetHeight)
                    : 120;
                heroHeader.classList.toggle('is-scrolled', window.scrollY > threshold);
            }
        };

        toggleScrolled();
        window.addEventListener('scroll', toggleScrolled, { passive: true });
    },

    /**
     * Tombol salin kode referensi / nomor tiket dengan fallback execCommand & prompt manual.
     */
    initCopyButtons() {
        const buttons = document.querySelectorAll('.js-copy-code');
        if (!buttons.length) return;

        const copyFallback = (text) => {
            const textarea = document.createElement('textarea');
            textarea.value = text;
            textarea.setAttribute('readonly', '');
            textarea.style.position = 'fixed';
            textarea.style.opacity = '0';
            document.body.appendChild(textarea);
            textarea.select();
            let ok = false;
            try {
                ok = document.execCommand('copy');
            } catch {
                ok = false;
            } finally {
                document.body.removeChild(textarea);
            }
            return ok;
        };

        buttons.forEach((btn) => {
            btn.addEventListener('click', async () => {
                const text = btn.getAttribute('data-copy-text') || '';
                const defaultLabel = btn.getAttribute('data-copy-default') || 'Salin';
                if (!text) return;

                let copied = false;
                try {
                    if (navigator.clipboard && navigator.clipboard.writeText) {
                        await navigator.clipboard.writeText(text);
                        copied = true;
                    } else {
                        copied = copyFallback(text);
                    }
                } catch {
                    copied = copyFallback(text);
                }

                if (!copied && typeof window.prompt === 'function') {
                    window.prompt('Salin kode secara manual (Ctrl+C / tahan teks):', text);
                }

                btn.textContent = copied ? 'Tersalin' : 'Salin Manual';
                window.setTimeout(() => {
                    btn.textContent = defaultLabel;
                }, 2000);
            });
        });
    },

    /**
     * Slider latar hero beranda dengan crossfade halus, pause on hover/focus, dan dot indicator.
     */
    initHeroSlider() {
        const container = document.querySelector('.js-hero-slider');
        if (!container) return;

        const slides = Array.from(container.querySelectorAll('.home-hero-slide'));
        if (slides.length <= 1) return;

        const dots = Array.from(container.querySelectorAll('.home-hero-dot'));
        const titleEl = container.querySelector('.js-hero-title');
        const subtitleEl = container.querySelector('.js-hero-subtitle');
        const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        let activeIndex = Math.max(0, slides.findIndex((slide) => slide.classList.contains('is-active')));
        let timer = null;

        const showSlide = (nextIndex) => {
            const index = (nextIndex + slides.length) % slides.length;
            slides.forEach((slide, idx) => {
                slide.classList.toggle('is-active', idx === index);
            });
            dots.forEach((dot, idx) => {
                const isActive = idx === index;
                dot.classList.toggle('is-active', isActive);
                dot.setAttribute('aria-current', isActive ? 'true' : 'false');
            });

            const current = slides[index];
            if (titleEl && current.dataset.judul) {
                titleEl.textContent = current.dataset.judul;
            }
            if (subtitleEl && current.dataset.subjudul) {
                subtitleEl.textContent = current.dataset.subjudul;
            }

            activeIndex = index;
        };

        const startAutoRotate = () => {
            if (reducedMotion || timer) return;
            timer = window.setInterval(() => {
                showSlide(activeIndex + 1);
            }, 6500);
        };

        const stopAutoRotate = () => {
            if (!timer) return;
            window.clearInterval(timer);
            timer = null;
        };

        dots.forEach((dot) => {
            dot.addEventListener('click', () => {
                const targetIndex = Number.parseInt(dot.getAttribute('data-slide-to') || '0', 10);
                showSlide(targetIndex);
                stopAutoRotate();
                startAutoRotate();
            });
        });

        container.addEventListener('mouseenter', stopAutoRotate);
        container.addEventListener('mouseleave', startAutoRotate);
        container.addEventListener('focusin', stopAutoRotate);
        container.addEventListener('focusout', startAutoRotate);

        startAutoRotate();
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
        if (!bootstrap || !bootstrap.Tooltip) return;

        document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach((el) => {
            new bootstrap.Tooltip(el);
        });
    },

    /**
     * Menutup menu collapse navbar di mobile setelah tautan diklik,
     * menambahkan scroll lock saat menu terbuka, serta dukungan tombol Escape.
     */
    initMobileNavAutoClose() {
        const navCollapse = document.querySelector('.js-navbar-collapse');
        const toggler = document.querySelector('.js-nav-toggler');
        if (!navCollapse || !bootstrap || !bootstrap.Collapse) return;

        const closeNav = (returnFocus = false) => {
            if (navCollapse.classList.contains('show')) {
                bootstrap.Collapse.getOrCreateInstance(navCollapse).hide();
                if (returnFocus && toggler) {
                    toggler.focus();
                }
            }
        };

        navCollapse.addEventListener('show.bs.collapse', () => {
            if (window.innerWidth < 1024) {
                document.body.classList.add('nav-drawer-open');
            }
            if (toggler) {
                toggler.setAttribute('aria-label', 'Tutup menu navigasi');
            }
        });

        navCollapse.addEventListener('hidden.bs.collapse', () => {
            document.body.classList.remove('nav-drawer-open');
            if (toggler) {
                toggler.setAttribute('aria-label', 'Buka menu navigasi');
            }
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth >= 1024) {
                document.body.classList.remove('nav-drawer-open');
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && navCollapse.classList.contains('show')) {
                e.preventDefault();
                closeNav(true);
            }
        });

        navCollapse.querySelectorAll('a.nav-link:not(.dropdown-toggle), .gov-mobile-service-actions a, .dropdown-item').forEach((link) => {
            link.addEventListener('click', () => closeNav(false));
        });
    },

    /**
     * Sub-navigasi tab (Profil, E-Surat, Berita): memastikan tab aktif terlihat saat load
     * dan menandai indikator fade tepi saat dapat digulir horizontal.
     */
    initSubnavTabs() {
        const subnavs = document.querySelectorAll('.desa-subnav');
        if (!subnavs.length) return;

        subnavs.forEach((nav) => {
            const scroller = nav.querySelector('.desa-subnav-list, .konten-filter-bar');
            if (!scroller) return;

            const updateFade = () => {
                const maxScroll = scroller.scrollWidth - scroller.clientWidth;
                if (maxScroll <= 4) {
                    nav.classList.remove('can-scroll-left', 'can-scroll-right');
                    return;
                }
                nav.classList.toggle('can-scroll-left', scroller.scrollLeft > 4);
                nav.classList.toggle('can-scroll-right', scroller.scrollLeft < maxScroll - 4);
            };

            const activeLink = scroller.querySelector('.is-active');
            if (activeLink && scroller.scrollWidth > scroller.clientWidth) {
                activeLink.scrollIntoView({ behavior: 'auto', block: 'nearest', inline: 'center' });
            }

            updateFade();
            scroller.addEventListener('scroll', updateFade, { passive: true });
            window.addEventListener('resize', updateFade, { passive: true });

            scroller.querySelectorAll('a[href^="#"]').forEach((anchor) => {
                anchor.addEventListener('click', () => {
                    scroller.querySelectorAll('.desa-subnav-link, .konten-filter-chip').forEach((el) => {
                        el.classList.remove('is-active');
                    });
                    anchor.classList.add('is-active');
                });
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
     * Fade-in on scroll untuk elemen .reveal (beranda).
     * Progressive enhancement: tanpa JS atau dengan reduced-motion elemen tetap terlihat.
     */
    initScrollReveal() {
        const els = document.querySelectorAll('.reveal');
        if (!els.length) return;

        const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (reduce || !('IntersectionObserver' in window)) return;

        const io = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        io.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.1, rootMargin: '0px 0px -50px 0px' }
        );

        els.forEach((el) => {
            el.classList.add('reveal-armed');
            io.observe(el);
        });
    },

    /**
     * Counter animasi angka statistik (0 -> target, 1200ms, ease-out cubic).
     * Fallback: angka final tetap tampil dari HTML bila JS/IO tidak tersedia atau reduced-motion.
     */
    initCounters() {
        const els = document.querySelectorAll('[data-counter]');
        if (!els.length) return;

        const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (reduce || !('IntersectionObserver' in window)) return;

        const format = (n) => n.toLocaleString('id-ID');
        const duration = 1200;
        const easeOutCubic = (t) => 1 - Math.pow(1 - t, 3);

        const run = (el) => {
            const target = parseInt(el.getAttribute('data-counter'), 10);
            if (Number.isNaN(target)) return;
            const start = performance.now();

            const tick = (now) => {
                const progress = Math.min((now - start) / duration, 1);
                el.textContent = format(Math.round(target * easeOutCubic(progress)));
                if (progress < 1) requestAnimationFrame(tick);
            };
            requestAnimationFrame(tick);
        };

        const io = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        run(entry.target);
                        io.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.4 }
        );

        els.forEach((el) => {
            el.textContent = format(0);
            io.observe(el);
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
