<?php

namespace App\Controllers;

class HomeController extends BaseController
{
    public function index(): string
    {
        // Kategori untuk dropdown navbar dan chip filter
        $categories = [
            'music'     => 'Musik & Konser',
            'seminar'   => 'Seminar & Workshop',
            'festival'  => 'Festival',
            'sport'     => 'Olahraga',
            'community' => 'Komunitas',
            'other'     => 'Lainnya',
        ];

        // Data contoh (statis). Nanti diganti dengan EventModel (Pilihan B).
        // 'image' opsional: taruh file di public/assets/img/events/ lalu isi nama file-nya.
        $events = [
            [
                'name'  => 'Music Fest 2026',
                'cat'   => 'music',
                'badge' => 'Terlaris',
                'date'  => 'Sab, 19 Des 2026',
                'venue' => 'JX International, Surabaya',
                'price' => 150000,
                'icon'  => 'bi-music-note-beamed',
                'theme' => 'music',
                'image' => null,
            ],
            [
                'name'  => 'Tech Conference 2026',
                'cat'   => 'seminar',
                'badge' => null,
                'date'  => 'Sab, 9 Jan 2027',
                'venue' => 'ICC Convention Hall, Surabaya',
                'price' => 75000,
                'icon'  => 'bi-cpu',
                'theme' => 'tech',
                'image' => null,
            ],
            [
                'name'  => 'Food Festival Jatim',
                'cat'   => 'festival',
                'badge' => 'Baru',
                'date'  => 'Min, 17 Jan 2027',
                'venue' => 'Taman Bungkul, Surabaya',
                'price' => 50000,
                'icon'  => 'bi-cup-hot',
                'theme' => 'food',
                'image' => null,
            ],
            [
                'name'  => 'Liga Pelajar 2026',
                'cat'   => 'sport',
                'badge' => null,
                'date'  => 'Sab, 23 Jan 2027',
                'venue' => 'GOR Kertajaya, Surabaya',
                'price' => 25000,
                'icon'  => 'bi-trophy',
                'theme' => 'sport',
                'image' => null,
            ],
            [
                'name'  => 'Workshop UI/UX untuk Pemula',
                'cat'   => 'seminar',
                'badge' => null,
                'date'  => 'Sab, 30 Jan 2027',
                'venue' => 'Co-working Space, Surabaya',
                'price' => 100000,
                'icon'  => 'bi-easel',
                'theme' => 'workshop',
                'image' => null,
            ],
            [
                'name'  => 'Kopdar Komunitas Fotografi',
                'cat'   => 'community',
                'badge' => null,
                'date'  => 'Min, 7 Feb 2027',
                'venue' => 'Kenjeran Park, Surabaya',
                'price' => 35000,
                'icon'  => 'bi-camera',
                'theme' => 'community',
                'image' => null,
            ],
        ];

        $features = [
            ['icon' => 'bi-lightning-charge-fill', 'title' => 'Cepat & Mudah',       'text' => 'Pesan tiket dalam hitungan menit.'],
            ['icon' => 'bi-shield-check',          'title' => 'Aman & Terpercaya',   'text' => 'Transaksi terlindungi dan tercatat.'],
            ['icon' => 'bi-qr-code',               'title' => 'E-Ticket QR Code',    'text' => 'Tiket terbit otomatis setelah bayar.'],
        ];

        $steps = [
            ['icon' => 'bi-search',            'title' => 'Cari event',      'text' => 'Telusuri acara berdasarkan nama, kategori, atau tanggal.'],
            ['icon' => 'bi-ticket-perforated', 'title' => 'Pilih tiket',     'text' => 'Tentukan kategori tiket dan jumlah yang kamu butuhkan.'],
            ['icon' => 'bi-wallet2',           'title' => 'Bayar',           'text' => 'Selesaikan pembayaran sebelum batas waktu habis.'],
            ['icon' => 'bi-phone',             'title' => 'Tunjukkan QR',    'text' => 'Unduh e-ticket, lalu pindai QR Code di pintu masuk.'],
        ];

        return view('home', [
            'title'      => 'TIKETIN - Pemesanan Tiket Online',
            'categories' => $categories,
            'events'     => $events,
            'features'   => $features,
            'steps'      => $steps,
        ]);
    }
}
