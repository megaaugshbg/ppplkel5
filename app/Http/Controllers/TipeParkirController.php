<?php

namespace App\Http\Controllers;

class TipeParkirController extends Controller
{
    public function index()
    {
        $tipe = [
            [
                'kode' => 'normal',
                'nama' => 'Normal Parking',
                'deskripsi' => 'Slot parkir reguler yang bisa dipesan semua pengguna.',
                'fitur' => ['Semua pengguna', 'Pilih slot real-time', 'Check-in barcode'],
                'warna' => 'brand',
                'ikon' => 'M5 17h14M6 17l1.500-6h9L18 17M7 17v2m10-2v2M8 13h.01M16 13h.01',
            ],
            [
                'kode' => 'woman',
                'nama' => 'Woman Parking',
                'deskripsi' => 'Khusus perempuan, dekat pintu dan lift, terang, dan dipantau CCTV.',
                'fitur' => ['Dekat pintu & lift', 'Dipantau CCTV', 'Verifikasi profil'],
                'warna' => 'pink',
                'ikon' => 'M12 3a4 4 0 1 0 0 8 4 4 0 0 0 0-8Zm0 8v6m-3-3h6m-3 3v4',
            ],
            [
                'kode' => 'priority',
                'nama' => 'Priority Parking',
                'deskripsi' => 'Prioritas untuk penyandang disabilitas, lebih lebar dan paling dekat akses masuk.',
                'fitur' => ['Slot lebih lebar', 'Akses terdekat', 'Verifikasi kartu disabilitas'],
                'warna' => 'sky',
                'ikon' => 'M10 4a2 2 0 1 0 0 .01M10 8v5h5l3 6M10 13a5 5 0 1 0 5 6',
            ],
            [
                'kode' => 'ev',
                'nama' => 'EV Charging',
                'deskripsi' => 'Slot dengan stasiun pengisian daya untuk kendaraan listrik.',
                'fitur' => ['Pengisian daya', 'Cek ketersediaan charger', 'Parkir sambil charge'],
                'warna' => 'emerald',
                'ikon' => 'M13 2 4 14h7l-1 8 9-12h-7l1-8Z',
            ],
        ];

        return view('pilih-tipe', compact('tipe'));
    }
}
