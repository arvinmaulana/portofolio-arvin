@extends('layouts.app')

@section('content')
    <h1>Projects</h1>

    <div class="filters">
        <button data-filter="">Semua</button>
        @foreach (array_unique(array_column(config('portofolio.projects'), 'tag')) as $tag)
            <button data-filter="{{ $tag }}">{{ $tag }}</button>
        @endforeach
    </div>

    <div class="grid">
        @foreach (config('portofolio.projects') as $slug => $project)
            @include('partials.card')
        @endforeach
    </div>

    <script src="{{ asset('js/filter.js') }}"></script>
@endsection