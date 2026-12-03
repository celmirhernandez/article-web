@extends('backoffice._layouts.main')

@section('portal-content')
    <div class="cms-page">
        <header class="cms-head">
            <div>
                <p class="portal-eyebrow">People</p>
                <h1 class="cms-title">Create user</h1>
                <p class="cms-lead">Add a reader account for the public site. They can sign in with the email and
                    password you set here.</p>
            </div>

            <div class="cms-actions">
                <a class="cms-btn" href="{{ route('backoffice.users.index') }}">
                    <i class="bi bi-arrow-left" aria-hidden="true"></i>
                    Back to users
                </a>
            </div>
        </header>

        <section class="cms-panel" aria-labelledby="user-details-title">
            <h2 class="cms-panel__title" id="user-details-title">Account details</h2>
            <p class="cms-panel__lead">The email address must be unique across all reader accounts.</p>

            <form method="POST" action="{{ route('backoffice.users.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="cms-form-grid">
                    <div class="cms-field">
                        <label for="userName">Full name</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="userName"
                            name="name" value="{{ old('name') }}" autocomplete="name" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="cms-field">
                        <label for="userEmail">Email address</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="userEmail"
                            name="email" value="{{ old('email') }}" autocomplete="email" spellcheck="false" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="cms-field">
                        <label for="userAvatar">Profile photo</label>
                        <input type="file" class="form-control @error('avatar') is-invalid @enderror" id="userAvatar"
                            name="avatar" accept="image/*">
                        @error('avatar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <p class="cms-hint">JPG, PNG, WebP or GIF.</p>
                    </div>

                    <div class="cms-field">
                        <label for="userPassword">Password</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror"
                            id="userPassword" name="password" autocomplete="new-password" minlength="8" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <p class="cms-hint">Use at least 8 characters.</p>
                    </div>

                    <div class="cms-field">
                        <label for="userPasswordConfirmation">Confirm password</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror"
                            id="userPasswordConfirmation" name="password_confirmation" autocomplete="new-password"
                            minlength="8" required>
                    </div>
                </div>

                <div class="cms-form-footer">
                    <button type="submit" class="cms-btn cms-btn--primary">
                        <i class="bi bi-check2" aria-hidden="true"></i>
                        Create user
                    </button>
                    <a class="cms-btn" href="{{ route('backoffice.users.index') }}">Cancel</a>
                </div>
            </form>
        </section>
    </div>
@endsection

@section('portal-styles')
    @include('backoffice._components.cms-styles')
@endsection
