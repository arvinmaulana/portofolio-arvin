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

            // Hero (Home): muncul berurutan
            if (document.querySelector('.hero-full')) {
                var nama = SplitText.create('.hero-full h1', { type: 'chars', mask: 'chars' });
                var slogan = SplitText.create('.hero-full .tagline', { type: 'words', mask: 'words' });

                gsap.timeline({ defaults: { ease: 'power3.out', duration: 0.8 } })
                    .from(nama.chars, { yPercent: 110, stagger: 0.06 })
                    .from(slogan.words, { yPercent: 110, stagger: 0.04 }, '-=0.5')
                    .from('.hero-full .bio, .hero-full .actions', { y: 20, autoAlpha: 0, stagger: 0.12 }, '-=0.5')
                    .from('.hero-full .foto', { x: 60, autoAlpha: 0, duration: 1 }, 0.2);

                if (document.querySelector('.hero-full .foto')) {
                    gsap.to('.hero-full .foto', {
                        yPercent: 10,
                        ease: 'none',
                        scrollTrigger: { trigger: '.hero-full', start: 'top top', end: 'bottom top', scrub: true }
                    });
                }
            }

            // Judul di SEMUA halaman: muncul per kata
            document.querySelectorAll('main h1, main h2').forEach(function (judul) {
                if (judul.closest('.hero-full')) return;
                var kata = SplitText.create(judul, { type: 'words', mask: 'words' });
                gsap.from(kata.words, {
                    yPercent: 110,
                    stagger: 0.05,
                    ease: 'power3.out',
                    scrollTrigger: { trigger: judul, start: 'top 90%' }
                });
            });

            // Isi halaman: naik sambil muncul saat terlihat di layar
            var isi = document.querySelectorAll([
                '.home-bawah .blok > p', '.baris', '.stk', '.hl-stats', '.hl-musik',  // Home
                '.ab p:not(.ab-row p, .tl-item p)', '.ab-row', '.tl-item',            // About                                               // About
                '.pf-card',                                                           // Portofolio
                '.dt-kiri', '.dt section',                                            // Detail project
                '.ct form', '.ct-kotak .ct-item',                                     // Contact
                '.kaki-isi'                                                           // Footer
            ].join(', '));

            gsap.set(isi, { autoAlpha: 0, y: 30 });

            var pengamat = new IntersectionObserver(function (daftar) {
                var tampil = daftar.filter(function (d) { return d.isIntersecting; })
                                   .map(function (d) { pengamat.unobserve(d.target); return d.target; });
                if (!tampil.length) return;
                gsap.to(tampil, {
                    autoAlpha: 1,
                    y: 0,
                    duration: 0.7,
                    stagger: 0.1,
                    ease: 'power3.out',
                    clearProps: 'transform,opacity,visibility'
                });
            });
            isi.forEach(function (el) { pengamat.observe(el); });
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

// Click ripple
if (!matchMedia('(prefers-reduced-motion: reduce)').matches) {
    document.addEventListener('click', function (e) {
        if (e.detail === 0) return; // abaikan klik dari keyboard

        var riak = document.createElement('span');
        riak.className = 'riak';
        riak.style.left = e.clientX + 'px';
        riak.style.top = e.clientY + 'px';
        riak.addEventListener('animationend', function () { riak.remove(); });
        document.body.appendChild(riak);
    });
}