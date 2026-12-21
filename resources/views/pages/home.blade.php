@extends('layouts.app')

@section('content')
    <section class="hero">
        <h1>Saya Arvin Maulana.<br>{{ config('portofolio.headline') }}</h1>
        <p>Mahasiswa Sistem Informasi UPN Veteran Jakarta.</p>>
        <a class="button" href="{{ route('contact') }}">Hubungi saya</a>
    </section>

    <div class="marquee">
        <div class="track">
            @foreach (range(1, 2) as $i)
                    @foreach (config('portofolio.tools') as $skill)
                    <span>✦ {{ $skill }}</span>
                @endforeach
            @endforeach
        </div>
    </div>
        <section class="section">
        <h2>Yang bisa saya kerjakan</h2>
        <div class="grid">
            @foreach (config('portofolio.services') as $service)
                <article class="card">
                    <h3>{{ $service['title'] }}</h3>
                    <p>{{ $service['desc'] }}</p>
                </article>
            @endforeach
        </div>
    </section>
        <section class="section">
        <h2>Proyek pilihan</h2>
        <div class="grid">
            @foreach (array_slice(config('portofolio.projects'), 0, 2) as $slug => $project)
                @include('partials.card')
            @endforeach
        </div>
        <p class="center">
            <a class="button" href="{{ route('projects') }}">Lihat semua proyek</a>
        </p>
    </section>
        <section class="section">
        <h2>Tools yang saya pakai</h2>
        <ul class="tools">
            @foreach (config('portofolio.tools') as $tool)
                <li>{{ $tool }}</li>
            @endforeach
        </ul>
    </section>
        <section class="section">
        <div class="cta">
            <h2>Punya ide proyek?</h2>
            <p>Yuk, ngobrol dan wujudkan bareng.</p>
            <a class="button" href="{{ route('contact') }}">Hubungi saya</a>
        </div>
    </section>
@endsection