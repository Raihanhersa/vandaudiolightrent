@extends('layouts.user.app')
@section('title', $acara->judul_acara)

@section('content')
<div class="hero">
  <div class="container">
    <div class="row justify-content-between">
      <div class="col-lg-8">
        <div class="intro-excerpt">
          <h1>{{ $acara->judul_acara }}</h1>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="untree_co-section">
  <div class="container">

    <div class="mb-4">
      <span class="badge bg-dark">{{ $acara->jenisAcara->nama_jenis ?? '-' }}</span>
      <span class="badge bg-warning text-dark">Layanan: {{ $acara->layanan->nama_layanan ?? '-' }}</span>
      <p class="mt-2 mb-1">{{ $acara->lokasi }} &middot; {{ date('d M Y', strtotime($acara->tanggal_acara)) }}</p>
      <p>{{ $acara->deskripsi }}</p>
    </div>

    <h2 class="h4 text-black mb-3">Galeri foto ({{ $acara->fotos->count() }})</h2>

    <div class="row">
      @forelse ($acara->fotos as $foto)
        <div class="col-6 col-md-4 mb-4">
          <a href="{{ $foto->url }}" target="_blank">
            <img src="{{ $foto->url }}" alt="{{ $acara->judul_acara }}" class="img-fluid rounded shadow-sm"
                 style="width:100%;height:220px;object-fit:cover">
          </a>
        </div>
      @empty
        <div class="col-12">
          <p class="text-muted">Belum ada foto untuk acara ini.</p>
        </div>
      @endforelse
    </div>

    <a href="{{ route('acara') }}" class="btn btn-secondary mt-3">Kembali ke daftar acara</a>
  </div>
</div>
@endsection
