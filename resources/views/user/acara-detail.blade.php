@extends('layouts.user.app')
@section('title', $acara->judul_acara)

@section('content')
<div class="vr-page-hero">
  <div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
      <div>
        <span class="vr-badge-cat mb-2">{{ $acara->jenisAcara->nama_jenis ?? 'Acara' }}</span>
        <h1>{{ $acara->judul_acara }}</h1>
        <p>{{ $acara->lokasi }} &middot; {{ date('d M Y', strtotime($acara->tanggal_acara)) }}</p>
      </div>
      <a href="{{ route('acara') }}" class="btn btn-white-outline">
        <i class="fa fa-arrow-left me-1"></i> Kembali ke daftar acara
      </a>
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

    @include('user.partials.split-booking-panel', [
      'acara' => $acara,
      'dataLayanan' => $dataLayanan,
      'dataRekening' => $dataRekening,
      'isModal' => false,
    ])

    {{-- Galeri Dokumentasi --}}
    <div class="mt-5">
      <div class="d-flex align-items-center justify-content-between mb-3">
        <h2 class="h4 fw-bold mb-0" style="color:#14212f">
          Galeri Foto Acara ({{ $acara->fotos->count() }})
        </h2>
      </div>

      <div class="row">
        @forelse ($acara->fotos as $foto)
          <div class="col-6 col-md-4 mb-4">
            <a href="{{ $foto->url }}" target="_blank" class="d-block rounded overflow-hidden shadow-sm border">
              <img src="{{ $foto->url }}" alt="{{ $acara->judul_acara }}"
                   style="width:100%;height:220px;object-fit:cover;display:block">
            </a>
          </div>
        @empty
          <div class="col-12">
            <div class="alert alert-light border text-muted mb-0">
              Belum ada foto untuk acara ini.
            </div>
          </div>
        @endforelse
      </div>
    </div>

  </div>
</div>
@endsection

@push('scripts')
  <script src="{{ asset('assets-user/js/vand-acara.js') }}"></script>
@endpush
