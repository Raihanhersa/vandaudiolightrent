@extends('layouts.user.app')
@section('title', 'Register')

@section('content')
<div class="untree_co-section">
  <div class="container">
    <div class="col-md-5 mx-auto border rounded p-4 bg-white">
      <h2 class="h3 mb-4 text-black text-center">Register</h2>

      <form action="{{ route('register.proses') }}" method="POST">
        @csrf

        <div class="form-group mb-3">
          <label class="text-black" for="name">Name</label>
          <input type="text" id="name" name="name"
                 class="form-control @error('name') is-invalid @enderror"
                 value="{{ old('name') }}">
          @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="form-group mb-3">
          <label class="text-black" for="email">Email</label>
          <input type="email" id="email" name="email"
                 class="form-control @error('email') is-invalid @enderror"
                 value="{{ old('email') }}">
          @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="form-group mb-3">
          <label class="text-black" for="password">Password</label>
          <input type="password" id="password" name="password"
                 class="form-control @error('password') is-invalid @enderror">
          @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="form-group mb-4">
          <label class="text-black" for="password_confirmation">Confirm Password</label>
          <input type="password" id="password_confirmation" name="password_confirmation" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary w-100">Register</button>

        <div class="text-center my-3 text-muted">atau</div>

        <a href="{{ route('redirect.google') }}" class="btn btn-secondary w-100">
          Daftar dengan Google
        </a>
      </form>

      <p class="text-center mt-3 mb-0">Sudah punya akun? <a href="{{ route('login') }}">Login</a></p>
    </div>
  </div>
</div>
@endsection
