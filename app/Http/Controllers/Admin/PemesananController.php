<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use Illuminate\Http\Request;

class PemesananController extends Controller
{
    public function index(Request $request)
    {
        $cari = $request->cari;
        $status = $request->status;

        $data['dataPemesanan'] = Pemesanan::with(['user', 'details.layanan'])
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($cari, function ($q) use ($cari) {
                $q->where(function ($sub) use ($cari) {
                    $sub->where('kode_pemesanan', 'like', "%{$cari}%")
                        ->orWhere('nama_acara', 'like', "%{$cari}%")
                        ->orWhere('lokasi_acara', 'like', "%{$cari}%")
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$cari}%"));
                });
            })
            ->orderByDesc('created_at')
            ->get();

        $data['cari'] = $cari;
        $data['status'] = $status;

        return view('admin.pemesanan.index', $data);
    }

    public function show(string $id)
    {
        $data['pemesanan'] = Pemesanan::with(['user', 'details.layanan', 'portofolio', 'rekening'])
            ->findOrFail($id);

        return view('admin.pemesanan.show', $data);
    }

    public function updateStatus(Request $request, string $id)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:menunggu,dikonfirmasi,selesai,dibatalkan'],
        ]);

        $pemesanan = Pemesanan::findOrFail($id);
        $pemesanan->update(['status' => $validated['status']]);

        return back()->with('success', "Status pemesanan {$pemesanan->kode_pemesanan} diperbarui menjadi " . ucfirst($validated['status']) . '.');
    }

    public function destroy(string $id)
    {
        $pemesanan = Pemesanan::findOrFail($id);
        $kode = $pemesanan->kode_pemesanan;
        $pemesanan->delete();

        return redirect()->route('admin.pemesanan.index')
            ->with('success', "Pemesanan {$kode} berhasil dihapus.");
    }
}
