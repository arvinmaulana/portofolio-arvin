@extends('layouts.app')

@section('content')
    {{-- ===== HERO ===== --}}
    <section class="hero-full">
        <div class="hero-wrap">
            <div>
                <h2>WELCOME TO MY PORTOFOLIO !</h2>
                <h1>I'm, Arvin</h1>
                <p class="bio">{{ config('home.bio', 'Information System student at UPN "Veteran" Jakarta.') }}</p>

                <div class="actions">
                    @if (config('home.cv'))
                        <a class="btn" href="{{ config('home.cv') }}" target="_blank" rel="noopener">View CV ↗</a>
                    @endif
                    <a class="btn btn-outline" href="{{ route('contact') }}">Contact Me</a>
                </div>
            </div>

            @if (file_exists(public_path('images/foto.png')))
                <img class="foto" src="{{ asset('images/foto.png') }}" alt="Foto Arvin Maulana">
            @endif
        </div>
    </section>

    <div class="home-bawah">
        {{-- ===== ABOUT ===== --}}
        <section class="blok">
            <h2>About</h2>
            <p>I'm an Information Systems student at UPNVJ with a growing interest in Product Management and UI/UX Design. I enjoy exploring digital product development, collaborating on projects, and turning ideas into meaningful solutions.</p>
            <a class="tautan" href="{{ route('about') }}">See More →</a>
        </section>

        {{-- ===== CAREER ===== --}}
        <section class="blok">
            <h2>Career</h2>
            @foreach (array_slice(config('about.pengalaman', []), 0, 2) as $e)
                @php
                    $judul = $e[1] ?? '';
                    $sub   = $e[2] ?? '';
                    $waktu = $e[3] ?? '';
                    $logo  = $e[4] ?? null;
                @endphp
                <div class="baris">
                    <div class="ikon">
                        @if ($logo && file_exists(public_path('images/'.$logo)))
                            <img src="{{ asset('images/'.$logo) }}" alt="{{ $sub }}">
                        @else
                            {{ mb_substr($judul, 0, 1) }}
                        @endif
                    </div>
                    <div class="teks">
                        <strong>{{ $judul }}</strong>
                        <span>{{ $sub }}</span>
                    </div>
                    <small>{{ $waktu }}</small>
                </div>
            @endforeach
        </section>

        {{-- ===== TECH STACK ===== --}}
        @php $stack = config('home.stack', []); @endphp
        <section class="blok" id="stack">
            <h2>Tech Stack</h2>
            <div class="stk">
                <div class="stk-track">
                    @foreach (array_merge($stack, $stack) as $i => $t)
                        <span class="stk-chip" @if ($i >= count($stack)) aria-hidden="true" @endif>
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/{{ $t[1] }}/{{ $t[1] }}-original.svg"
                                 alt="" width="14" height="14" loading="lazy">
                            {{ $t[0] }}
                        </span>
                    @endforeach
                </div>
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
                <h2>Highlights</h2>
            </div>

            <div class="hl">
                <div class="hl-stats">
                    {{-- Kartu Projects --}}
                    <a class="hl-card" href="{{ route('portofolio') }}">
                        <div class="hl-top">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m8 7-5 5 5 5M16 7l5 5-5 5"/></svg>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 4h6v6M10 14 20 4M20 14v6H4V4h6"/></svg>
                        </div>
                        <p class="hl-angka"><strong>{{ $jumlahProyek }}</strong> Projects</p>
                    </a>

                    {{-- Kartu Certificates --}}
                    <a class="hl-card" href="{{ route('portofolio') }}#certificates">
                        <div class="hl-top">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="9" r="6"/><path d="m8.5 14-1.5 8 5-3 5 3-1.5-8"/></svg>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 4h6v6M10 14 20 4M20 14v6H4V4h6"/></svg>
                        </div>
                        <p class="hl-angka"><strong>{{ $jumlahSertifikat }}</strong> Certificates</p>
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