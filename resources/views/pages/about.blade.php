    @extends('layouts.app')

@section('content')
<div class="about">
    <h2>Pengalaman</h2>
    @foreach (config('portofolio.experiences') as $exp)
        <article>
            <h3>{{ $exp['role'] }} · {{ $exp['org'] }}</h3>
            <p><small>{{ $exp['date'] }}</small><br>{{ $exp['desc'] }}</p>
        </article>
    @endforeach

    <h2>Publikasi</h2>
    <ul>
        @foreach (config('portofolio.publications') as $item)
            <li>{{ $item }}</li>
        @endforeach
    </ul>

    <h2>Sertifikasi</h2>
    <ul>
        @foreach (config('portofolio.certifications') as $item)
            <li>{{ $item }}</li>
        @endforeach
    </ul>
    </div>
@endsection