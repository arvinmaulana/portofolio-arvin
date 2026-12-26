<?php

return [

    /* =====================================================
       PROJECTS (tab "Projects")
       judul   : nama proyek
       singkat : deskripsi di kartu
       detail  : penjelasan panjang (halaman detail)
       foto    : nama file di public/images/
       tags    : teknologi yang dipakai
       demo    : link web (kosong = tombol Details hilang)
       kode    : link GitHub
       ===================================================== */
    'proyek' => [
        [
            'judul'   => 'Kantin Digital UPNVJ',
            'singkat' => 'Aplikasi pemesanan kantin berbasis web.',
            'detail'  => 'Aplikasi web untuk memesan makanan di kantin UPNVJ, dengan tiga peran pengguna: pembeli, penjual (tenant), dan admin. Fitur utamanya meliputi pemesanan menu, pembayaran QRIS dengan konfirmasi oleh penjual, status pesanan, riwayat pembelian dengan tombol Pesan Lagi, serta pengelolaan profil toko (jam operasional dan status buka). Peran saya sebagai full-stack developer: membangun tampilan dengan Laravel Blade, mengembangkan alur pemesanan dan pembayaran, serta mengelola data dengan MySQL.',
            'foto'    => 'kantin.png',
            'tags'    => ['Laravel', 'MySQL', 'JavaScript'],
            'demo'    => 'https://kantindigital-upnvj.kesug.com/',
            'kode'    => '',
        ],
        [
            'judul'   => 'Rentfy',
            'singkat' => 'Platform marketplace penyewaan barang.',
            'detail'  => 'Rentfy adalah prototipe marketplace sewa barang yang mempertemukan penyewa dengan pemilik barang, mulai dari kamera, elektronik, perkakas, sampai perlengkapan camping dan olahraga. Fitur utamanya meliputi pencarian berdasarkan kategori, panduan cara kerja, pesanan, chat, dan profil pengguna. Peran saya sebagai UI/UX designer: merancang alur pengguna, menyusun struktur halaman dan navigasi, serta membuat desain antarmuka dan prototipe.',
            'foto'    => 'rentfy.png',
            'tags'    => ['HTML', 'JavaScript', 'CSS'],
            'demo'    => 'https://rentfy.netlify.app/#',
            'kode'    => '',
        ],
    ],

    /* =====================================================
       CERTIFICATES (tab "Certificates")
       judul      : nama sertifikat
       keterangan : tahun atau penerbit
       foto       : nama file di public/images/
       link       : link sertifikat (kosong = tombol hilang)
       ===================================================== */
    'sertifikat' => [
        [
            'judul'      => 'Data Classification and Summarization Using IBM Granite',
            'keterangan' => '2025',
            'foto'       => 'sertif-granite.png',
            'link'       => 'https://www.credly.com/badges/3e64ef66-dfc3-4fe5-b5d2-5a564c156a30/public_url',
        ],
        [
            'judul'      => 'Siswa Tersertifikasi Gemini - Universitas',
            'keterangan' => '2026',
            'foto'       => 'sertif-gemini.png',
            'link'       => 'https://edu.google.accredible.com/077245e1-08c8-4d85-87cd-d9d9b8a0f4d2',
        ],
    ],

];