@extends('layouts.app')

@section('content')
    <h1>Hubungi saya</h1>
    <ul>
        @foreach (config('portofolio.contacts') as $label => $url)
            <li><a href="{{ $url }}" target="_blank">{{ $label }}</a></li>
        @endforeach
    </ul>
@endsection