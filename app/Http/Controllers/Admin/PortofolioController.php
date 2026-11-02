<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JenisAcara;
use App\Models\Layanan;
use App\Models\Portofolio;
use Illuminate\Http\Request;

class PortofolioController extends Controller
{
     /**
     * Display a listing of the resource.
     */

    public function index(Request $request)
    {
        $cari = $request->cari;

        $data['dataPortofolio'] = Portofolio::with(['jenisAcara', 'layanan'])
            ->when($cari, function ($query) use ($cari) {
                $query->where(function ($q) use ($cari) {
                    $q->where('judul_acara', 'like', "%{$cari}%")
                      ->orWhere('lokasi', 'like', "%{$cari}%");
                });
            })
            ->orderBy('tanggal_acara', 'desc')
            ->get();

        $data['cari'] = $cari;

        return view('admin.portofolio.index', $data);
    }

    public function create()
    {
        $data['dataJenis']   = JenisAcara::orderBy('nama_jenis')->get();
        $data['dataLayanan'] = Layanan::orderBy('nama_layanan')->get();

        return view('admin.portofolio.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate($this->aturan(), $this->pesan());

        $data['judul_acara']    = $request->judul_acara;
        $data['lokasi']         = $request->lokasi;
        $data['tanggal_acara']  = $request->tanggal_acara;
        $data['deskripsi']      = $request->deskripsi;
        $data['jenis_acara_id'] = $request->jenis_acara_id;
        $data['layanan_id']     = $request->layanan_id;

        Portofolio::create($data);

        return redirect()->route('admin.portofolio.index')
            ->with('success', 'Penambahan Data Berhasil!');
    }

    public function edit(string $id)
    {
        $data['dataPortofolio'] = Portofolio::findOrFail($id);
        $data['dataJenis']      = JenisAcara::orderBy('nama_jenis')->get();
        $data['dataLayanan']    = Layanan::orderBy('nama_layanan')->get();

        return view('admin.portofolio.edit', $data);
    }

    public function update(Request $request, string $id)
    {
        $request->validate($this->aturan(), $this->pesan());

        $portofolio = Portofolio::findOrFail($id);
        $portofolio->judul_acara    = $request->judul_acara;
        $portofolio->lokasi         = $request->lokasi;
        $portofolio->tanggal_acara  = $request->tanggal_acara;
        $portofolio->deskripsi      = $request->deskripsi;
        $portofolio->jenis_acara_id = $request->jenis_acara_id;
        $portofolio->layanan_id     = $request->layanan_id;
        $portofolio->save();

        return redirect()->route('admin.portofolio.index')
            ->with('success', 'Perubahan Data Berhasil!');
    }

    public function destroy(string $id)
    {
        Portofolio::findOrFail($id)->delete();

        return redirect()->route('admin.portofolio.index')
            ->with('success', 'Hapus Data Berhasil!');
    }

    private function aturan(): array
    {
        return [
            'judul_acara'    => 'required|max:150',
            'lokasi'         => 'required|max:100',
            'tanggal_acara'  => 'required|date',
            'jenis_acara_id' => 'required|exists:jenis_acara,jenis_acara_id',
            'layanan_id'     => 'required|exists:layanan,layanan_id',
            'deskripsi'      => 'nullable',
        ];
    }

    private function pesan(): array
    {
        return [
            'judul_acara.required'    => 'Judul acara wajib diisi.',
            'judul_acara.max'         => 'Judul acara maksimal 150 karakter.',
            'lokasi.required'         => 'Lokasi wajib diisi.',
            'lokasi.max'              => 'Lokasi maksimal 100 karakter.',
            'tanggal_acara.required'  => 'Tanggal acara wajib diisi.',
            'tanggal_acara.date'      => 'Tanggal acara harus berupa tanggal.',
            'jenis_acara_id.required' => 'Jenis acara wajib dipilih.',
            'jenis_acara_id.exists'   => 'Jenis acara tidak valid.',
            'layanan_id.required'     => 'Layanan wajib dipilih.',
            'layanan_id.exists'       => 'Layanan tidak valid.',
        ];
    }
}
