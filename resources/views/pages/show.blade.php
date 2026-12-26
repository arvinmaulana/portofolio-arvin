@extends('layouts.app')

@section('content')
@php use Illuminate\Support\Str; @endphp
<div class="dt">
    {{-- KOLOM KIRI --}}
    <div class="dt-kiri">
        <div class="dt-atas">
            <a class="dt-pil" href="{{ route('portofolio') }}">← Back to Portfolio</a>
            <span class="dt-pil">{{ sprintf('%02d / %02d', $no, $total) }}</span>
        </div>

        <div class="dt-foto">
            @if (!empty($p['foto']) && file_exists(public_path('images/'.$p['foto'])))
                <img src="{{ asset('images/'.$p['foto']) }}" alt="Tampilan {{ $p['judul'] }}">
            @endif
        </div>

        <div class="dt-bawah">
            @if (!empty($p['demo']))
                <a href="{{ $p['demo'] }}" target="_blank" rel="noopener">View Project ↗</a>
            @endif
            <span>{{ $p['judul'] }}</span>
        </div>
    </div>

    {{-- KOLOM KANAN --}}
    <div>
        <p class="dt-label">{{ sprintf('%02d', $no) }} — PROJECT OVERVIEW</p>
        <h1>{{ $p['judul'] }}</h1>
        <button type="button" class="dt-share">Share</button>

        <section>
            <p class="dt-label">ABOUT PROJECT</p>
            <p class="dt-teks">{{ $p['detail'] ?? $p['singkat'] }}</p>
        </section>

        <section>
            <p class="dt-label">TECHNOLOGIES USED</p>
            <div class="dt-tags">
                @foreach ($p['tags'] ?? [] as $tag)
                    @php
                        $slug = preg_replace('/[^a-z0-9]/', '', strtolower($tag));
                        $slug = ['html' => 'html5', 'css' => 'css3'][$slug] ?? $slug;
                        $logo = $slug === 'gsap'
                            ? asset('images/gsap.png')
                            : "https://cdn.jsdelivr.net/gh/devicons/devicon/icons/{$slug}/{$slug}-original.svg";
                    @endphp
                    <span>
                        <img src="{{ $logo }}" alt="" width="18" height="18" onerror="this.remove()">
                        {{ $tag }}
                    </span>
                @endforeach
            </div>
        </section>
    </div>

    {{-- PREVIOUS DAN NEXT: di luar kolom kanan --}}
    <section class="dt-nav">
        <a href="{{ route('portofolio.show', Str::slug($prev['judul'])) }}">← Previous</a>
        <a href="{{ route('portofolio.show', Str::slug($next['judul'])) }}">Next Project →</a>
    </section>
</div>

<script>
// Tombol Share: pakai menu bagikan bawaan, kalau tidak ada salin link
document.querySelector('.dt-share').addEventListener('click', async function () {
    try {
        if (navigator.share) {
            await navigator.share({ title: document.title, url: location.href });
        } else {
            await navigator.clipboard.writeText(location.href);
            this.textContent = 'Link disalin';
        }
    } catch (e) {}
});
</script>
@endsection