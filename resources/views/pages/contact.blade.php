@extends('layouts.app')

@section('content')
<div class="ct">

    {{-- ===== FORM PESAN PRIBADI ===== --}}
    <section>
        <h1>Get in Touch</h1>
        <p class="ct-redup">Have a question, feedback, or just want to say hello? Feel free to send me a message.</p>
        @if (session('sukses')) <p>{{ session('sukses') }}</p> @endif
        @if ($errors->pesan->any()) <p>{{ $errors->pesan->first() }}</p> @endif

        <form method="POST" action="{{ route('contact.kirim') }}">
            @csrf
            <div class="ct-dua">
                <label>Name <input name="nama" maxlength="60" value="{{ old('nama') }}" required></label>
                <label>Email <input type="email" name="email" value="{{ old('email') }}" required></label>
            </div>
            <label>
                <span class="ct-baris">Message <small id="hitung">0 / 500</small></span>
                <textarea name="pesan" id="pesan" rows="5" maxlength="500" required>{{ old('pesan') }}</textarea>
            </label>
            <button class="ct-kirim">Send Message</button>
        </form>
    </section>

    {{-- ===== KOMENTAR ===== --}}
    <section id="komentar">
        <h2>Commentar <span class="ct-redup">({{ $komentar->count() }})</span></h2>

        <div class="ct-kotak">
            @forelse ($komentar as $k)
                @php $w = \Illuminate\Support\Carbon::parse($k->created_at); @endphp
                <div class="ct-item">
                    <span class="ct-ava">{{ mb_strtoupper(mb_substr($k->nama, 0, 1)) }}</span>
                    <div class="ct-isi">
                        <div class="ct-baris">
                            <strong>{{ $k->nama }}</strong>
                            <small>{{ $w->gt(now()->subWeek()) ? $w->diffForHumans(short: true) : $w->format('M d, Y') }}</small>
                        </div>
                        <p>{{ $k->isi }}</p>
                    </div>
                </div>
            @empty
                <p class="ct-item ct-redup">No comments yet.</p>
            @endforelse
        </div>

        <form class="ct-kotak ct-tulis" method="POST" action="{{ route('komentar.kirim') }}">
            @csrf
            @if ($errors->komentar->any()) <p>{{ $errors->komentar->first() }}</p> @endif
            <label>Your Name <input name="komentar_nama" maxlength="60" value="{{ old('komentar_nama') }}" required></label>
            <label>Write a Comment <textarea name="komentar_isi" rows="3" maxlength="500" required>{{ old('komentar_isi') }}</textarea></label>
            <button class="ct-kirim">Post Comment</button>
        </form>
    </section>
</div>

<script>
// Hitung jumlah karakter pesan
const pesan = document.getElementById('pesan');
const hitung = () => document.getElementById('hitung').textContent = pesan.value.length + ' / 500';
pesan.addEventListener('input', hitung);
hitung();
</script>
@endsection