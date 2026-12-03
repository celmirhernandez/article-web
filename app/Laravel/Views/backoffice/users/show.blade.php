@extends('backoffice._layouts.main')

@section('portal-content')
    @php
        $isArchived = $user->trashed();
    @endphp

    <div class="cms-page">
        <header class="cms-head">
            <div>
                <p class="portal-eyebrow">People</p>
                <h1 class="cms-title">{{ $user->name ?: $user->email }}</h1>
                <p class="cms-lead">{{ $user->email }} &middot; joined {{ $user->created_at?->format('F j, Y') ?? '—' }}</p>
            </div>

            <div class="cms-actions">
                <a class="cms-btn" href="{{ route('backoffice.users.index') }}">
                    <i class="bi bi-arrow-left" aria-hidden="true"></i>
                    Back to users
                </a>
            </div>
        </header>

        @if ($isArchived)
            <section class="cms-panel" aria-labelledby="user-archived-title">
                <h2 class="cms-panel__title" id="user-archived-title">Archived account</h2>
                <p class="cms-panel__lead">This user was archived on
                    {{ $user->deleted_at?->format('F j, Y') ?? 'an unknown date' }} and cannot sign in. Restore the
                    account to let them use the site again.</p>

                <div class="cms-form-grid">
                    <div class="cms-field">
                        <span class="cms-label">Full name</span>
                        <p class="mb-0">{{ $user->name ?: '—' }}</p>
                    </div>
                    <div class="cms-field">
                        <span class="cms-label">Email address</span>
                        <p class="mb-0">{{ $user->email }}</p>
                    </div>
                </div>

                <div class="cms-form-footer">
                    <form method="POST" action="{{ route('backoffice.users.restore', $user->id) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="cms-btn cms-btn--primary">
                            <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>
                            Restore user
                        </button>
                    </form>
                </div>
            </section>
        @else
            <section class="cms-panel" aria-labelledby="user-details-title">
                <h2 class="cms-panel__title" id="user-details-title">Account details</h2>
                <p class="cms-panel__lead">Update the name, email address, or password for this account.</p>

                <form method="POST" action="{{ route('backoffice.users.update', $user->id) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')

                    <div class="cms-form-grid">
                        <div class="cms-field">
                            <label for="userName">Full name</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="userName"
                                name="name" value="{{ old('name', $user->name) }}" autocomplete="name" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="cms-field">
                            <label for="userEmail">Email address</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="userEmail"
                                name="email" value="{{ old('email', $user->email) }}" autocomplete="email"
                                spellcheck="false" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="cms-field">
                            <label for="userAvatar">Profile photo</label>
                            @if ($user->avatar_url)
                                <div class="mb-2">
                                    <img src="{{ $user->avatar_url }}" alt="{{ $user->name ?: $user->email }}"
                                        style="width:3rem;height:3rem;object-fit:cover;border-radius:50%;">
                                </div>
                            @endif
                            <input type="file" class="form-control @error('avatar') is-invalid @enderror" id="userAvatar"
                                name="avatar" accept="image/*">
                            @error('avatar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <p class="cms-hint">JPG, PNG, WebP or GIF. Leave blank to keep the current photo.</p>
                        </div>

                        <div class="cms-field">
                            <label for="userPassword">New password</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror"
                                id="userPassword" name="password" autocomplete="new-password" minlength="8">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <p class="cms-hint">Leave blank to keep the current password.</p>
                        </div>

                        <div class="cms-field">
                            <label for="userPasswordConfirmation">Confirm new password</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror"
                                id="userPasswordConfirmation" name="password_confirmation" autocomplete="new-password"
                                minlength="8">
                        </div>
                    </div>

                    <div class="cms-form-footer">
                        <button type="submit" class="cms-btn cms-btn--primary">
                            <i class="bi bi-check2" aria-hidden="true"></i>
                            Save changes
                        </button>
                        <a class="cms-btn" href="{{ route('backoffice.users.index') }}">Cancel</a>
                    </div>
                </form>
            </section>

            <section class="cms-panel" aria-labelledby="user-status-title">
                <h2 class="cms-panel__title" id="user-status-title">Account status</h2>
                <p class="cms-panel__lead">Archiving prevents this user from signing in. Their account and history are
                    kept and can be restored later.</p>

                <div class="d-flex flex-wrap align-items-center gap-3">
                    <span class="cms-badge cms-badge--published">Active</span>

                    <form method="POST" action="{{ route('backoffice.users.destroy', $user->id) }}"
                        onsubmit="return confirm('Archive this user? They will no longer be able to sign in.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="cms-btn cms-btn--danger">
                            <i class="bi bi-archive" aria-hidden="true"></i>
                            Archive user
                        </button>
                    </form>
                </div>
            </section>
        @endif
    </div>
@endsection

@section('portal-styles')
    @include('backoffice._components.cms-styles')
@endsection
