@extends('layouts.user.app')
@section('title', '403 Akses Ditolak')

@section('content')
<div class="untree_co-section">
  <div class="container text-center">
    <h1 class="display-1 text-black">403</h1>
    <h2 class="h3 mb-3 text-black">Akses ditolak</h2>
    <p class="mb-4">{{ $exception->getMessage() ?: 'Anda tidak memiliki akses ke halaman ini.' }}</p>
    <a href="{{ route('beranda') }}" class="btn btn-secondary">Kembali ke Home</a>
  </div>
</div>
@endsection
