@extends('backoffice._layouts.main')

@section('portal-content')
    @php
        $isArchived = $admin->trashed();
        $isSelf = (int) auth('admin')->id() === (int) $admin->id;
    @endphp

    <div class="cms-page">
        <header class="cms-head">
            <div>
                <p class="portal-eyebrow">People</p>
                <h1 class="cms-title">{{ $admin->name ?: $admin->email }}</h1>
                <p class="cms-lead">{{ $admin->email }} &middot; added
                    {{ $admin->created_at?->format('F j, Y') ?? '—' }}</p>
            </div>

            <div class="cms-actions">
                <a class="cms-btn" href="{{ route('backoffice.admins.index') }}">
                    <i class="bi bi-arrow-left" aria-hidden="true"></i>
                    Back to administrators
                </a>
            </div>
        </header>

        @if ($isArchived)
            <section class="cms-panel" aria-labelledby="administrator-archived-title">
                <h2 class="cms-panel__title" id="administrator-archived-title">Archived account</h2>
                <p class="cms-panel__lead">This administrator was archived on
                    {{ $admin->deleted_at?->format('F j, Y') ?? 'an unknown date' }} and cannot sign in. Restore the
                    account to let them access the admin portal again.</p>

                <div class="cms-form-grid">
                    <div class="cms-field">
                        <span class="cms-label">Full name</span>
                        <p class="mb-0">{{ $admin->name ?: '—' }}</p>
                    </div>
                    <div class="cms-field">
                        <span class="cms-label">Email address</span>
                        <p class="mb-0">{{ $admin->email }}</p>
                    </div>
                </div>

                <div class="cms-form-footer">
                    <form method="POST" action="{{ route('backoffice.admins.restore', $admin->id) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="cms-btn cms-btn--primary">
                            <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>
                            Restore administrator
                        </button>
                    </form>
                </div>
            </section>
        @else
            <section class="cms-panel" aria-labelledby="administrator-details-title">
                <h2 class="cms-panel__title" id="administrator-details-title">Account details</h2>
                <p class="cms-panel__lead">Update the name, email address, or password for this administrator.</p>

                <form method="POST" action="{{ route('backoffice.admins.update', $admin->id) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')

                    <div class="cms-form-grid">
                        <div class="cms-field">
                            <label for="administratorName">Full name</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror"
                                id="administratorName" name="name" value="{{ old('name', $admin->name) }}"
                                autocomplete="name" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="cms-field">
                            <label for="administratorEmail">Email address</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror"
                                id="administratorEmail" name="email" value="{{ old('email', $admin->email) }}"
                                autocomplete="email" spellcheck="false" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="cms-field">
                            <label for="administratorAvatar">Profile photo</label>
                            @if ($admin->avatar_url)
                                <div class="mb-2">
                                    <img src="{{ $admin->avatar_url }}" alt="{{ $admin->name ?: $admin->email }}"
                                        style="width:3rem;height:3rem;object-fit:cover;border-radius:50%;">
                                </div>
                            @endif
                            <input type="file" class="form-control @error('avatar') is-invalid @enderror"
                                id="administratorAvatar" name="avatar" accept="image/*">
                            @error('avatar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <p class="cms-hint">JPG, PNG, WebP or GIF. Leave blank to keep the current photo.</p>
                        </div>

                        <div class="cms-field">
                            <label for="administratorPassword">New password</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror"
                                id="administratorPassword" name="password" autocomplete="new-password" minlength="8">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <p class="cms-hint">Leave blank to keep the current password.</p>
                        </div>

                        <div class="cms-field">
                            <label for="administratorPasswordConfirmation">Confirm new password</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror"
                                id="administratorPasswordConfirmation" name="password_confirmation"
                                autocomplete="new-password" minlength="8">
                        </div>
                    </div>

                    <div class="cms-form-footer">
                        <button type="submit" class="cms-btn cms-btn--primary">
                            <i class="bi bi-check2" aria-hidden="true"></i>
                            Save changes
                        </button>
                        <a class="cms-btn" href="{{ route('backoffice.admins.index') }}">Cancel</a>
                    </div>
                </form>
            </section>

            <section class="cms-panel" aria-labelledby="administrator-status-title">
                <h2 class="cms-panel__title" id="administrator-status-title">Account status</h2>
                <p class="cms-panel__lead">Archiving removes this person's access to the admin portal. Their account is
                    kept and can be restored later.</p>

                <div class="d-flex flex-wrap align-items-center gap-3">
                    <span class="cms-badge cms-badge--published">Active</span>

                    @if ($isSelf)
                        <p class="cms-hint mb-0">You cannot archive the account you are signed in with.</p>
                    @else
                        <form method="POST" action="{{ route('backoffice.admins.destroy', $admin->id) }}"
                            onsubmit="return confirm('Archive this administrator? They will no longer be able to sign in.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="cms-btn cms-btn--danger">
                                <i class="bi bi-archive" aria-hidden="true"></i>
                                Archive administrator
                            </button>
                        </form>
                    @endif
                </div>
            </section>
        @endif
    </div>
@endsection

@section('portal-styles')
    @include('backoffice._components.cms-styles')
@endsection
