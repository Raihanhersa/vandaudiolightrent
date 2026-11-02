<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Portofolio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AcaraController extends Controller
{
    public function index(Request $request)
    {
        $cari = $request->cari;
        $jenisDipilih = $request->jenis;

        // Query Builder: daftar jenis acara beserta jumlah acaranya (leftJoin)
        $data['dataJenis'] = DB::table('jenis_acara')
            ->leftJoin('portofolio', 'portofolio.jenis_acara_id', '=', 'jenis_acara.jenis_acara_id')
            ->select('jenis_acara.jenis_acara_id', 'jenis_acara.nama_jenis',
                     DB::raw('COUNT(portofolio.portofolio_id) as jumlah'))
            ->groupBy('jenis_acara.jenis_acara_id', 'jenis_acara.nama_jenis')
            ->orderBy('jenis_acara.nama_jenis')
            ->get();

        // Eloquent: daftar acara lengkap dengan relasinya
        $data['dataAcara'] = Portofolio::with(['jenisAcara', 'layanan'])
            ->when($jenisDipilih, function ($query) use ($jenisDipilih) {
                $query->where('jenis_acara_id', $jenisDipilih);
            })
            ->when($cari, function ($query) use ($cari) {
                $query->where(function ($q) use ($cari) {
                    $q->where('judul_acara', 'like', "%{$cari}%")
                      ->orWhere('lokasi', 'like', "%{$cari}%")
                      ->orWhere('deskripsi', 'like', "%{$cari}%");
                });
            })
            ->orderBy('tanggal_acara', 'desc')
            ->get();

        $data['cari'] = $cari;
        $data['jenisDipilih'] = $jenisDipilih;

        return view('user.acara', $data);
    }
}
