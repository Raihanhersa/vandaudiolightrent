@extends('layouts.user.app')
@section('title', 'Profil Saya')

@section('content')
<div class="untree_co-section">
  <div class="container">
    <div class="col-md-5 mx-auto border rounded p-4 bg-white text-center">
      <h2 class="h3 mb-4 text-black">Profil Saya</h2>

      <img src="{{ $user->foto_url }}" alt="Foto profil" class="rounded-circle mb-3"
           style="width:150px;height:150px;object-fit:cover">
      <h5 class="text-black mb-0">{{ $user->name }}</h5>
      <p class="mb-4">{{ $user->email }}
        <span class="badge bg-warning text-dark">{{ ucfirst($user->role) }}</span>
      </p>

      <form action="{{ route('profil.update') }}" method="POST" enctype="multipart/form-data" class="text-start">
        @csrf
        @method('PUT')

        <label class="text-black" for="profile_picture">Ganti foto profil</label>
        <input type="file" id="profile_picture" name="profile_picture" accept="image/*"
               class="form-control @error('profile_picture') is-invalid @enderror">
        @error('profile_picture')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <small class="text-muted">JPG, PNG, atau GIF, maksimal 2 MB.</small>

        <button type="submit" class="btn btn-primary w-100 mt-3">Simpan Foto</button>
      </form>

      @if ($user->profile_picture)
        <form action="{{ route('profil.destroy') }}" method="POST" class="mt-2"
              onsubmit="return confirm('Hapus foto profil?')">
          @csrf
          @method('DELETE')
          <button type="submit" class="btn btn-outline-danger w-100">Hapus Foto</button>
        </form>
      @endif
    </div>
  </div>
</div>
@endsection
