<?php

return [
    'permissions' => [
        'umkm.kelola',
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
            'galeri.kelola',
            'proker.kelola',
            'aspirasi.kelola',
            'log.lihat',
        ],
    ],
];
