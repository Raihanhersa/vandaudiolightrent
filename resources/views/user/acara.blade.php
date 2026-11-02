@extends('layouts.user.app')
@section('title', 'Acara Kami')

@section('content')
@foreach ($dataAcara as $item)
<div class="col-md-6 col-lg-4 mb-4">
    <div class="card h-100 shadow-sm border-0">
        <div class="card-body">
            <span class="badge bg-dark mb-2">
                {{ $item->jenisAcara->nama_jenis ?? '-' }}
            </span>

            <h5 class="card-title text-black">
                {{ $item->judul_acara }}
            </h5>

            <p class="mb-1">
                <small>
                    {{ $item->lokasi }} &middot;
                    {{ date('d M Y', strtotime($item->tanggal_acara)) }}
                </small>
            </p>

            <p class="mb-3">
                <span class="badge bg-warning text-dark">
                    Layanan: {{ $item->layanan->nama_layanan ?? '-' }}
                </span>
            </p>

            <p class="card-text mb-0">
                {{ \Illuminate\Support\Str::limit($item->deskripsi, 90) }}
            </p>
        </div>
    </div>
</div>
@endforeach
@endsection
