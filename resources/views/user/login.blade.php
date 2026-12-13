@extends('layouts.user.app')
@section('title', 'Login')

@section('content')
<div class="untree_co-section">
  <div class="container">
    <div class="col-md-5 mx-auto border rounded p-4 bg-white">
      <h2 class="h3 mb-4 text-black text-center">Login</h2>

      @if ($errors->any())
        <div class="alert alert-danger">
          <ul class="mb-0">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form action="{{ route('login.proses') }}" method="POST">
        @csrf

        <div class="form-group mb-3">
          <label class="text-black" for="email">Email</label>
          <input type="email" id="email" name="email" class="form-control"
                 value="{{ old('email') }}" placeholder="nama@email.com"
                 autocomplete="email" autofocus>
        </div>

        <div class="form-group mb-2">
          <label class="text-black" for="password">Password</label>
          <input type="password" id="password" name="password" class="form-control"
                 autocomplete="current-password">
        </div>

        <div class="text-end mb-3">
          <a href="{{ route('lupa-password') }}">Lupa password?</a>
        </div>

        <div class="form-check mb-4">
          <input class="form-check-input" type="checkbox" name="remember" id="remember">
          <label class="form-check-label" for="remember">Ingat saya</label>
        </div>

        <button type="submit" class="btn btn-primary w-100">Login</button>

        <div class="text-center my-3 text-muted">atau</div>

        <a href="{{ route('redirect.google') }}" class="btn btn-secondary w-100">
          Login with Google
        </a>
      </form>

      <p class="text-center mt-3 mb-0">Belum punya akun?
        <a href="{{ route('register') }}">Register</a>
      </p>
    </div>
  </div>
</div>
@endsection
