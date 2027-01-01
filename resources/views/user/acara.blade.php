@extends('layouts.user.app')
@section('title', 'Acara & Pemesanan Sewa')

@section('content')
<div class="vr-page-hero">
  <div class="container">
    <div class="row align-items-center justify-content-between g-3">
      <div class="col-lg-8">
        <h1>Acara &amp; Pemesanan Sewa</h1>
        <p>Jelajahi portofolio acara kami, pilih tanggal dan paket layanan, lalu hitung estimasi sewa secara langsung.</p>
      </div>
      @auth
        <div class="col-lg-auto">
          <a href="{{ route('pemesanan.index') }}" class="btn btn-secondary">
            <i class="fa fa-receipt me-1"></i> Pesanan Saya
          </a>
        </div>
      @endauth
    </div>
  </div>
</div>

<div class="untree_co-section pt-5">
  <div class="container">

    @if ($errors->any())
      <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
        <strong>Gagal membuat pemesanan:</strong>
        <ul class="mb-0 mt-1">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    @endif

    {{-- Filter & Search Bar --}}
    <div class="vr-filter-card mb-4">
      <form action="{{ route('acara') }}" method="GET" class="row g-2 align-items-center">
        @if ($jenisDipilih)
          <input type="hidden" name="jenis" value="{{ $jenisDipilih }}">
        @endif
        <div class="col-md-8 col-lg-9">
          <div class="input-group">
            <span class="input-group-text bg-white border-end-0">
              <i class="fa fa-search text-muted"></i>
            </span>
            <input type="text" name="cari" class="form-control border-start-0"
                   value="{{ $cari }}" placeholder="Cari judul acara, lokasi, atau deskripsi...">
          </div>
        </div>
        <div class="col-md-4 col-lg-3 d-flex gap-2">
          <button type="submit" class="btn btn-primary w-100">Cari Acara</button>
          @if ($cari || $jenisDipilih)
            <a href="{{ route('acara') }}" class="btn btn-outline-secondary">Reset</a>
          @endif
        </div>
      </form>

      <div class="d-flex flex-wrap gap-2 mt-3">
        <a href="{{ route('acara', $cari ? ['cari' => $cari] : []) }}"
           class="vr-filter-chip {{ empty($jenisDipilih) ? 'active' : '' }}">
          Semua
          <span class="vr-chip-count">{{ $dataJenis->sum('jumlah') }}</span>
        </a>
        @foreach ($dataJenis as $jenis)
          <a href="{{ route('acara', array_filter(['jenis' => $jenis->jenis_acara_id, 'cari' => $cari])) }}"
             class="vr-filter-chip {{ (string) $jenisDipilih === (string) $jenis->jenis_acara_id ? 'active' : '' }}">
            {{ $jenis->nama_jenis }}
            <span class="vr-chip-count">{{ $jenis->jumlah }}</span>
          </a>
        @endforeach
      </div>
    </div>

    {{-- 4-Column Navy & Gold Card Grid --}}
    <div class="row">
      @forelse ($dataAcara as $item)
        @include('user.kartu-acara', [
          'item' => $item,
          'colClass' => 'col-sm-6 col-lg-4 col-xl-3 mb-4',
          'useModal' => true,
        ])
      @empty
        <div class="col-12">
          <div class="alert alert-light text-center border py-5 mb-0">
            <i class="fa fa-calendar-times fa-2x text-muted mb-2 d-block"></i>
            Belum ada data acara yang sesuai dengan pencarian Anda.
          </div>
        </div>
      @endforelse
    </div>

  </div>
</div>

{{-- Split Booking Modals --}}
@foreach ($dataAcara as $item)
  <div class="modal fade vr-modal" id="modalAcara-{{ $item->portofolio_id }}" tabindex="-1"
       aria-labelledby="modalAcaraLabel-{{ $item->portofolio_id }}" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-body p-0">
          @include('user.partials.split-booking-panel', [
            'acara' => $item,
            'dataLayanan' => $dataLayanan,
            'dataRekening' => $dataRekening,
            'isModal' => true,
          ])
        </div>
      </div>
    </div>
  </div>
@endforeach
@endsection

@push('scripts')
  <script src="{{ asset('assets-user/js/vand-acara.js') }}"></script>
@endpush
