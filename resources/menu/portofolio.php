<?php

return [

    /* =====================================================
       PROJECTS (tab "Projects")
       judul  : nama proyek
       role   : peranmu (tampil di halaman detail)
       detail : penjelasan (di kartu terpotong 2 baris)
       foto   : nama file di public/images/
       tags   : teknologi yang dipakai
       demo   : link web (kosong = link View Project hilang)
       kode   : link GitHub
       ===================================================== */
    'proyek' => [
        [
            'judul'  => 'Kantin Digital UPNVJ',
            'role'   => 'Product Manager: defined user needs, prioritized features, and designed the ordering flow.',
            'detail' => 'UPNVJ Digital Canteen is an integrated digital ecosystem that connects buyers, canteen vendors, and administrators in a single unified system, streamlining the process of ordering, payment, and order tracking.',
            'foto'   => 'kantin.png',
            'tags'   => ['Laravel', 'MySQL', 'JavaScript'],
            'demo'   => 'https://kantindigital-upnvj.kesug.com/',
            'kode'   => 'https://github.com/ErlangYudantara/ProjectUasWeb',
        ],
        [
            'judul'  => 'Rentfy',
            'role'   => 'UI/UX Designer: designed the user flow and interface of the rental platform.',
            'detail' => 'Rentfy is an integrated digital marketplace that connects item owners and renters in a single unified system, making the rental process easier and safer while maximizing the use of items.',
            'foto'   => 'rentfy.png',
            'tags'   => ['HTML', 'JavaScript', 'CSS'],
            'demo'   => 'https://rentfy.netlify.app/#',
            'kode'   => 'https://github.com/h44dziq/rentfy',
        ],
    ],

    /* =====================================================
       CERTIFICATES (tab "Certificates")
       judul      : nama sertifikat
       keterangan : tahun atau penerbit
       foto       : nama file di public/images/
       link       : link sertifikat (kosong = buka fotonya)
       ===================================================== */
    'sertifikat' => [
        [
            'judul'      => 'Product Management Basic - Veterantech',
            'keterangan' => '2026',
            'foto'       => 'pm-basic.png',
            'link'       => 'https://drive.google.com/file/d/1P3vQwvyEAbBSA4bYbtvMdF0k6skop_ey/view?usp=sharing',
        ],
        [
            'judul'      => 'Semifinal - TDC Summerfest ITS',
            'keterangan' => '2026',
            'foto'       => 'tdc-summerfest.png',
            'link'       => 'https://drive.google.com/file/d/1nMAm8lxS9ZmfSpMIUlSloZMjlmTp8O0C/view?usp=sharing',
        ],
        [
            'judul'      => 'Tim Pelaksana - PPK ORMAWA BEMF-IK UPNVJ',
            'keterangan' => '2026',
            'foto'       => 'ppk-ormawa.png',
            'link'       => 'https://drive.google.com/file/d/1fVwwcBZWblRY2ngSqA2zHv-XAdLjPnOZ/view?usp=sharing',
        ],
        [
            'judul'      => 'Siswa Tersertifikasi Gemini - Universitas',
            'keterangan' => '2026',
            'foto'       => 'sertif-gemini.png',
            'link'       => 'https://edu.google.accredible.com/077245e1-08c8-4d85-87cd-d9d9b8a0f4d2',
        ],
        [
            'judul'      => 'Data Classification and Summarization Using IBM Granite',
            'keterangan' => '2025',
            'foto'       => 'sertif-granite.png',
            'link'       => 'https://www.credly.com/badges/3e64ef66-dfc3-4fe5-b5d2-5a564c156a30/public_url',
        ],
    ],

];