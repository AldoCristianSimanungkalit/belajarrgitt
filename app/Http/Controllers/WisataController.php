<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rating;

class WisataController extends Controller
{
    // Data statis tetap sesuai milikmu (tidak ada perubahan pada link map)
    private $wisata = [
        [
            'id' => 1,
            'nama' => 'Efrata',
            'gambar' => 'efrata.jpg',
            'info' => 'Wisata Samosir',
            'deskripsi' => 'Air Terjun Efrata merupakan salah satu destinasi wisata keluarga yang menawarkan pemandangan yang indah...',
            'galery' => ['efrata.jpg', 'efrata2.jpg', 'efrata3.jpg'],
            'map' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3986.3032170319766!2d98.6427527!3d2.5368988!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3031d0eafe2bb9b1%3A0x4ac5b04fef0ccbe3!2sAir%20Terjun%20Efrata!5e0!3m2!1sid!2sid!4v1711780000000!5m2!1sid!2sid'
        ],
        [
            'id' => 2,
            'nama' => 'Sihotang',
            'gambar' => 'sihotang.jpg',
            'info' => 'Wisata Samosir',
            'deskripsi' => 'Wisata pegunungan sejuk',
            'galery' => ['sihotang.jpg'],
            'map' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3986.417088998188!2d98.7310808!3d2.5198137!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3031dbae58ba6751%3A0x7b481b23d0cda760!2sBukit%20Indah%20Sitalmak%20Talmak%20Sihotang!5e0!3m2!1sid!2sid!4v1711780000001!5m2!1sid!2sid'
        ],
        [
            'id' => 3,
            'nama' => 'Tele',
            'gambar' => 'tele.jpg',
            'info' => 'Wisata Samosir',
            'deskripsi' => 'Habitat orangutan',
            'galery' => ['tele.jpg'],
            'map' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3986.2238410290113!2d98.6376238!3d2.5520625!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3031d060f0e3180b%3A0xb561ba45f008aa18!2sMenara%20Pandang%20Tele!5e0!3m2!1sid!2sid!4v1711780000002!5m2!1sid!2sid'
        ],
    ];

    public function index()
    {
        $wisata = $this->wisata;

        // 🔥 Ambil rata-rata rating dari database tanpa mengubah struktur array asli
        foreach ($wisata as &$w) {
            $avg = Rating::where('wisata_id', $w['id'])->avg('rating');
            $w['avg_rating'] = $avg ? round($avg, 1) : 0;
        }

        return view('home', compact('wisata'));
    }

    public function show($id)
    {
        $data = collect($this->wisata)->firstWhere('id', $id);

        if (!$data) {
            abort(404);
        }

        // 🔥 Ambil rata-rata rating untuk halaman detail
        $avg = Rating::where('wisata_id', $id)->avg('rating');
        $data['avg_rating'] = $avg ? round($avg, 1) : 0;

        return view('detail', ['wisata' => $data]);
    }
}