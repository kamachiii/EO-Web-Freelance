/*
 * Menu mobile memakai <details> native. JavaScript hanya menambahkan
 * penutupan saat klik di luar atau Escape; tanpa JS menu tetap berfungsi.
 */
document.querySelectorAll('[data-mobile-menu]').forEach((menu) => {
    const summary = menu.querySelector('summary');

    document.addEventListener('click', (event) => {
        if (menu.open && !menu.contains(event.target)) {
            menu.open = false;
        }
    });

    menu.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && menu.open) {
            menu.open = false;
            summary?.focus();
        }
    });
});

/*
 * Reveal section sekali saat masuk viewport.
 * Tanpa IntersectionObserver, semua konten langsung terlihat.
 */
const revealItems = document.querySelectorAll('[data-reveal]');

if (revealItems.length > 0) {
    if (!('IntersectionObserver' in window)) {
        revealItems.forEach((item) => item.classList.add('is-visible'));
    } else {
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) {
                        return;
                    }

                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                });
            },
            {
                rootMargin: '0px 0px -8% 0px',
                threshold: 0.1,
            },
        );

        revealItems.forEach((item) => {
            // Kalau pengunjung sudah menggulir melewati bagian ini sebelum JS siap,
            // langsung tampilkan supaya konten tidak tertinggal tersembunyi.
            if (item.getBoundingClientRect().bottom < 0) {
                item.classList.add('is-visible');

                return;
            }

            observer.observe(item);
        });
    }
}

/*
 * State scroll untuk header sticky dan tombol WhatsApp.
 * Satu listener pasif + requestAnimationFrame, bukan listener Alpine per event.
 */
const root = document.documentElement;
let scrollFrame = null;

const syncScrollState = () => {
    scrollFrame = null;

    const offset = window.scrollY;
    root.dataset.scrolled = offset > 12 ? 'true' : 'false';
    root.dataset.scrolledPast = offset > 400 ? 'true' : 'false';
};

const requestScrollSync = () => {
    if (scrollFrame !== null) {
        return;
    }

    scrollFrame = window.requestAnimationFrame(syncScrollState);
};

syncScrollState();
window.addEventListener('scroll', requestScrollSync, { passive: true });

/*
 * Sembunyikan tombol WhatsApp mengambang saat CTA atau footer terlihat:
 * keduanya sudah punya tombol/kontak sendiri, jadi tombol tidak menutupi aksi.
 */
const waHideTargets = document.querySelectorAll('[data-wa-hide]');

if (waHideTargets.length > 0 && 'IntersectionObserver' in window) {
    const visibleTargets = new Set();

    const waObserver = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    visibleTargets.add(entry.target);
                } else {
                    visibleTargets.delete(entry.target);
                }
            });

            root.dataset.waHidden = visibleTargets.size > 0 ? 'true' : 'false';
        },
        {
            rootMargin: '0px 0px -12% 0px',
            threshold: 0,
        },
    );

    waHideTargets.forEach((target) => waObserver.observe(target));
}

/*
 * Cegah kirim ganda: tombol kirim pada form bertanda data-submit-once
 * dinonaktifkan setelah submit pertama. pageshow memulihkannya saat
 * pengunjung kembali lewat tombol back dan halaman diambil dari cache.
 */
document.querySelectorAll('form[data-submit-once]').forEach((form) => {
    const button = form.querySelector('button[type="submit"]');

    if (!button) {
        return;
    }

    const label = button.textContent;

    form.addEventListener('submit', () => {
        button.disabled = true;
        button.setAttribute('aria-busy', 'true');
        button.textContent = 'Mengirim...';
    });

    window.addEventListener('pageshow', (event) => {
        if (event.persisted) {
            button.disabled = false;
            button.removeAttribute('aria-busy');
            button.textContent = label;
        }
    });
});

/*
 * Lightbox foto memakai <dialog> native: Escape dan fokus ditangani peramban.
 * JavaScript hanya mengisi gambar dan memindahkan foto sebelum/berikutnya
 * di dalam kelompok yang sama.
 */
const lightbox = document.querySelector('[data-lightbox-dialog]');

