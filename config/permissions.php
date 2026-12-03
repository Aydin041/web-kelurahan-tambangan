<?php

return [
    'permissions' => [
        'umkm.kelola',
        'kategori.kelola',
        'galeri.kelola',
        'proker.kelola',
        'aspirasi.kelola',
        'log.lihat',
        'data.ekspor',
        'pengguna.kelola',
        'pengaturan.kelola',
    ],

    'roles' => [
        'super_admin' => [
            'umkm.kelola',
            'kategori.kelola',
            'galeri.kelola',
            'proker.kelola',
            'aspirasi.kelola',
            'log.lihat',
            'data.ekspor',
            'pengguna.kelola',
            'pengaturan.kelola',
        ],
        'admin' => [
            'umkm.kelola',
            'kategori.kelola',
            'galeri.kelola',
            'proker.kelola',
            'aspirasi.kelola',
            'log.lihat',
        ],
    ],
];
