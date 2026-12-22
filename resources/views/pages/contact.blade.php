@extends('layouts.app')

@section('content')
<style>
    .kontak > p { margin: 0 0 32px; opacity: .65; }
    .kontak-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px; }
    .kontak-card { display: flex; flex-direction: column; gap: 8px; padding: 24px; border: 1px solid var(--line); border-radius: 20px; background: var(--surface); color: var(--text); text-decoration: none; overflow-wrap: anywhere; transition: transform .2s, border-color .2s; }
    .kontak-card:hover { transform: translateY(-4px); border-color: var(--text); }
    .kontak-card strong { font-size: 1.2rem; }
    .kontak-card span { opacity: .7; font-size: .95rem; }
</style>

<section class="kontak">
    <h1>Contact Me</h1>

    <div class="kontak-grid">
        @foreach (config('portofolio.contacts', []) as $nama => $link)
            <a class="kontak-card" href="{{ $link }}" target="_blank" rel="noopener">
                <strong>{{ $nama }} ↗</strong>
                <span>{{ str_replace(['mailto:', 'https://'], '', $link) }}</span>
            </a>
        @endforeach
    </div>
</section>
@endsection