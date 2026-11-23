@extends('backoffice._layouts.auth')

@section('auth-content')
    <form action="{{ route('backoffice.auth.authenticate') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="bo-auth__label" for="login-email">Email</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="login-email" name="email"
                value="{{ old('email') }}" autocomplete="email" spellcheck="false" required autofocus>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="bo-auth__label" for="login-password">Password</label>
            <input type="password" class="form-control @error('password') is-invalid @enderror" id="login-password"
                name="password" autocomplete="current-password" required>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <div class="form-check mb-0">
                <input class="form-check-input" type="checkbox" name="remember" value="1" id="login-remember">
                <label class="form-check-label" for="login-remember">Remember me</label>
            </div>
        </div>

        <button type="submit" class="bo-auth__submit">
            Sign in
            <i class="bi bi-arrow-right" aria-hidden="true"></i>
        </button>
    </form>
@endsection

@section('auth-switch')
    <p>No administrator account? <a href="{{ route('backoffice.auth.register') }}">Register</a>.</p>
@endsection
