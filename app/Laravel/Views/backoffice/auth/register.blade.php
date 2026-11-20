@extends('backoffice._layouts.auth')

@section('auth-card-class', 'bo-auth__card--wide')

@section('auth-content')
    <form action="{{ route('backoffice.auth.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="bo-auth__label" for="register-name">Full name</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" id="register-name" name="name"
                value="{{ old('name') }}" autocomplete="name" spellcheck="false" required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="bo-auth__label" for="register-username">Username</label>
            <input type="text" class="form-control @error('username') is-invalid @enderror" id="register-username"
                name="username" value="{{ old('username') }}" autocomplete="username" spellcheck="false" required>
            @error('username')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="bo-auth__label" for="register-email">Email</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="register-email"
                name="email" value="{{ old('email') }}" autocomplete="email" spellcheck="false" required>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="bo-auth__label" for="register-password">Password</label>
            <input type="password" class="form-control @error('password') is-invalid @enderror" id="register-password"
                name="password" autocomplete="new-password" required>
            <p class="bo-auth__meta mt-1 mb-0">At least 8 characters.</p>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="bo-auth__label" for="register-confirm-password">Confirm password</label>
            <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror"
                id="register-confirm-password" name="password_confirmation" autocomplete="new-password" required>
            @error('password_confirmation')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" id="register-terms" required>
            <label class="form-check-label" for="register-terms">I agree to the terms and conditions.</label>
        </div>

        <button type="submit" class="bo-auth__submit">
            Create account
            <i class="bi bi-person-plus" aria-hidden="true"></i>
        </button>
    </form>
@endsection

@section('auth-switch')
    <p>Already have access? <a href="{{ route('backoffice.auth.login') }}">Sign in</a>.</p>
@endsection
