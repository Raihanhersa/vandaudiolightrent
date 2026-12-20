<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JenisAcara;
use App\Models\Layanan;
use App\Models\Portofolio;
use App\Models\PortofolioFoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PortofolioController extends Controller
{
    private const MAKS_FOTO = 6;

    public function index(Request $request)
    {
        $cari = $request->cari;

        $data['dataPortofolio'] = Portofolio::with(['jenisAcara', 'layanan', 'fotos'])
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

        $portofolio = Portofolio::create([
            'judul_acara'    => $request->judul_acara,
            'lokasi'         => $request->lokasi,
            'tanggal_acara'  => $request->tanggal_acara,
            'deskripsi'      => $request->deskripsi,
            'jenis_acara_id' => $request->jenis_acara_id,
            'layanan_id'     => $request->layanan_id,
        ]);

        $jumlah = $this->simpanFoto($request, $portofolio);

        $pesan = 'Penambahan Data Berhasil!';
        if ($jumlah > 0) {
            $pesan .= " {$jumlah} foto berhasil diunggah.";
        }

        return redirect()->route('admin.portofolio.index')->with('success', $pesan);
    }

    public function edit(string $id)
    {
        $data['dataPortofolio'] = Portofolio::with('fotos')->findOrFail($id);
        $data['dataJenis']      = JenisAcara::orderBy('nama_jenis')->get();
        $data['dataLayanan']    = Layanan::orderBy('nama_layanan')->get();

        return view('admin.portofolio.edit', $data);
    }

    public function update(Request $request, string $id)
    {
        $request->validate($this->aturan(), $this->pesan());

        $portofolio = Portofolio::with('fotos')->findOrFail($id);

        // Foto lama yang dicentang untuk dihapus
        $hapus = $portofolio->fotos->whereIn('foto_id', $request->input('hapus_foto', []));

        // Total foto setelah perubahan tidak boleh lebih dari batas
        $sisa = $portofolio->fotos->count() - $hapus->count();
        $baru = count($request->file('foto', []));

        if ($sisa + $baru > self::MAKS_FOTO) {
            return back()
                ->withErrors(['foto' => 'Total foto maksimal ' . self::MAKS_FOTO
                    . '. Saat ini tersisa ' . $sisa . ' foto.'])
                ->withInput();
        }

        $portofolio->judul_acara    = $request->judul_acara;
        $portofolio->lokasi         = $request->lokasi;
        $portofolio->tanggal_acara  = $request->tanggal_acara;
        $portofolio->deskripsi      = $request->deskripsi;
        $portofolio->jenis_acara_id = $request->jenis_acara_id;
        $portofolio->layanan_id     = $request->layanan_id;
        $portofolio->save();

        foreach ($hapus as $foto) {
            Storage::disk('public')->delete($foto->filename);
            $foto->delete();
        }

        $jumlah = $this->simpanFoto($request, $portofolio);

        $pesan = 'Perubahan Data Berhasil!';
        if ($jumlah > 0) {
            $pesan .= " {$jumlah} foto baru diunggah.";
        }

        return redirect()->route('admin.portofolio.index')->with('success', $pesan);
    }

    public function destroy(string $id)
    {
        $portofolio = Portofolio::with('fotos')->findOrFail($id);

        // Hapus file fisik dulu; barisnya ikut terhapus lewat cascade
        foreach ($portofolio->fotos as $foto) {
            Storage::disk('public')->delete($foto->filename);
        }

        $portofolio->delete();

        return redirect()->route('admin.portofolio.index')
            ->with('success', 'Hapus Data Berhasil!');
    }

    // Menyimpan banyak file satu per satu (pola referensi: foreach + isValid)
    private function simpanFoto(Request $request, Portofolio $portofolio): int
    {
        $jumlah = 0;

        if ($request->hasFile('foto')) {
            foreach ($request->file('foto') as $file) {
                if ($file->isValid()) {
                    $path = $file->store('portofolio', 'public');

                    PortofolioFoto::create([
                        'portofolio_id' => $portofolio->portofolio_id,
                        'filename'      => $path,
                    ]);

                    $jumlah++;
                }
            }
        }

        return $jumlah;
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
            'foto'           => 'nullable|array|max:' . self::MAKS_FOTO,
            'foto.*'         => 'image|mimes:jpg,jpeg,png,webp|max:2048',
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
            'foto.array'              => 'Format unggahan foto tidak valid.',
            'foto.max'                => 'Maksimal ' . self::MAKS_FOTO . ' foto sekali unggah.',
            'foto.*.image'            => 'Setiap file harus berupa gambar.',
            'foto.*.mimes'            => 'Format foto harus jpg, jpeg, png, atau webp.',
            'foto.*.max'              => 'Ukuran tiap foto maksimal 2 MB.',
            'foto.*.uploaded'         => 'Upload gagal. Ukuran file melebihi batas server.',
        ];
    }
}
