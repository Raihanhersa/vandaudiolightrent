@extends('layouts.user.app')
@section('title', 'Acara Kami')

@section('content')
<div class="hero">
    <div class="container">
        <div class="row justify-content-between">
            <div class="col-lg-6">
                <div class="intro-excerpt">
                    <h1>Acara Kami</h1>
                    <p class="mb-0">Portofolio acara yang pernah ditangani oleh Vand Audio Light Rent.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="untree_co-section">
    <div class="container">
        <form action="{{ route('acara') }}" method="GET" class="row g-2 mb-4 align-items-end">
            <div class="col-md-5">
                <label class="form-label text-black" for="cari">Cari acara</label>
                <input type="text" id="cari" name="cari" class="form-control"
                       value="{{ $cari }}" placeholder="Cari judul, lokasi, atau deskripsi...">
            </div>
            <div class="col-md-4">
                <label class="form-label text-black" for="jenis">Jenis acara</label>
                <select id="jenis" name="jenis" class="form-select">
                    <option value="">Semua jenis</option>
                    @foreach ($dataJenis as $jenis)
                        <option value="{{ $jenis->jenis_acara_id }}" {{ (string) $jenisDipilih === (string) $jenis->jenis_acara_id ? 'selected' : '' }}>
                            {{ $jenis->nama_jenis }} ({{ $jenis->jumlah }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
                @if ($cari || $jenisDipilih)
                    <a href="{{ route('acara') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>

        <div class="row">
            @forelse ($dataAcara as $item)
                @include('user.kartu-acara', ['item' => $item])
            @empty
                <div class="col-12">
                    <div class="alert alert-light text-center border mb-0">
                        Belum ada data acara yang sesuai.
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
