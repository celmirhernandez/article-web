@extends('portal._layouts.auth')

@section('auth-content')
    <p class="portal-eyebrow">Member Portal</p>
    <h1 class="portal-title">Welcome back</h1>
    <p class="portal-lead">Sign in to continue reading and manage your account.</p>

    <form action="{{ route('portal.auth.authenticate') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="portal-label" for="login-email">Email address</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="login-email"
                name="email" value="{{ old('email') }}" autocomplete="email" spellcheck="false" required autofocus>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="portal-label" for="login-password">Password</label>
            <input type="password" class="form-control @error('password') is-invalid @enderror" id="login-password"
                name="password" autocomplete="current-password" required>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" name="remember" value="1" id="login-remember"
                {{ old('remember') ? 'checked' : '' }}>
            <label class="form-check-label" for="login-remember">Remember me</label>
        </div>

        <button type="submit" class="portal-submit">
            Sign in
            <span aria-hidden="true">&rarr;</span>
        </button>
    </form>
@endsection

@section('auth-switch')
    New to {{ $website_name }}? <a href="{{ route('portal.auth.register') }}">Create an account</a>.
@endsection
