<?php

// Format pengalaman:
// [jenis, judul, organisasi/proker, waktu, file logo, deskripsi (tidak dipakai), lokasi, induk]
// "induk" diisi nama organisasi induknya kalau baris ini adalah proker/bagian dari organisasi lain.
return [
    'pendidikan' => [
        ['Bachelor of Information Systems', 'Universitas Pembangunan Nasional Veteran Jakarta', 'Agu 2025 - sekarang'],
        ['Senior High School, Natural Science', "MAS Manba'ul Ulum Asshiddiqiyah Jakarta", 'Jul 2022 - Mei 2025'],
    ],

    'pengalaman' => [
        ['organisasi', 'Member', 'KSM VeteranTech', 'Nov 2026 - sekarang', 'veterantech.png', '', 'Jakarta, Indonesia'],
        ['organisasi', 'Staff of Community Affairs', 'BEMF-IK UPNVJ', 'Jan 2026 - Sekarang', 'bemfik.png', '', 'Jakarta, Indonesia'],

        // Prokernya BEMF-IK
        ['organisasi', 'Project Officer BINER', 'BEMF-IK', 'Jan 2026 - Sekarang', null, '', '', 'BEMF-IK UPNVJ'],
        ['organisasi', 'Staff Event & Program', 'FIKFAIR', 'Apr 2026 - Nov 2026', null, '', '', 'BEMF-IK UPNVJ'],
        ['organisasi', 'Mentor', 'LOGIC FIKERS', 'Sep 2026 - Okt 2026', null, '', '', 'BEMF-IK UPNVJ'],
        ['organisasi', 'Coordinator Logistics & Equipment', 'PPK ORMAWA', 'Jun 2026 - Okt 2026', null, '', '', 'BEMF-IK UPNVJ'],
        ['organisasi', 'Staff Event', 'PKKMBF-IK UPNVJ', 'Jun 2026 - Agu 2026', null, '', '', 'BEMF-IK UPNVJ'],
        
        // Pengalaman Kerja
        ['kerja', 'Host & Co-Host PKP2 PKM', 'Belmawa Kemendiktisaintek', 'Sep 2026', 'belmawa.png', '', 'Jakarta, Indonesia'],
    ],
];