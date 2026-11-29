@extends('layouts.user.app')
@section('title', 'Lupa Password')

@section('content')
<div class="untree_co-section">
  <div class="container">
    <div class="col-md-5 mx-auto border rounded p-4 bg-white">
      <h2 class="h3 mb-2 text-black text-center">Lupa Password</h2>
      <p class="text-center mb-4">Masukkan email akun Anda dan password baru.</p>

      <form action="{{ route('lupa-password.proses') }}" method="POST">
        @csrf

        <div class="form-group mb-3">
          <label class="text-black" for="email">Email</label>
          <input type="email" id="email" name="email"
                 class="form-control @error('email') is-invalid @enderror"
                 value="{{ old('email') }}" autofocus>
          @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="form-group mb-3">
          <label class="text-black" for="password">Password baru</label>
          <input type="password" id="password" name="password"
                 class="form-control @error('password') is-invalid @enderror">
          @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="form-group mb-4">
          <label class="text-black" for="password_confirmation">Konfirmasi password baru</label>
          <input type="password" id="password_confirmation" name="password_confirmation" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary w-100">Reset Password</button>
      </form>

      <p class="text-center mt-3 mb-0"><a href="{{ route('login') }}">Kembali ke Login</a></p>
    </div>
  </div>
</div>
@endsection
