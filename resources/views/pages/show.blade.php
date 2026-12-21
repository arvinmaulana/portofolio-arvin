@extends('layouts.app')

@section('content')
    <h1>{{ $project['title'] }}</h1>
    <p>{{ $project['summary'] }}</p>
    <p>Kategori: {{ $project['tag'] }}</p>
        @foreach (['problem' => 'Masalah', 'role' => 'Peran saya', 'process' => 'Proses', 'result' => 'Hasil'] as $key => $label)
        @if (!empty($project[$key]))
            <h2>{{ $label }}</h2>
            <p>{{ $project[$key] }}</p>
        @endif
    @endforeach
    <a href="{{ route('projects') }}">Kembali ke Projects</a>
@endsection