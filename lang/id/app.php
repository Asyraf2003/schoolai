<?php

return [
    'brand' => 'SchoolAI',

    'home' => [
        'title' => 'SchoolAI',
        'kicker' => 'SchoolAI',
        'heading' => 'Selamat datang',
        'note' => 'Halaman utama sudah terhubung dengan Vite CSS dan JavaScript.',
    ],

    'auth' => [
        'navigation' => [
            'login' => 'Masuk',
            'toggle' => 'Buka pilihan masuk',
            'guru' => 'Guru',
            'guru_description' => 'Masuk dengan akun Google yang terdaftar.',
            'murid' => 'Murid',
            'murid_description' => 'Masuk dengan ID siswa dan kata sandi.',
        ],
        'portal' => [
            'title' => 'Masuk',
            'heading' => 'Pilih jenis akun',
            'description' => 'Pilih akses Guru atau Murid untuk melanjutkan ke halaman masuk.',
            'choices_label' => 'Pilihan jenis akun',
            'back_choices' => 'Kembali ke pilihan masuk',
        ],
        'login' => [
            'title' => 'Masuk',
            'heading' => 'Masuk',
            'description' => 'Masuk menggunakan akun Google untuk melanjutkan.',
            'google_button' => 'Masuk dengan Google',
            'back_home' => 'Kembali ke beranda',
        ],

        'guru_login' => [
            'title' => 'Masuk Guru',
            'heading' => 'Masuk Guru',
            'description' => 'Gunakan akun Google yang telah didaftarkan oleh sekolah.',
            'google_button' => 'Masuk dengan Google',
            'loading' => 'Menghubungkan…',
        ],

        'student_login' => [
            'title' => 'Masuk Murid',
            'heading' => 'Masuk Murid',
            'description' => 'Gunakan ID siswa dan kata sandi yang diberikan sekolah.',
            'student_id' => 'ID siswa',
            'password' => 'Kata sandi',
            'submit' => 'Masuk',
            'loading' => 'Memeriksa…',
            'locked_countdown' => 'Coba lagi dalam :seconds detik',
        ],

        'account' => [
            'title' => 'Konten Belum Tersedia',
            'status' => 'Pengguna biasa',
            'heading' => 'Konten belum tersedia di sini',
            'description' => 'Akun Anda berhasil masuk sebagai pengguna biasa. Area admin tidak tersedia untuk akun ini.',
            'logout' => 'Keluar',
        ],

        'errors' => [
            'google_failed' => 'Gagal masuk dengan Google. Coba lagi.',
            'google_missing_email' => 'Akun Google tidak memiliki email yang bisa digunakan.',
            'google_unverified_email' => 'Email Google belum terverifikasi.',
            'google_identity_conflict' => 'Identitas Google tidak cocok dengan akun yang tersimpan. Hubungi administrator.',
            'account_disabled' => 'Akun ini telah dinonaktifkan. Hubungi administrator.',
            'access_unavailable' => 'Akun belum terdaftar atau belum memiliki akses.',
            'student_credentials' => 'ID siswa atau kata sandi tidak sesuai.',
            'student_locked' => 'Terlalu banyak percobaan. Coba lagi setelah satu menit.',
            'login_failed' => 'Gagal masuk. Silakan coba lagi.',
            'network' => 'Layanan tidak dapat dihubungi. Coba lagi.',
        ],

        'success' => [
            'logged_in' => 'Berhasil masuk.',
            'logged_out' => 'Berhasil keluar.',
        ],

        'erapor' => [
            'label' => 'e-Rapor SD',
            'cta' => 'Buka e-Rapor SD',
        ],
    ],

    'dashboard' => [
        'title' => 'Dasbor',
        'heading' => 'Selamat datang',
        'logout' => 'Keluar',
    ],
];
