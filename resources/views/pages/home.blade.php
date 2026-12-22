@extends('layouts.app')

@section('content')
    <section class="hero-full">
        <div class="hero-wrap">
            <div>
                <h2>WELCOME TO MY PORTOFOLIO !</h2>
                <h1>Im, Arvin </h1>
                <p class="tagline">{{ config('portofolio.headline', 'Saya membuat web yang rapi dan mudah dipakai.') }}</p>
                <p class="bio">{{ config('portofolio.bio', 'Information System student at UPN "Veteran" Jakarta.') }}</p>

                <div class="actions">
                    @if (config('portofolio.cv')    )
                        <a class="btn" href="{{ config('portofolio.cv') }}" target="_blank" rel="noopener">Lihat CV ↗</a>
                    @endif
                    <a class="btn btn-outline" href="{{ route('contact') }}">Contact Me</a>
                </div>
            </div>

            @if (file_exists(public_path('images/foto.png')))
                <img class="foto" src="{{ asset('images/foto.png') }}" alt="Foto Arvin Maulana">
            @endif
        </div>
    </section>
@include('partials.karya')
@endsection