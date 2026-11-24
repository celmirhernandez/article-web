@extends('portal._layouts.auth')

@section('auth-card-class', 'portal-card--wide')

@section('auth-content')
    <p class="portal-eyebrow">Member Portal</p>
    <h1 class="portal-title">Create your account</h1>
    <p class="portal-lead">Join {{ $website_name }} to save stories and receive the latest issues.</p>

    <form action="" method="POST">
        @csrf
        <div class="mb-3">
            <label class="portal-label" for="register-name">Full name</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" id="register-name" name="name"
                value="{{ old('name') }}" autocomplete="name" spellcheck="false" autofocus>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="portal-label" for="register-username">Username</label>
            <input type="text" class="form-control @error('username') is-invalid @enderror" id="register-username"
                name="username" value="{{ old('username') }}" autocomplete="username" spellcheck="false" autofocus>
            @error('username')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="portal-label" for="register-email">Email address</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="register-email"
                name="email" value="{{ old('email') }}" autocomplete="email" spellcheck="false">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="portal-label" for="register-password">Password</label>
            <input type="password" class="form-control @error('password') is-invalid @enderror" id="register-password"
                name="password" autocomplete="new-password">
            <p class="portal-hint">At least 8 characters.</p>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label class="portal-label" for="register-confirm-password">Confirm password</label>
            <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror"
                id="register-confirm-password" name="password_confirmation" autocomplete="new-password">
            @error('password_confirmation')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="portal-submit">
            Create account
            <span aria-hidden="true">&rarr;</span>
        </button>
    </form>
@endsection

@section('auth-switch')
    Already a member? <a href="{{ route('portal.auth.login') }}">Sign in</a>.
@endsection
