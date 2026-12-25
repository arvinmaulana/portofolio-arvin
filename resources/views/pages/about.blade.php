@extends('layouts.app')

@section('content')
<div class="ab">
    <header class="ab-head">
        <h1>About</h1>
        <p class="ab-meta">Jakarta, Indonesia — Open To Work</p>
        <p>
            I'm currently in my third semester of Information Systems at UPNVJ, where I'm continuously exploring the intersection of technology, business, and user experience.
            My interest in Product Management and UI/UX Design has led me to develop skills in digital product development, product roadmapping, and user-centered problem solving through KSM VeteranTech and hands-on experience with Figma.
            Outside the classroom, I've gained valuable experience through organizational activities and campus projects. These include serving as a Host & Co-Host at a national-level event organized by Belmawa Dikti and contributing to a campus project that exceeded its initial waste-collection target by 415.6%.
            I enjoy learning, adapting to new environments, and working with others to bring ideas to life. I'm currently looking for opportunities to grow professionally and contribute through an independent internship program.
        </p>
    </header>

    <section class="ab-sec">
        <h2>Education</h2>
        @foreach (config('about.pendidikan', []) as [$gelar, $kampus, $waktu])
            <article class="ab-row">
                <div class="ab-top"><h3>{{ $gelar }}</h3><small>{{ $waktu }}</small></div>
                <p class="ab-org">{{ $kampus }}</p>
            </article>
        @endforeach
    </section>

    <section class="ab-sec">
        <div class="ab-tabhead">
            <h2>Experience</h2>
            <div class="ab-tabs">
                <button type="button" class="on" data-tab="kerja">Work Experience</button>
                <button type="button" data-tab="organisasi">Organization Experience</button>
            </div>
        </div>

        @foreach (['kerja', 'organisasi'] as $jenis)
            @php
                // Kelompokkan per induk (isian ke-8). Kalau kosong, pakai nama organisasinya.
                $perOrg = collect(config('about.pengalaman', []))
                    ->filter(fn ($e) => ($e[0] ?? '') === $jenis)
                    ->groupBy(fn ($e) => ($e[7] ?? '') ?: ($e[2] ?? ''));
            @endphp

            <div class="tl" data-panel="{{ $jenis }}" @if ($jenis !== 'kerja') hidden @endif>
                @forelse ($perOrg as $org => $grup)
                    @php
                        $pertama = $grup->first();
                        $logo    = $grup->pluck(4)->filter()->first();
                        $lokasi  = $grup->pluck(6)->filter()->first();
                        $utama   = $grup->filter(fn ($e) => ($e[2] ?? '') === $org);
                        $anak    = $grup->reject(fn ($e) => ($e[2] ?? '') === $org);
                        $u       = $utama->first();
                    @endphp

                    <article class="tl-item">
                        <div class="tl-logo">
                            @if ($logo && file_exists(public_path('images/'.$logo)))
                                <img src="{{ asset('images/'.$logo) }}" alt="{{ $org }}">
                            @else
                                <span>{{ mb_substr($org ?: ($pertama[1] ?? ''), 0, 1) }}</span>
                            @endif
                        </div>

                        <div class="tl-body">
                            @if ($utama->count() === 1 && $anak->count() > 0)
                                {{-- Peran utama di organisasi, proker di bawahnya --}}
                                <div class="tl-top">
                                    <h3>{{ $u[1] ?? '' }}</h3>
                                    <time>{{ $u[3] ?? '' }}</time>
                                </div>
                                <p class="tl-sub">{{ $org }}</p>
                                @if ($lokasi)
                                    <p class="tl-sub tl-loc">{{ $lokasi }}</p>
                                @endif
                                <div class="tl-roles">
                                    @foreach ($anak as $r)
                                        <div class="tl-role">
                                            <div class="tl-top">
                                                <h4>{{ $r[1] ?? '' }}</h4>
                                                <time>{{ $r[3] ?? '' }}</time>
                                            </div>
                                            <p class="tl-sub">{{ $r[2] ?? '' }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            @elseif ($grup->count() > 1)
                                {{-- Beberapa peran di organisasi yang sama --}}
                                <h3>{{ $org }}</h3>
                                @if ($lokasi)
                                    <p class="tl-sub">{{ $lokasi }}</p>
                                @endif
                                <div class="tl-roles">
                                    @foreach ($grup as $r)
                                        <div class="tl-role">
                                            <div class="tl-top">
                                                <h4>{{ $r[1] ?? '' }}</h4>
                                                <time>{{ $r[3] ?? '' }}</time>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                {{-- Satu peran --}}
                                <div class="tl-top">
                                    <h3>{{ $pertama[1] ?? '' }}</h3>
                                    <time>{{ $pertama[3] ?? '' }}</time>
                                </div>
                                <p class="tl-sub">{{ $org }}</p>
                                @if ($lokasi)
                                    <p class="tl-sub tl-loc">{{ $lokasi }}</p>
                                @endif
                            @endif
                        </div>
                    </article>
                @empty
                    <p class="tl-sub">Belum ada data di kategori ini.</p>
                @endforelse
            </div>
        @endforeach
    </section>
</div>

<script src="{{ asset('js/about.js') }}"></script>
@endsection