@extends('layouts.admin.app')
@section('title', 'Kelola Portofolio')

@section('content')
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Daftar portofolio acara</h5>
    <a href="{{ route('admin.portofolio.create') }}" class="btn btn-primary">
      <i class="icon-base bx bx-plus me-1"></i> Tambah portofolio
    </a>
  </div>

  <div class="card-body pb-0">
    <form action="{{ route('admin.portofolio.index') }}" method="GET" class="d-flex gap-2">
      <input type="text" name="cari" value="{{ $cari }}" class="form-control"
             placeholder="Cari judul acara atau lokasi...">
      <button type="submit" class="btn btn-outline-primary">Cari</button>
    </form>
  </div>

  <div class="table-responsive text-nowrap mt-3">
    <table class="table">
      <thead>
        <tr>
          <th>No</th>
          <th>Foto</th>
          <th>Judul acara</th>
          <th>Jenis acara</th>
          <th>Layanan dipakai</th>
          <th>Lokasi</th>
          <th>Tanggal</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody class="table-border-bottom-0">
        @forelse ($dataPortofolio as $item)
          <tr>
            <td>{{ $loop->iteration }}</td>
            <td>
              @if ($item->fotos->count())
                <img src="{{ $item->cover_url }}" alt="" class="rounded"
                     style="width:56px;height:42px;object-fit:cover">
                <span class="badge bg-label-secondary">{{ $item->fotos->count() }}</span>
              @else
                <span class="text-body-secondary">-</span>
              @endif
            </td>
            <td>{{ $item->judul_acara }}</td>
            <td><span class="badge bg-label-primary">{{ $item->jenisAcara->nama_jenis ?? '-' }}</span></td>
            <td>{{ $item->layanan->nama_layanan ?? '-' }}</td>
            <td>{{ $item->lokasi }}</td>
            <td>{{ date('d M Y', strtotime($item->tanggal_acara)) }}</td>
            <td>
              <a href="{{ route('admin.portofolio.edit', $item->portofolio_id) }}"
                 class="btn btn-info btn-sm me-1">
                <i class="icon-base bx bx-edit-alt me-1"></i> Edit
              </a>

              <form action="{{ route('admin.portofolio.destroy', $item->portofolio_id) }}" method="POST"
                    class="d-inline" onsubmit="return confirm('Yakin ingin menghapus portofolio ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">
                  <i class="icon-base bx bx-trash me-1"></i> Hapus
                </button>
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="8" class="text-center text-body-secondary py-4">Belum ada data portofolio.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
