@extends('layouts.app')

@section('content')
@php
    $data       = require resource_path('menu/portofolio.php');
    $proyek     = $data['proyek'] ?? [];
    $sertifikat = $data['sertifikat'] ?? [];
@endphp

<div class="pf">

    {{-- ===== JUDUL + TOMBOL TAB ===== --}}
    <div class="pf-head">
        <h1>Portofolio</h1>
        <div class="pf-tabs">
            <button type="button" data-pf="Projects" aria-pressed="true">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m8 7-5 5 5 5M16 7l5 5-5 5"/></svg>
                Projects
            </button>
            <button type="button" data-pf="Certificates" aria-pressed="false">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="9" r="6"/><path d="m8.5 14-1.5 8 5-3 5 3-1.5-8"/></svg>
                Certificates
            </button>
        </div>
    </div>

    {{-- ===== INFO JUMLAH + PANAH GESER ===== --}}
    <div class="pf-bar">
        <span class="pf-info" aria-live="polite"></span>
        <div class="pf-panah">
            <button type="button" data-geser="-1" aria-label="Sebelumnya">‹</button>
            <button type="button" data-geser="1" aria-label="Berikutnya">›</button>
        </div>
    </div>

    {{-- ===== PROJECTS ===== --}}
    <div class="pf-geser" data-isi="Projects">
        @foreach ($proyek as $p)
            <article class="pf-card">
                <div class="pf-foto">
                    @if (!empty($p['foto']) && file_exists(public_path('images/'.$p['foto'])))
                        <img src="{{ asset('images/'.$p['foto']) }}" alt="Tampilan {{ $p['judul'] }}">
                    @endif
                </div>
                <div class="pf-isi">
                    <h3>{{ $p['judul'] }}</h3>
                    <p>{{ $p['detail'] }}</p>
                    <a class="pf-btn" href="{{ route('portofolio.show', \Illuminate\Support\Str::slug($p['judul'])) }}">Details →</a>
                </div>
            </article>
        @endforeach
    </div>

    {{-- ===== CERTIFICATES ===== --}}
    <div class="pf-geser" data-isi="Certificates" hidden>
        @foreach ($sertifikat as $s)
            @php
                $adaFoto = !empty($s['foto']) && file_exists(public_path('images/'.$s['foto']));
                // Pakai link kredensial; kalau kosong, buka fotonya
                $url = !empty($s['link']) ? $s['link'] : ($adaFoto ? asset('images/'.$s['foto']) : null);
            @endphp
            <article class="pf-card pf-sertif">
                <div class="pf-foto">
                    @if ($adaFoto)
                        <img src="{{ asset('images/'.$s['foto']) }}" alt="Sertifikat {{ $s['judul'] }}">
                    @else
                        <span>{{ $s['judul'] }}</span>
                    @endif
                </div>
                @if ($url)
                    <a class="pf-btn" href="{{ $url }}" target="_blank" rel="noopener">View Credentials ↗</a>
                @else
                    <span class="pf-btn pf-mati">View Credentials ↗</span>
                @endif
            </article>
        @endforeach
    </div>

</div>

<script>
(function () {
    const tombol = document.querySelectorAll('[data-pf]');
    const panah  = document.querySelectorAll('[data-geser]');
    const info   = document.querySelector('.pf-info');

    // Ambil daftar kartu yang sedang tampil
    const aktif = () => document.querySelector('.pf-geser:not([hidden])');

    // Matikan panah kalau sudah mentok kiri/kanan
    function cekPanah() {
        const el = aktif();
        panah[0].disabled = el.scrollLeft <= 1;
        panah[1].disabled = el.scrollLeft + el.clientWidth >= el.scrollWidth - 1;
    }

    // Ganti tab: tandai tombol, tampilkan isinya, perbarui jumlah
    function pilih(nama) {
        tombol.forEach(b => b.setAttribute('aria-pressed', b.dataset.pf === nama));
        document.querySelectorAll('[data-isi]').forEach(el => el.hidden = el.dataset.isi !== nama);
        info.textContent = `Showing ${aktif().children.length} ${nama}`;
        cekPanah();
    }

    tombol.forEach(b => b.addEventListener('click', () => pilih(b.dataset.pf)));

    // Klik panah: geser selebar area yang terlihat
    panah.forEach(b => b.addEventListener('click', () => {
        const el = aktif();
        el.scrollBy({ left: Number(b.dataset.geser) * el.clientWidth, behavior: 'smooth' });
    }));

    document.querySelectorAll('.pf-geser').forEach(el => el.addEventListener('scroll', cekPanah));
    window.addEventListener('resize', cekPanah);

    // Buka tab sesuai tanda di URL
    function bukaDariUrl() {
        pilih(location.hash === '#certificates' ? 'Certificates' : 'Projects');
    }
    window.addEventListener('hashchange', bukaDariUrl);
    bukaDariUrl();
})();
</script>
@endsection