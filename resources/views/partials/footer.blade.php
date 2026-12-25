@php
    $ikon = [
        'Email'     => 'fa-regular fa-envelope',
        'LinkedIn'  => 'fa-brands fa-linkedin-in',
        'GitHub'    => 'fa-brands fa-github',
        'Instagram' => 'fa-brands fa-instagram',
    ];
@endphp

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<footer class="kaki">
    <div class="kaki-isi">
        <p class="kaki-judul">Find Me On</p>
        <div class="kaki-link">
            @foreach (config('home.contacts', []) as $nama => $link)
                <a href="{{ $link }}" target="_blank" rel="noopener">
                    <i class="{{ $ikon[$nama] ?? 'fa-solid fa-link' }}" aria-hidden="true"></i>
                    {{ $nama }}
                </a>
            @endforeach
        </div>
        <p class="kaki-hak">© {{ date('Y') }} Arvin Maulana</p>
    </div>
</footer>