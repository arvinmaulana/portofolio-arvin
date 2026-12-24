@extends('layouts.app')

@section('content')
    {{-- ===== HERO ===== --}}
    <section class="hero-full">
        <div class="hero-wrap">
            <div>
                <h2>WELCOME TO MY PORTOFOLIO !</h2>
                <h1>I'm, Arvin</h1>
                <p class="tagline">{{ config('portofolio.headline', 'Saya membuat web yang rapi dan mudah dipakai.') }}</p>
                <p class="bio">{{ config('portofolio.bio', 'Information System student at UPN "Veteran" Jakarta.') }}</p>

                <div class="actions">
                    @if (config('portofolio.cv'))
                        <a class="btn" href="{{ config('portofolio.cv') }}" target="_blank" rel="noopener">View CV ↗</a>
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
            <a class="tautan" href="{{ route('about') }}">Baca selengkapnya →</a>
        </section>

        {{-- ===== PROJECTS ===== --}}
        <div class="blok-karya">
            <section class="karya">
                <h2>Featured Projects</h2>
                <div class="karya-grid">
                    @foreach (config('proyek', []) as $p)
                        <article class="karya-card">
                            <div class="karya-foto">
                                @if (file_exists(public_path('images/'.$p['foto'])))
                                    <img src="{{ asset('images/'.$p['foto']) }}" alt="Tampilan {{ $p['judul'] }}">
                                @endif
                            </div>
                            <div class="karya-isi">
                                <h3>{{ $p['judul'] }}</h3>
                                <p>{{ $p['singkat'] }}</p>
                                <ul>
                                    @foreach ($p['tags'] as $tag)
                                        <li>{{ $tag }}</li>
                                    @endforeach
                                </ul>
                                @if ($p['demo'])
                                    <a class="karya-link" href="{{ $p['demo'] }}" target="_blank" rel="noopener">Lihat detail →</a>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
            <a class="tautan semua" href="{{ route('projects') }}">Semua proyek</a>
        </div>

        {{-- ===== CAREER ===== --}}
        <section class="blok">
            <h2>Career</h2>
            @foreach (array_slice(config('about.pengalaman', []), 0, 3) as [$jenis, $judul, $sub, $waktu, $logo])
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
        <section class="blok">
            <h2>Tech Stack</h2>
            <ul class="stack">
                @foreach (config('portofolio.tools', []) as $tool)
                    <li>{{ $tool }}</li>
                @endforeach
            </ul>
        </section>

        {{-- ===== ELSEWHERE ===== --}}
        <section class="blok">
            <h2>Elsewhere</h2>
            <div class="luar">
                @foreach (config('portofolio.contacts', []) as $nama => $link)
                    <a href="{{ $link }}" target="_blank" rel="noopener">{{ $nama }} <span>↗</span></a>
                @endforeach
            </div>
        </section>
    </div>
@endsection