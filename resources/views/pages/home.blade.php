@extends('layouts.app')

@section('content')
    {{-- ===== HERO (teks diatur di config/home.php) ===== --}}
    <section class="hero-full">
        <div class="hero-wrap">
            <div>
                <h2>{{ __(config('home.salam')) }}</h2>
                <h1>{{ __(config('home.judul')) }}</h1>
                <p class="bio">{{ __(config('home.bio')) }}</p>

                <div class="actions">
                    @if (config('home.cv'))
                        <a class="btn" href="{{ config('home.cv') }}" target="_blank" rel="noopener">{{ __('View CV') }} ↗</a>
                    @endif
                    <a class="btn btn-outline" href="{{ route('contact') }}">{{ __('Contact Me') }}</a>
                </div>
            </div>

            @if (file_exists(public_path('images/foto.png')))
                <div id="lanyard" class="kartu-3d" data-foto="{{ asset('images/foto.png') }}"></div>
                @viteReactRefresh
                @vite('resources/js/lanyard.jsx')
            @endif
        </div>
    </section>

    <div class="home-bawah">
        {{-- ===== ABOUT (teks diatur di config/home.php) ===== --}}
        <section class="blok">
            <h2>{{ __('About') }}</h2>
            <p>{{ __(config('home.about')) }}</p>
            <a class="tautan" href="{{ route('about') }}">{{ __('See More') }} →</a>
        </section>

        {{-- ===== SKILLS (daftar diatur di config/home.php) ===== --}}
        @php $skills = config('home.skills', []); @endphp
        <section class="blok" id="stack">
            <h2>Skills</h2>
            <div class="sk">
                @foreach ($skills as $kategori => $daftar)
                    <div class="sk-card">
                        <p class="sk-judul">{{ $kategori }}</p>
                        <div class="sk-list">
                            @foreach ($daftar as $ikon => $nama)
                                <span class="stk-chip">
                                    <img src="{{ asset("images/tech/$ikon/$ikon-original.svg") }}"
                                         alt="" width="16" height="16" loading="lazy">
                                    {{ $nama }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- ===== HIGHLIGHTS ===== --}}
        @php
            // Data proyek dan sertifikat dari resources/menu/portofolio.php
            $data = require resource_path('menu/portofolio.php');
            $jumlahProyek     = count($data['proyek'] ?? []);
            $jumlahSertifikat = count($data['sertifikat'] ?? []);

            // Ambil ID playlist dari link Spotify di home.php
            $pl = config('home.playlist', []);
            preg_match('/playlist\/([A-Za-z0-9]+)/', $pl['link'] ?? '', $m);
            $plId = $m[1] ?? null;
        @endphp
        <section class="blok" id="highlights">
            <div class="blok-head">
                <h2>{{ __('Highlights') }}</h2>
            </div>

            <div class="hl">
                <div class="hl-stats">
                    {{-- Kartu Projects --}}
                    <a class="hl-card" href="{{ route('portofolio') }}">
                        <div class="hl-top">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m8 7-5 5 5 5M16 7l5 5-5 5"/></svg>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 4h6v6M10 14 20 4M20 14v6H4V4h6"/></svg>
                        </div>
                        <p class="hl-angka"><strong>{{ $jumlahProyek }}</strong> {{ __('Projects') }}</p>
                    </a>

                    {{-- Kartu Certificates --}}
                    <a class="hl-card" href="{{ route('portofolio') }}#certificates">
                        <div class="hl-top">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="9" r="6"/><path d="m8.5 14-1.5 8 5-3 5 3-1.5-8"/></svg>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 4h6v6M10 14 20 4M20 14v6H4V4h6"/></svg>
                        </div>
                        <p class="hl-angka"><strong>{{ $jumlahSertifikat }}</strong> {{ __('Certificates') }}</p>
                    </a>
                </div>

                {{-- Playlist Spotify --}}
                <div class="hl-musik hl-embed">
                    @if ($plId)
                        <iframe
                            src="https://open.spotify.com/embed/playlist/{{ $plId }}?theme=0"
                            title="Playlist {{ $pl['judul'] ?? 'Spotify' }}"
                            width="100%" height="380" frameborder="0" loading="lazy"
                            allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture"></iframe>
                    @endif
                </div>
            </div>
        </section>
    </div>
@endsection