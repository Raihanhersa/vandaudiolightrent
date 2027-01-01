<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use App\Models\Portofolio;
use App\Models\Rekening;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AcaraController extends Controller
{
    public function index(Request $request)
    {
        $cari = $request->cari;
        $jenisDipilih = $request->jenis;

        $data['dataJenis'] = DB::table('jenis_acara')
            ->leftJoin('portofolio', 'portofolio.jenis_acara_id', '=', 'jenis_acara.jenis_acara_id')
            ->select(
                'jenis_acara.jenis_acara_id',
                'jenis_acara.nama_jenis',
                DB::raw('COUNT(portofolio.portofolio_id) as jumlah')
            )
            ->groupBy('jenis_acara.jenis_acara_id', 'jenis_acara.nama_jenis')
            ->orderBy('jenis_acara.nama_jenis')
            ->get();

        $data['dataAcara'] = Portofolio::with(['jenisAcara', 'layanan', 'fotos'])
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

        $data['dataLayanan'] = Layanan::where('status', 'tersedia')
            ->orderBy('kategori')
            ->orderBy('harga_per_hari')
            ->get();

        $data['dataRekening'] = Rekening::where('status', 'aktif')
            ->orderBy('nama_bank')
            ->get();

        $data['cari'] = $cari;
        $data['jenisDipilih'] = $jenisDipilih;

        return view('user.acara', $data);
    }

    public function show(string $id)
    {
        $data['acara'] = Portofolio::with(['jenisAcara', 'layanan', 'fotos'])->findOrFail($id);
        $data['dataLayanan'] = Layanan::where('status', 'tersedia')
            ->orderBy('kategori')
            ->orderBy('harga_per_hari')
            ->get();
        $data['dataRekening'] = Rekening::where('status', 'aktif')
            ->orderBy('nama_bank')
            ->get();

        return view('user.acara-detail', $data);
    }
}
