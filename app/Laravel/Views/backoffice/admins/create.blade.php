@extends('backoffice._layouts.main')

@section('portal-content')
    <div class="cms-page">
        <header class="cms-head">
            <div>
                <p class="portal-eyebrow">People</p>
                <h1 class="cms-title">Create administrator</h1>
                <p class="cms-lead">Add someone who can sign in to the admin portal. They get full access to site
                    content, settings, administrators, and users.</p>
            </div>

            <div class="cms-actions">
                <a class="cms-btn" href="{{ route('backoffice.admins.index') }}">
                    <i class="bi bi-arrow-left" aria-hidden="true"></i>
                    Back to administrators
                </a>
            </div>
        </header>

        <section class="cms-panel" aria-labelledby="administrator-details-title">
            <h2 class="cms-panel__title" id="administrator-details-title">Account details</h2>
            <p class="cms-panel__lead">The email address must be unique across all administrator accounts.</p>

            <form method="POST" action="{{ route('backoffice.admins.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="cms-form-grid">
                    <div class="cms-field">
                        <label for="administratorName">Full name</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror"
                            id="administratorName" name="name" value="{{ old('name') }}" autocomplete="name" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="cms-field">
                        <label for="administratorEmail">Email address</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror"
                            id="administratorEmail" name="email" value="{{ old('email') }}" autocomplete="email"
                            spellcheck="false" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="cms-field">
                        <label for="administratorAvatar">Profile photo</label>
                        <input type="file" class="form-control @error('avatar') is-invalid @enderror"
                            id="administratorAvatar" name="avatar" accept="image/*">
                        @error('avatar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <p class="cms-hint">JPG, PNG, WebP or GIF.</p>
                    </div>

                    <div class="cms-field">
                        <label for="administratorPassword">Password</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror"
                            id="administratorPassword" name="password" autocomplete="new-password" minlength="8"
                            required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <p class="cms-hint">Use at least 8 characters.</p>
                    </div>

                    <div class="cms-field">
                        <label for="administratorPasswordConfirmation">Confirm password</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror"
                            id="administratorPasswordConfirmation" name="password_confirmation"
                            autocomplete="new-password" minlength="8" required>
                    </div>
                </div>

                <div class="cms-form-footer">
                    <button type="submit" class="cms-btn cms-btn--primary">
                        <i class="bi bi-check2" aria-hidden="true"></i>
                        Create administrator
                    </button>
                    <a class="cms-btn" href="{{ route('backoffice.admins.index') }}">Cancel</a>
                </div>
            </form>
        </section>
    </div>
@endsection

@section('portal-styles')
    @include('backoffice._components.cms-styles')
@endsection
