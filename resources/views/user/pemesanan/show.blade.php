@extends('layouts.user.app')
@section('title', 'Detail Pemesanan ' . $pemesanan->kode_pemesanan)

@section('content')
<div class="vr-page-hero">
  <div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
      <div>
        <span class="badge {{ $pemesanan->status_badge_class }} text-uppercase mb-2">
          Status: {{ $pemesanan->status }}
        </span>
        <h1>{{ $pemesanan->kode_pemesanan }}</h1>
        <p>{{ $pemesanan->nama_acara }} &middot; {{ $pemesanan->lokasi_acara }}</p>
      </div>
      <a href="{{ route('pemesanan.index') }}" class="btn btn-white-outline">
        <i class="fa fa-arrow-left me-1"></i> Kembali ke Pesanan Saya
      </a>
    </div>
  </div>
</div>

<div class="untree_co-section pt-5">
  <div class="container">
    <div class="vr-split-wrap">
      <div class="row g-0">
        <div class="col-lg-5 vr-split-left">
          <div class="vr-venue-card">
            <div>
              <div class="vr-venue-kicker">Jadwal Sewa</div>
              <div class="vr-venue-name">
                {{ $pemesanan->tanggal_mulai->format('d M Y') }} – {{ $pemesanan->tanggal_selesai->format('d M Y') }}
              </div>
              <div class="vr-venue-sub">Durasi {{ $pemesanan->durasi_hari }} hari &middot; {{ $pemesanan->lokasi_acara }}</div>
            </div>
            <i class="fa fa-calendar-check vr-venue-icon" aria-hidden="true"></i>
          </div>

          <div class="p-4">
            <h6 class="fw-bold text-uppercase small text-muted mb-3">Informasi Pemesan</h6>
            <dl class="row small mb-0">
              <dt class="col-5 text-muted">Nama</dt>
              <dd class="col-7 fw-semibold text-dark">{{ $pemesanan->user->name ?? '-' }}</dd>
              <dt class="col-5 text-muted">Email</dt>
              <dd class="col-7 text-dark">{{ $pemesanan->user->email ?? '-' }}</dd>
              <dt class="col-5 text-muted">No. Telepon</dt>
              <dd class="col-7 text-dark">{{ $pemesanan->no_telepon ?? '-' }}</dd>
              @if ($pemesanan->portofolio)
                <dt class="col-5 text-muted">Referensi</dt>
                <dd class="col-7">
                  <a href="{{ route('acara.show', $pemesanan->portofolio->portofolio_id) }}">
                    {{ $pemesanan->portofolio->judul_acara }}
                  </a>
                </dd>
              @endif
              @if ($pemesanan->catatan)
                <dt class="col-5 text-muted">Catatan</dt>
                <dd class="col-7 text-dark">{{ $pemesanan->catatan }}</dd>
              @endif
            </dl>

            @if ($pemesanan->rekening)
              <div class="mt-4 p-3 rounded border" style="background:#fffdf2;border-color:#f9bf29 !important">
                <div class="small fw-bold text-dark mb-1">
                  <i class="fa fa-university me-1"></i> Rekening Pembayaran
                </div>
                <div class="fw-bold" style="color:#14212f">{{ $pemesanan->rekening->nama_bank }}</div>
                <div class="fs-5 fw-bold" style="color:#14212f">{{ $pemesanan->rekening->nomor_rekening }}</div>
                <div class="small text-muted">a.n. {{ $pemesanan->rekening->atas_nama }}</div>
              </div>
            @endif
          </div>
        </div>

        <div class="col-lg-7 vr-split-right">
          <div class="vr-step-head mt-0">
            <span class="vr-step-num"><i class="fa fa-list" style="font-size:11px"></i></span>
            <span>Rincian Layanan Disewa</span>
          </div>

          <div class="table-responsive">
            <table class="table align-middle mb-0">
              <thead>
                <tr class="small text-muted">
                  <th>Layanan</th>
                  <th class="text-center">Jumlah</th>
                  <th class="text-end">Harga /hari</th>
                  <th class="text-end">Subtotal ({{ $pemesanan->durasi_hari }} hari)</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($pemesanan->details as $detail)
                  <tr>
                    <td>
                      <div class="fw-bold" style="color:#14212f">{{ $detail->layanan->nama_layanan ?? '-' }}</div>
                      <div class="small text-muted">{{ $detail->layanan->kategori ?? '' }}</div>
                    </td>
                    <td class="text-center">{{ $detail->jumlah }} unit</td>
                    <td class="text-end">Rp{{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                    <td class="text-end fw-bold" style="color:#14212f">
                      Rp{{ number_format($detail->subtotal, 0, ',', '.') }}
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>

          @if ($pemesanan->status === 'menunggu')
            <div class="mt-4 pt-3 border-top d-flex justify-content-end">
              <form action="{{ route('pemesanan.batal', $pemesanan->pemesanan_id) }}" method="POST"
                    onsubmit="return confirm('Yakin ingin membatalkan pemesanan ini?')">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-outline-danger btn-sm">
                  <i class="fa fa-times me-1"></i> Batalkan Pemesanan
                </button>
              </form>
            </div>
          @endif
        </div>
      </div>

      <div class="vr-summary-bar">
        <div>
          <div class="vr-summary-sub">Total Estimasi Sewa</div>
          <div class="vr-summary-total">Rp{{ number_format($pemesanan->total_harga, 0, ',', '.') }}</div>
        </div>
        <div class="vr-summary-sub">
          Kode Pesanan: <strong class="text-white">{{ $pemesanan->kode_pemesanan }}</strong>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
