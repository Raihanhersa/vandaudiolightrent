@extends('layouts.user.app')
@section('title', 'Pesanan Saya')

@section('content')
<div class="vr-page-hero">
  <div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
      <div>
        <h1>Pesanan Saya</h1>
        <p>Pantau status dan rincian pemesanan sewa sound, videotron, serta lighting Anda.</p>
      </div>
      <a href="{{ route('acara') }}" class="btn btn-secondary">
        <i class="fa fa-plus me-1"></i> Pesan Lagi
      </a>
    </div>
  </div>
</div>

<div class="untree_co-section pt-5">
  <div class="container">
    @forelse ($dataPemesanan as $pesanan)
      <div class="card border-0 shadow-sm mb-3 overflow-hidden" style="border-radius:14px">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2 py-3 px-4"
             style="background:#14212f;color:#ffffff">
          <div>
            <span class="fw-bold me-2" style="color:#f9bf29">{{ $pesanan->kode_pemesanan }}</span>
            <span class="small opacity-75">
              Dibuat {{ $pesanan->created_at?->format('d M Y, H:i') }}
            </span>
          </div>
          <span class="badge {{ $pesanan->status_badge_class }} text-uppercase">
            {{ $pesanan->status }}
          </span>
        </div>

        <div class="card-body px-4 py-3">
          <div class="row align-items-center g-3">
            <div class="col-md-5">
              <h5 class="fw-bold mb-1" style="color:#14212f">{{ $pesanan->nama_acara }}</h5>
              <div class="small text-muted">
                <i class="fa fa-map-marker-alt me-1"></i>{{ $pesanan->lokasi_acara }}
              </div>
              <div class="small text-muted mt-1">
                <i class="fa fa-calendar-alt me-1"></i>
                {{ $pesanan->tanggal_mulai->format('d M Y') }} – {{ $pesanan->tanggal_selesai->format('d M Y') }}
                ({{ $pesanan->durasi_hari }} hari)
              </div>
            </div>

            <div class="col-md-4">
              <div class="small text-muted mb-1">Layanan disewa:</div>
              <ul class="list-unstyled small mb-0">
                @foreach ($pesanan->details as $detail)
                  <li>
                    <strong>{{ $detail->layanan->nama_layanan ?? 'Layanan' }}</strong>
                    &times; {{ $detail->jumlah }} unit
                  </li>
                @endforeach
              </ul>
            </div>

            <div class="col-md-3 text-md-end">
              <div class="small text-muted">Total Estimasi</div>
              <div class="h5 fw-bold mb-2" style="color:#14212f">
                Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}
              </div>
              <a href="{{ route('pemesanan.show', $pesanan->pemesanan_id) }}" class="btn btn-primary btn-sm">
                Lihat Detail
              </a>
            </div>
          </div>
        </div>
      </div>
    @empty
      <div class="card border-0 shadow-sm p-5 text-center" style="border-radius:14px">
        <i class="fa fa-receipt fa-3x text-muted mb-3"></i>
        <h5 class="fw-bold" style="color:#14212f">Belum ada pemesanan</h5>
        <p class="text-muted mb-3">Pilih referensi acara dan paket layanan untuk membuat pemesanan pertama Anda.</p>
        <div>
          <a href="{{ route('acara') }}" class="btn btn-secondary">
            Lihat Acara &amp; Pesan Sewa
          </a>
        </div>
      </div>
    @endforelse
  </div>
</div>
@endsection
