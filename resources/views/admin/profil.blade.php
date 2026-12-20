@extends('layouts.admin.app')
@section('title', 'Profil Saya')

@section('content')
<div class="card" style="max-width:560px">
  <div class="card-header">
    <h5 class="mb-0">Profil saya</h5>
  </div>

  <div class="card-body">
    <div class="d-flex align-items-center mb-4">
      <img src="{{ $user->foto_url }}" alt="Foto profil" class="rounded-circle me-3"
           style="width:96px;height:96px;object-fit:cover">
      <div>
        <h5 class="mb-0">{{ $user->name }}</h5>
        <small class="text-body-secondary">{{ $user->email }}</small><br>
        <span class="badge bg-label-primary">{{ ucfirst($user->role) }}</span>
      </div>
    </div>

    <form action="{{ route('profil.update') }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <div class="mb-6">
        <label class="form-label" for="profile_picture">Ganti foto profil</label>
        <input type="file" id="profile_picture" name="profile_picture" accept="image/*"
               class="form-control @error('profile_picture') is-invalid @enderror">
        @error('profile_picture')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <small class="text-body-secondary">JPG, PNG, atau GIF, maksimal 2 MB.</small>
      </div>

      <button type="submit" class="btn btn-primary">Simpan Foto</button>
    </form>

    @if ($user->profile_picture)
      <form action="{{ route('profil.destroy') }}" method="POST" class="mt-3"
            onsubmit="return confirm('Hapus foto profil?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-outline-danger">Hapus Foto</button>
      </form>
    @endif
  </div>
</div>
@endsection
