@extends('layouts.auth')

@section('title', 'Login - SISDAK')

@section('content')
<div class="card shadow-sm" style="width: 400px;">
  <div class="card-body">
    <h4 class="text-center mb-4">SISDAK</h4>

    @if($errors->any())
      <div class="alert alert-danger text-center">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('login.post') }}">
      @csrf
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
          <input type="checkbox" name="remember"> <small>Ingat saya</small>
        </div>
        <a href="#" class="small">Lupa Password?</a>
      </div>
      <button type="submit" class="btn btn-primary w-100">Login</button>
    </form>
  </div>
</div>
@endsection
