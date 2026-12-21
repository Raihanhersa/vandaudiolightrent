@extends('layouts.user.app')
@section('title', 'Atur Password')

@section('content')
<div class="untree_co-section">
  <div class="container">
    <div class="col-md-5 mx-auto border rounded p-4 bg-white">
      <h2 class="h3 mb-4 text-black text-center">Atur Password Baru</h2>

      <form action="{{ route('password.update') }}" method="POST">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div class="form-group mb-3">
          <label class="text-black" for="email">Email</label>
          <input type="email" id="email" name="email"
                 class="form-control @error('email') is-invalid @enderror"
                 value="{{ old('email', $email) }}" readonly>
          @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="form-group mb-3">
          <label class="text-black" for="password">Password baru</label>
          <input type="password" id="password" name="password"
                 class="form-control @error('password') is-invalid @enderror" autofocus>
          @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="form-group mb-4">
          <label class="text-black" for="password_confirmation">Konfirmasi password baru</label>
          <input type="password" id="password_confirmation" name="password_confirmation" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary w-100">Simpan Password</button>
      </form>
    </div>
  </div>
</div>
@endsection
