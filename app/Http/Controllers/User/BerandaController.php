<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Portofolio;

class BerandaController extends Controller
{
    public function index()
    {
        $data['portofolioTerbaru'] = Portofolio::with(['jenisAcara', 'layanan', 'fotos'])
            ->orderBy('tanggal_acara', 'desc')
            ->take(3)
            ->get();

        return view('user.home', $data);
    }
}
