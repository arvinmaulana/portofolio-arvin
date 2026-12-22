// Tombol ganti tema: simpan pilihan di browser
document.querySelectorAll('[data-theme-toggle]').forEach(function (btn) {
    btn.addEventListener('click', function () {
        var root = document.documentElement;
        var next = root.dataset.theme === 'dark' ? 'light' : 'dark';
        root.dataset.theme = next;
        try { localStorage.setItem('tema', next); } catch (e) {}
    });
});
// Animasi GSAP
if (window.gsap && window.ScrollTrigger && window.SplitText) {
    gsap.registerPlugin(ScrollTrigger, SplitText);

    // Hanya jalan kalau pengguna tidak mematikan animasi
    gsap.matchMedia().add('(prefers-reduced-motion: no-preference)', function () {
        document.fonts.ready.then(function () {

            // Hero: muncul berurutan saat halaman dibuka
            if (document.querySelector('.hero-full')) {
                var nama = SplitText.create('.hero-full h1', { type: 'chars', mask: 'chars' });
                var slogan = SplitText.create('.hero-full .tagline', { type: 'words', mask: 'words' });

                gsap.timeline({ defaults: { ease: 'power3.out', duration: 0.8 } })
                    .from(nama.chars, { yPercent: 110, stagger: 0.06 })
                    .from(slogan.words, { yPercent: 110, stagger: 0.04 }, '-=0.5')
                    .from('.hero-full .bio, .hero-full .actions', { y: 20, autoAlpha: 0, stagger: 0.12 }, '-=0.5')
                    .from('.hero-full .foto', { x: 60, autoAlpha: 0, duration: 1 }, 0.2);

                // Foto bergerak pelan mengikuti scroll
                if (document.querySelector('.hero-full .foto')) {
                    gsap.to('.hero-full .foto', {
                        yPercent: 10,
                        ease: 'none',
                        scrollTrigger: { trigger: '.hero-full', start: 'top top', end: 'bottom top', scrub: true }
                    });
                }
            }

            // Judul bagian lain: muncul per kata saat discroll
            document.querySelectorAll('main h2').forEach(function (judul) {
                var kata = SplitText.create(judul, { type: 'words', mask: 'words' });
                gsap.from(kata.words, {
                    yPercent: 110,
                    stagger: 0.05,
                    ease: 'power3.out',
                    scrollTrigger: { trigger: judul, start: 'top 85%' }
                });
            });
        });
    });
}

// Tombol Organisasi / Pendidikan
document.querySelectorAll('[data-tab]').forEach(function (btn) {
    btn.addEventListener('click', function () {
        document.querySelectorAll('[data-tab]').forEach(function (b) {
            b.classList.toggle('active', b === btn);
        });
        document.querySelectorAll('[data-panel]').forEach(function (p) {
            p.hidden = p.dataset.panel !== btn.dataset.tab;
        });
    });
});