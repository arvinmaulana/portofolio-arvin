@extends('layouts.app')

@section('content')
@php use Illuminate\Support\Str; @endphp

{{-- TOMBOL KEMBALI + NOMOR PROJECT --}}
<div class="dt-head">
    <a class="dt-pil dt-kembali" href="{{ route('portofolio') }}">← Back to Portfolio</a>
    <span class="dt-nomor">{{ sprintf('%02d / %02d', $no, $total) }}</span>
</div>

<div class="dt">
    {{-- KOLOM KIRI: FOTO + LINKS --}}
    <div>
        <div class="dt-kiri">
            <div class="dt-foto">
                @if (!empty($p['foto']) && file_exists(public_path('images/'.$p['foto'])))
                    <img src="{{ asset('images/'.$p['foto']) }}" alt="Tampilan {{ $p['judul'] }}">
                @endif
            </div>
        </div>

        @if (!empty($p['kode']) || !empty($p['demo']))
            <div class="dt-links">
                <p class="dt-label">LINKS</p>

                @if (!empty($p['kode']))
                    <div class="dt-link">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.9a3.4 3.4 0 0 0-.9-2.6c3.1-.3 6.4-1.5 6.4-7A5.4 5.4 0 0 0 20 4.8 5 5 0 0 0 19.9 1S18.7.65 16 2.5a13.4 13.4 0 0 0-7 0C6.3.65 5.1 1 5.1 1A5 5 0 0 0 5 4.8a5.4 5.4 0 0 0-1.5 3.7c0 5.4 3.3 6.6 6.4 7A3.4 3.4 0 0 0 9 18.1V22"/></svg>
                        <a href="{{ $p['kode'] }}" target="_blank" rel="noopener">{{ trim(str_replace('https://github.com/', '', $p['kode']), '/') }}</a>
                    </div>
                @endif

                @if (!empty($p['demo']))
                    <div class="dt-link">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2c3 3 4 6.5 4 10s-1 7-4 10c-3-3-4-6.5-4-10s1-7 4-10z"/></svg>
                        <a href="{{ $p['demo'] }}" target="_blank" rel="noopener">{{ rtrim(preg_replace('#^https?://#', '', $p['demo']), '/') }}</a>
                    </div>
                @endif
            </div>
        @endif
    </div>

    {{-- KOLOM KANAN --}}
    <div>
        <p class="dt-label">{{ sprintf('%02d', $no) }} — PROJECT OVERVIEW</p>
        <h1>{{ $p['judul'] }}</h1>

        @if (!empty($p['role']))
            <section>
                <p class="dt-label">{{ __('MY ROLE') }}</p>
                <p class="dt-teks">{{ __($p['role']) }}</p>
            </section>
        @endif

        <section>
            <p class="dt-label">ABOUT PROJECT</p>
            <p class="dt-teks">{{ __($p['detail'] ?? '') }}</p>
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
                            : asset("images/tech/{$slug}/{$slug}-original.svg");
                    @endphp
                    <span>
                        <img src="{{ $logo }}" alt="" width="18" height="18" onerror="this.remove()">
                        {{ $tag }}
                    </span>
                @endforeach
            </div>
        </section>
    </div>

    {{-- PREVIOUS DAN NEXT --}}
    <section class="dt-nav">
        <a href="{{ route('portofolio.show', Str::slug($prev['judul'])) }}">← Previous</a>
        <a href="{{ route('portofolio.show', Str::slug($next['judul'])) }}">Next Project →</a>
    </section>
</div>
@endsection