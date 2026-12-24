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
            <div data-panel="{{ $jenis }}" @if ($jenis !== 'kerja') hidden @endif>
                @foreach (config('about.pengalaman', []) as $item)
                    @if ($item[0] === $jenis)
                        <article class="ab-row">
                            <div class="ab-top"><h3>{{ $item[1] }}</h3><small>{{ $item[3] }}</small></div>
                            <p class="ab-org">{{ $item[2] }}</p>
                            @if (!empty($item[5]))
                                <p class="ab-desc">{{ $item[5] }}</p>
                            @endif
                        </article>
                    @endif
                @endforeach
            </div>
        @endforeach
    </section>

</div>

<script src="{{ asset('js/about.js') }}"></script>
@endsection