@extends('layouts.app')

@section('content')
@php
    // Tanggal di about.php berbahasa Indonesia, jadi diubah saat mode EN
    $tgl = fn ($t) => app()->getLocale() === 'en'
        ? strtr($t ?? '', ['Mei' => 'May', 'Agu' => 'Aug', 'Okt' => 'Oct', 'Des' => 'Dec', 'Sekarang' => 'Present', 'sekarang' => 'Present'])
        : ($t ?? '');
@endphp
<div class="ab">
    <header class="ab-head">
        <h1>{{ __('About') }}</h1>
        <p class="ab-meta">Jakarta, Indonesia — {{ __('Open To Work') }}</p>
        <p>{{ __("I'm currently in my third semester of Information Systems at UPNVJ, where I'm continuously exploring the intersection of technology, business, and user experience. My interest in Product Management and UI/UX Design has led me to develop skills in digital product development, product roadmapping, and user-centered problem solving through KSM VeteranTech and hands-on experience with Figma.") }}</p>
    </header>

    {{-- ===== EDUCATION ===== --}}
    <section class="ab-sec">
        <h2>{{ __('Education') }}</h2>
        @foreach (config('about.pendidikan', []) as $p)
            @php
                [$gelar, $kampus, $waktu] = $p;
                $logo = $p[3] ?? null;
            @endphp
            <article class="ab-row ab-edu">
                <div class="tl-logo">
                    @if ($logo && file_exists(public_path('images/'.$logo)))
                        <img src="{{ asset('images/'.$logo) }}" alt="{{ $kampus }}">
                    @else
                        <span>{{ mb_substr($kampus, 0, 1) }}</span>
                    @endif
                </div>
                <div>
                    <div class="ab-top"><h3>{{ __($gelar) }}</h3><small>{{ $tgl($waktu) }}</small></div>
                    <p class="ab-org">{{ $kampus }}</p>
                </div>
            </article>
        @endforeach
    </section>

    {{-- ===== EXPERIENCE ===== --}}
    <section class="ab-sec">
        <div class="ab-tabhead">
            <h2>{{ __('Experience') }}</h2>
            <div class="ab-tabs">
                <button type="button" class="on" data-tab="kerja">{{ __('Work') }}</button>
                <button type="button" data-tab="organisasi">{{ __('Organization') }}</button>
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
                                    <h3>{{ __($u[1] ?? '') }}</h3>
                                    <time>{{ $tgl($u[3] ?? '') }}</time>
                                </div>
                                <p class="tl-sub">{{ $org }}</p>
                                @if ($lokasi)
                                    <p class="tl-sub tl-loc">{{ $lokasi }}</p>
                                @endif
                                @if (!empty($u['tugas']))
                                    <ul class="tl-poin">
                                        @foreach ($u['tugas'] as $t)
                                            <li>{{ __($t) }}</li>
                                        @endforeach
                                    </ul>
                                @endif
                                <div class="tl-roles">
                                    @foreach ($anak as $r)
                                        <div class="tl-role">
                                            <div class="tl-top">
                                                <h4>{{ __($r[1] ?? '') }}</h4>
                                                <time>{{ $tgl($r[3] ?? '') }}</time>
                                            </div>
                                            <p class="tl-sub">{{ $r[2] ?? '' }}</p>
                                            @if (!empty($r['tugas']))
                                                <ul class="tl-poin">
                                                    @foreach ($r['tugas'] as $t)
                                                        <li>{{ __($t) }}</li>
                                                    @endforeach
                                                </ul>
                                            @endif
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
                                                <h4>{{ __($r[1] ?? '') }}</h4>
                                                <time>{{ $tgl($r[3] ?? '') }}</time>
                                            </div>
                                            @if (!empty($r['tugas']))
                                                <ul class="tl-poin">
                                                    @foreach ($r['tugas'] as $t)
                                                        <li>{{ __($t) }}</li>
                                                    @endforeach
                                                </ul>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                {{-- Satu peran --}}
                                <div class="tl-top">
                                    <h3>{{ __($pertama[1] ?? '') }}</h3>
                                    <time>{{ $tgl($pertama[3] ?? '') }}</time>
                                </div>
                                <p class="tl-sub">{{ $org }}</p>
                                @if ($lokasi)
                                    <p class="tl-sub tl-loc">{{ $lokasi }}</p>
                                @endif
                                @if (!empty($pertama['tugas']))
                                    <ul class="tl-poin">
                                        @foreach ($pertama['tugas'] as $t)
                                            <li>{{ __($t) }}</li>
                                        @endforeach
                                    </ul>
                                @endif
                            @endif
                        </div>
                    </article>
                @empty
                    <p class="tl-sub">{{ __('No data in this category yet.') }}</p>
                @endforelse
            </div>
        @endforeach
    </section>
</div>

<script src="{{ asset('js/about.js') }}"></script>
@endsection