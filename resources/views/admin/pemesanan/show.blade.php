@extends('layouts.admin.app')
@section('title', 'Detail Pemesanan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">{{ $pemesanan->kode_pemesanan }}</h4>
  <a href="{{ route('admin.pemesanan.index') }}" class="btn btn-outline-secondary btn-sm">
    <i class="bx bx-arrow-back me-1"></i> Kembali
  </a>
</div>

<div class="row g-4">
  <div class="col-lg-5">
    <div class="card mb-4">
      <div class="card-header">
        <h6 class="mb-0">Informasi Pemesanan</h6>
      </div>
      <div class="card-body">
        <dl class="row mb-0">
          <dt class="col-5 text-body-secondary">Pemesan</dt>
          <dd class="col-7">{{ $pemesanan->user->name ?? '-' }} ({{ $pemesanan->user->email ?? '-' }})</dd>
          <dt class="col-5 text-body-secondary">No. Telepon</dt>
          <dd class="col-7">{{ $pemesanan->no_telepon ?? '-' }}</dd>
          <dt class="col-5 text-body-secondary">Nama Acara</dt>
          <dd class="col-7">{{ $pemesanan->nama_acara }}</dd>
          <dt class="col-5 text-body-secondary">Lokasi</dt>
          <dd class="col-7">{{ $pemesanan->lokasi_acara }}</dd>
          <dt class="col-5 text-body-secondary">Tanggal</dt>
          <dd class="col-7">
            {{ $pemesanan->tanggal_mulai->format('d M Y') }} – {{ $pemesanan->tanggal_selesai->format('d M Y') }}
            ({{ $pemesanan->durasi_hari }} hari)
          </dd>
          <dt class="col-5 text-body-secondary">Rekening</dt>
          <dd class="col-7">
            @if ($pemesanan->rekening)
              {{ $pemesanan->rekening->nama_bank }} - {{ $pemesanan->rekening->nomor_rekening }} (a.n. {{ $pemesanan->rekening->atas_nama }})
            @else
              -
            @endif
          </dd>
          <dt class="col-5 text-body-secondary">Catatan</dt>
          <dd class="col-7">{{ $pemesanan->catatan ?? '-' }}</dd>
        </dl>
      </div>
    </div>

    <div class="card">
      <div class="card-header">
        <h6 class="mb-0">Perbarui Status</h6>
      </div>
      <div class="card-body">
        <form action="{{ route('admin.pemesanan.status', $pemesanan->pemesanan_id) }}" method="POST" class="d-flex gap-2">
          @csrf
          @method('PATCH')
          <select name="status" class="form-select">
            @foreach (['menunggu', 'dikonfirmasi', 'selesai', 'dibatalkan'] as $st)
              <option value="{{ $st }}" {{ $pemesanan->status === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
            @endforeach
          </select>
          <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
      </div>
    </div>
  </div>

  <div class="col-lg-7">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0">Rincian Layanan</h6>
        <span class="badge {{ $pemesanan->status_admin_badge_class }}">{{ ucfirst($pemesanan->status) }}</span>
      </div>
      <div class="table-responsive">
        <table class="table mb-0">
          <thead>
            <tr>
              <th>Layanan</th>
              <th class="text-center">Jumlah</th>
              <th class="text-end">Harga /hari</th>
              <th class="text-end">Subtotal</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($pemesanan->details as $detail)
              <tr>
                <td>
                  <strong>{{ $detail->layanan->nama_layanan ?? '-' }}</strong>
                  <div class="small text-body-secondary">{{ $detail->layanan->kategori ?? '' }}</div>
                </td>
                <td class="text-center">{{ $detail->jumlah }} unit</td>
                <td class="text-end">Rp{{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                <td class="text-end fw-semibold">Rp{{ number_format($detail->subtotal, 0, ',', '.') }}</td>
              </tr>
            @endforeach
          </tbody>
          <tfoot>
            <tr>
              <th colspan="3" class="text-end">Total ({{ $pemesanan->durasi_hari }} hari)</th>
              <th class="text-end text-primary fs-5">Rp{{ number_format($pemesanan->total_harga, 0, ',', '.') }}</th>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection
