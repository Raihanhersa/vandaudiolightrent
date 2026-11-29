@extends('layouts.admin.app')
@section('title', 'Kelola Operator')

@section('content')
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Daftar operator</h5>
    <a href="{{ route('admin.operator.create') }}" class="btn btn-primary">
      <i class="icon-base bx bx-plus me-1"></i> Tambah operator
    </a>
  </div>

  {{-- PENCARIAN DAN FILTER --}}
  <div class="card-body pb-0">
    <form action="{{ route('admin.operator.index') }}" method="GET" class="row g-2 align-items-end">
      <div class="col-md-4">
        <label class="form-label" for="cari">Cari</label>
        <input type="text" name="cari" id="cari" value="{{ request('cari') }}"
               class="form-control" placeholder="Nama, email, atau telepon...">
      </div>

      <div class="col-md-3">
        <label class="form-label" for="spesialisasi">Spesialisasi</label>
        <select name="spesialisasi" id="spesialisasi" class="form-select">
          <option value="">Semua</option>
          @foreach (['Sound System', 'Videotron', 'Lighting', 'Semua'] as $s)
            <option value="{{ $s }}" {{ request('spesialisasi') == $s ? 'selected' : '' }}>{{ $s }}</option>
          @endforeach
        </select>
      </div>

      <div class="col-md-2">
        <label class="form-label" for="status">Status</label>
        <select name="status" id="status" class="form-select">
          <option value="">Semua</option>
          <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
          <option value="nonaktif" {{ request('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
        </select>
      </div>

      <div class="col-md-3">
        <button type="submit" class="btn btn-outline-primary">
          <i class="icon-base bx bx-search me-1"></i> Cari
        </button>
        <a href="{{ route('admin.operator.index') }}" class="btn btn-outline-secondary">Reset</a>
      </div>
    </form>

    @if (request()->filled('cari'))
      <p class="mt-3 mb-0 text-body-secondary">
        Hasil pencarian untuk "<strong>{{ request('cari') }}</strong>"
      </p>
    @endif
  </div>

  <div class="table-responsive text-nowrap mt-3">
    <table class="table">
      <thead>
        <tr>
          <th>No</th>
          <th>Nama operator</th>
          <th>Email</th>
          <th>No. telepon</th>
          <th>Spesialisasi</th>
          <th>Tgl bergabung</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody class="table-border-bottom-0">
        @forelse ($dataOperator as $item)
          <tr>
            <td>{{ ($dataOperator->currentPage() - 1) * $dataOperator->perPage() + $loop->iteration }}</td>
            <td>{{ $item->nama_operator }}</td>
            <td>{{ $item->email }}</td>
            <td>{{ $item->no_telepon }}</td>
            <td>{{ $item->spesialisasi }}</td>
            <td>{{ $item->tanggal_bergabung ? date('d M Y', strtotime($item->tanggal_bergabung)) : '-' }}</td>
            <td>
              @if ($item->status == 'aktif')
                <span class="badge bg-label-success me-1">Aktif</span>
              @else
                <span class="badge bg-label-danger me-1">Nonaktif</span>
              @endif
            </td>
            <td>
              <a href="{{ route('admin.operator.edit', $item->operator_id) }}" class="btn btn-info btn-sm me-1">
                <i class="icon-base bx bx-edit-alt me-1"></i> Edit
              </a>

              <form action="{{ route('admin.operator.destroy', $item->operator_id) }}" method="POST"
                    class="d-inline" onsubmit="return confirm('Yakin ingin menghapus operator ini?')">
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
            <td colspan="8" class="text-center text-body-secondary py-4">Tidak ada data operator yang sesuai.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="card-footer d-flex justify-content-between align-items-center flex-wrap gap-2">
    <small class="text-body-secondary">
      @if ($dataOperator->total() > 0)
        Menampilkan {{ $dataOperator->firstItem() }} sampai {{ $dataOperator->lastItem() }}
        dari {{ $dataOperator->total() }} data
      @endif
    </small>

    {{ $dataOperator->onEachSide(1)->links('pagination::bootstrap-5') }}
  </div>
</div>
@endsection
