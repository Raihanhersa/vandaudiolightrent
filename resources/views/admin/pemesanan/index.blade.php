@extends('layouts.admin.app')
@section('title', 'Kelola Pemesanan')

@section('content')
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Daftar pemesanan sewa</h5>
  </div>

  <div class="card-body pb-0">
    <form action="{{ route('admin.pemesanan.index') }}" method="GET" class="row g-2">
      <div class="col-md-6">
        <input type="text" name="cari" value="{{ $cari }}" class="form-control"
               placeholder="Cari kode, nama acara, lokasi, atau pemesan...">
      </div>
      <div class="col-md-3">
        <select name="status" class="form-select">
          <option value="">Semua status</option>
          @foreach (['menunggu', 'dikonfirmasi', 'selesai', 'dibatalkan'] as $st)
            <option value="{{ $st }}" {{ $status === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-3 d-flex gap-2">
        <button type="submit" class="btn btn-outline-primary w-100">Filter</button>
        @if ($cari || $status)
          <a href="{{ route('admin.pemesanan.index') }}" class="btn btn-outline-secondary">Reset</a>
        @endif
      </div>
    </form>
  </div>

  <div class="table-responsive text-nowrap mt-3">
    <table class="table">
      <thead>
        <tr>
          <th>Kode</th>
          <th>Pemesan</th>
          <th>Acara</th>
          <th>Tanggal Sewa</th>
          <th>Total</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody class="table-border-bottom-0">
        @forelse ($dataPemesanan as $item)
          <tr>
            <td><strong>{{ $item->kode_pemesanan }}</strong></td>
            <td>{{ $item->user->name ?? '-' }}</td>
            <td>
              {{ $item->nama_acara }}
              <div class="small text-body-secondary">{{ $item->lokasi_acara }}</div>
            </td>
            <td>
              {{ $item->tanggal_mulai->format('d M Y') }} – {{ $item->tanggal_selesai->format('d M Y') }}
              <div class="small text-body-secondary">{{ $item->durasi_hari }} hari</div>
            </td>
            <td><strong>Rp{{ number_format($item->total_harga, 0, ',', '.') }}</strong></td>
            <td>
              <span class="badge {{ $item->status_admin_badge_class }}">
                {{ ucfirst($item->status) }}
              </span>
            </td>
            <td>
              <a href="{{ route('admin.pemesanan.show', $item->pemesanan_id) }}"
                 class="btn btn-info btn-sm me-1">
                <i class="bx bx-show me-1"></i> Detail
              </a>
              <form action="{{ route('admin.pemesanan.destroy', $item->pemesanan_id) }}" method="POST"
                    class="d-inline" onsubmit="return confirm('Yakin ingin menghapus pemesanan ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">
                  <i class="bx bx-trash me-1"></i> Hapus
                </button>
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="7" class="text-center text-body-secondary py-4">Belum ada data pemesanan.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
