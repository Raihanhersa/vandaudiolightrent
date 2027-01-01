<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use App\Models\Pemesanan;
use App\Models\PemesananDetail;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PemesananController extends Controller
{
    public function index()
    {
        $data['dataPemesanan'] = Pemesanan::with(['details.layanan', 'portofolio', 'rekening'])
            ->where('user_id', Auth::id())
            ->orderByDesc('created_at')
            ->get();

        return view('user.pemesanan.index', $data);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'portofolio_id'   => ['nullable', 'integer', 'exists:portofolio,portofolio_id'],
            'nama_acara'      => ['required', 'string', 'max:150'],
            'lokasi_acara'    => ['required', 'string', 'max:150'],
            'tanggal_mulai'   => ['required', 'date', 'after_or_equal:today'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'no_telepon'      => ['nullable', 'string', 'max:30'],
            'rekening_id'     => ['nullable', 'integer', 'exists:rekening,rekening_id'],
            'catatan'         => ['nullable', 'string', 'max:1000'],
            'items'           => ['required', 'array'],
            'items.*'         => ['nullable', 'integer', 'min:0'],
        ], [
            'nama_acara.required'           => 'Nama acara wajib diisi.',
            'lokasi_acara.required'         => 'Lokasi acara wajib diisi.',
            'tanggal_mulai.required'        => 'Tanggal mulai sewa wajib diisi.',
            'tanggal_mulai.after_or_equal'  => 'Tanggal mulai tidak boleh sebelum hari ini.',
            'tanggal_selesai.required'      => 'Tanggal selesai sewa wajib diisi.',
            'tanggal_selesai.after_or_equal'=> 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            'items.required'                => 'Pilih minimal 1 layanan untuk disewa.',
        ]);

        $itemsDipilih = collect($validated['items'])
            ->mapWithKeys(fn ($qty, $layananId) => [(int) $layananId => (int) $qty])
            ->filter(fn ($qty) => $qty > 0);

        if ($itemsDipilih->isEmpty()) {
            throw ValidationException::withMessages([
                'items' => 'Pilih minimal 1 layanan dengan jumlah minimal 1 unit.',
            ]);
        }

        $mulai = Carbon::parse($validated['tanggal_mulai'])->startOfDay();
        $selesai = Carbon::parse($validated['tanggal_selesai'])->startOfDay();
        $durasiHari = $mulai->diffInDays($selesai) + 1;

        $layananMap = Layanan::whereIn('layanan_id', $itemsDipilih->keys())
            ->where('status', 'tersedia')
            ->get()
            ->keyBy('layanan_id');

        if ($layananMap->count() !== $itemsDipilih->count()) {
            throw ValidationException::withMessages([
                'items' => 'Ada layanan yang dipilih tidak tersedia. Silakan muat ulang halaman.',
            ]);
        }

        foreach ($itemsDipilih as $layananId => $jumlah) {
            $layanan = $layananMap[$layananId];
            if ($jumlah > $layanan->stok) {
                throw ValidationException::withMessages([
                    'items' => "Jumlah untuk {$layanan->nama_layanan} melebihi stok tersedia ({$layanan->stok} unit).",
                ]);
            }
        }

        $pemesanan = DB::transaction(function () use ($validated, $itemsDipilih, $layananMap, $durasiHari) {
            $totalHarga = 0;

            $kode = 'VR-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));
            while (Pemesanan::where('kode_pemesanan', $kode)->exists()) {
                $kode = 'VR-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));
            }

            $pemesanan = Pemesanan::create([
                'kode_pemesanan'  => $kode,
                'user_id'         => Auth::id(),
                'portofolio_id'   => $validated['portofolio_id'] ?? null,
                'nama_acara'      => $validated['nama_acara'],
                'lokasi_acara'    => $validated['lokasi_acara'],
                'tanggal_mulai'   => $validated['tanggal_mulai'],
                'tanggal_selesai' => $validated['tanggal_selesai'],
                'durasi_hari'     => $durasiHari,
                'no_telepon'      => $validated['no_telepon'] ?? null,
                'catatan'         => $validated['catatan'] ?? null,
                'rekening_id'     => $validated['rekening_id'] ?? null,
                'total_harga'     => 0,
                'status'          => 'menunggu',
            ]);

            foreach ($itemsDipilih as $layananId => $jumlah) {
                $layanan = $layananMap[$layananId];
                $hargaSatuan = (float) $layanan->harga_per_hari;
                $subtotal = $hargaSatuan * $jumlah * $durasiHari;
                $totalHarga += $subtotal;

                PemesananDetail::create([
                    'pemesanan_id' => $pemesanan->pemesanan_id,
                    'layanan_id'   => $layananId,
                    'jumlah'       => $jumlah,
                    'harga_satuan' => $hargaSatuan,
                    'subtotal'     => $subtotal,
                ]);
            }

            $pemesanan->update(['total_harga' => $totalHarga]);

            return $pemesanan;
        });

        return redirect()
            ->route('pemesanan.show', $pemesanan->pemesanan_id)
            ->with('success', "Pemesanan {$pemesanan->kode_pemesanan} berhasil dibuat! Silakan lanjutkan konfirmasi pembayaran.");
    }

    public function show(string $id)
    {
        $pemesanan = Pemesanan::with(['details.layanan', 'portofolio.fotos', 'rekening', 'user'])
            ->findOrFail($id);

        if ($pemesanan->user_id !== Auth::id() && Auth::user()->role !== 'admin') {
            abort(403, 'Anda tidak memiliki akses ke pemesanan ini.');
        }

        return view('user.pemesanan.show', ['pemesanan' => $pemesanan]);
    }

    public function batal(string $id)
    {
        $pemesanan = Pemesanan::where('user_id', Auth::id())->findOrFail($id);

        if ($pemesanan->status !== 'menunggu') {
            return back()->with('error', 'Pemesanan yang sudah diproses tidak dapat dibatalkan.');
        }

        $pemesanan->update(['status' => 'dibatalkan']);

        return back()->with('success', "Pemesanan {$pemesanan->kode_pemesanan} berhasil dibatalkan.");
    }
}
