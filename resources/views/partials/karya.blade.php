<section class="karya">
    <h2>Proyek saya</h2>

    <div class="karya-grid">
        @foreach (config('proyek', []) as $p)
            <article class="karya-card">
                <div class="karya-foto">
                    @if (file_exists(public_path('images/'.$p['foto'])))
                        <img src="{{ asset('images/'.$p['foto']) }}" alt="Tampilan {{ $p['judul'] }}">
                    @endif
                </div>
                <div class="karya-isi">
                    <h3>{{ $p['judul'] }}</h3>
                    <p>{{ $p['singkat'] }}</p>
                    <ul>
                        @foreach ($p['tags'] as $tag)
                            <li>{{ $tag }}</li>
                        @endforeach
                    </ul>
                    @if ($p['demo'])
                        <a class="karya-link" href="{{ $p['demo'] }}" target="_blank" rel="noopener">View Project →</a>
                    @endif
                </div>
            </article>
        @endforeach
    </div>
</section>