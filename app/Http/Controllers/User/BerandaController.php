<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\JenisAcara;
use App\Models\Layanan;
use App\Models\Operator;
use App\Models\Portofolio;

class BerandaController extends Controller
{
    public function index()
    {
        $data['portofolioTerbaru'] = Portofolio::with(['jenisAcara', 'layanan', 'fotos'])
            ->orderBy('tanggal_acara', 'desc')
            ->take(3)
            ->get();

        $data['layananUnggulan'] = Layanan::where('status', 'tersedia')
            ->orderBy('harga_per_hari')
            ->take(3)
            ->get();

        $data['statistik'] = [
            'layanan'  => Layanan::where('status', 'tersedia')->count(),
            'acara'    => Portofolio::count(),
            'operator' => Operator::where('status', 'aktif')->count(),
            'jenis'    => JenisAcara::count(),
        ];

        $data['kategoriLayanan'] = [
            [
                'nama' => 'Sound System',
                'icon' => 'fa-volume-up',
                'desc' => 'Line array, subwoofer, mixer digital, dan mikrofon wireless untuk suara jernih di indoor maupun outdoor.',
            ],
            [
                'nama' => 'Videotron',
                'icon' => 'fa-tv',
                'desc' => 'Layar LED videotron beresolusi tinggi untuk backdrop panggung, konser, seminar, dan resepsi.',
            ],
            [
                'nama' => 'Lighting',
                'icon' => 'fa-lightbulb',
                'desc' => 'Moving head, par LED, beam, dan follow spot untuk menciptakan atmosfer panggung yang dramatis.',
            ],
            [
                'nama' => 'Paket Lengkap',
                'icon' => 'fa-sliders-h',
                'desc' => 'Kombinasi audio, visual, lighting, rigging, serta operator dalam satu paket sewa yang praktis.',
            ],
        ];

        return view('user.home', $data);
    }
}