if (lightbox && typeof lightbox.showModal === 'function') {
    const image = lightbox.querySelector('[data-lightbox-image]');
    const caption = lightbox.querySelector('[data-lightbox-caption]');
    const count = lightbox.querySelector('[data-lightbox-count]');
    const service = lightbox.querySelector('[data-lightbox-service]');
    const pad = (number) => String(number).padStart(2, '0');
    let items = [];
    let index = 0;
    let opener = null;

    const show = (next) => {
        index = (next + items.length) % items.length;
        const item = items[index];

        image.src = item.dataset.full;
        image.alt = item.dataset.alt || '';
        caption.textContent = item.dataset.caption || '';
        count.textContent = `${pad(index + 1)} / ${pad(items.length)}`;
        service.textContent = item.dataset.service ? ` · ${item.dataset.service}` : '';

        // Muat foto tetangga lebih dulu supaya pindah foto terasa instan.
        [index - 1, index + 1].forEach((neighbour) => {
            const preload = items[(neighbour + items.length) % items.length];
            if (preload && preload !== item) {
                new Image().src = preload.dataset.full;
            }
        });
    };

    // Geser jari ke kiri/kanan untuk pindah foto di layar sentuh.
    let swipeStart = null;
    lightbox.addEventListener('pointerdown', (event) => {
        swipeStart = event.pointerType === 'touch' ? event.clientX : null;
    });
    lightbox.addEventListener('pointerup', (event) => {
        if (swipeStart !== null && items.length > 1 && Math.abs(event.clientX - swipeStart) > 50) {
            show(index + (event.clientX < swipeStart ? 1 : -1));
        }
        swipeStart = null;
    });

    document.querySelectorAll('[data-lightbox]').forEach((button) => {
        button.addEventListener('click', () => {
            opener = button;
            items = [...document.querySelectorAll(`[data-lightbox="${button.dataset.lightbox}"]`)];
            show(items.indexOf(button));
            lightbox.querySelectorAll('[data-lightbox-prev], [data-lightbox-next]').forEach((control) => {
                control.style.display = items.length < 2 ? 'none' : '';
            });
            lightbox.showModal();
        });
    });

    lightbox.querySelector('[data-lightbox-prev]').addEventListener('click', () => show(index - 1));
    lightbox.querySelector('[data-lightbox-next]').addEventListener('click', () => show(index + 1));
    lightbox.querySelector('[data-lightbox-close]').addEventListener('click', () => lightbox.close());

    // Klik di area gelap menutup; klik pada foto atau tombol tidak.
    lightbox.addEventListener('click', (event) => {
        if (event.target === lightbox || event.target.hasAttribute('data-lightbox-stage')) {
            lightbox.close();
        }
    });

    lightbox.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowLeft') {
            show(index - 1);
        } else if (event.key === 'ArrowRight') {
            show(index + 1);
        }
    });

    lightbox.addEventListener('close', () => {
        image.src = '';
        opener?.focus();
    });
}

// Filter galeri di HP: pilih layanan langsung memuat halamannya.
document.querySelectorAll('[data-gallery-filter]').forEach((select) => {
    select.addEventListener('change', () => select.form.submit());
});

/*
 * Slide hero: ganti foto tiap 5 detik. Berhenti saat kursor atau fokus di atasnya,
 * saat tab tersembunyi, dan tidak jalan otomatis bila pengguna memilih gerak minimal.
 * Tanpa JavaScript, foto pertama tetap tampil.
 */
document.querySelectorAll('[data-hero-slider]').forEach((slider) => {
    const slides = [...slider.querySelectorAll('.hero-slide')];
    const dots = [...slider.querySelectorAll('[data-hero-dot]')];
    let current = 0;
    let paused = false;

    const go = (next) => {
        current = (next + slides.length) % slides.length;
        slides.forEach((slide, i) => {
            slide.classList.toggle('is-active', i === current);
            slide.toggleAttribute('aria-hidden', i !== current);
        });
        dots.forEach((dot, i) => (i === current ? dot.setAttribute('aria-current', 'true') : dot.removeAttribute('aria-current')));
    };

    dots.forEach((dot, i) => dot.addEventListener('click', () => go(i)));

    slider.addEventListener('mouseenter', () => (paused = true));
    slider.addEventListener('mouseleave', () => (paused = false));
    slider.addEventListener('focusin', () => (paused = true));
    slider.addEventListener('focusout', () => (paused = false));

    if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        setInterval(() => {
            if (!paused && !document.hidden) {
                go(current + 1);
            }
        }, 5000);
    }
});

/*
 * Carousel program musiman: scroll-snap native. JavaScript hanya menyalakan
 * tombol sebelumnya/berikutnya dan menyembunyikannya bila semua kartu sudah muat.
 */
document.querySelectorAll('[data-carousel]').forEach((carousel) => {
    const track = carousel.querySelector('[data-carousel-track]');
    const controls = carousel.querySelector('[data-carousel-controls]');
    const prev = carousel.querySelector('[data-carousel-prev]');
    const next = carousel.querySelector('[data-carousel-next]');

    if (!track || !controls || !prev || !next) {
        return;
    }

    const sync = () => {
        const overflow = track.scrollWidth - track.clientWidth > 4;

        controls.classList.toggle('hidden', !overflow);
        controls.classList.toggle('flex', overflow);
        prev.disabled = track.scrollLeft <= 4;
        next.disabled = track.scrollLeft + track.clientWidth >= track.scrollWidth - 4;
    };

    const step = (direction) => {
        track.scrollBy({ left: direction * track.clientWidth * 0.8, behavior: 'smooth' });
    };

    prev.addEventListener('click', () => step(-1));
    next.addEventListener('click', () => step(1));
    track.addEventListener('scroll', () => window.requestAnimationFrame(sync), { passive: true });
    window.addEventListener('resize', sync);

    track.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowLeft') {
            step(-1);
        } else if (event.key === 'ArrowRight') {
            step(1);
        }
    });

    sync();
});
