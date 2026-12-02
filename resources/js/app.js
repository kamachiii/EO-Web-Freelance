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
 * Reveal section sekali saat masuk viewport (docs/DESIGN.md bagian 8).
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
 * State scroll untuk header sticky dan tombol WhatsApp (docs/DESIGN.md bagian 8).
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
