@extends('backoffice._layouts.main')

@section('admin-content')
    @php
        $displayName = trim($user->name ?? '') ?: $user->username ?: $user->email;
        $nameParts = preg_split('/\s+/', trim($displayName)) ?: [];
        $initials = mb_strtoupper(mb_substr($nameParts[0] ?? '', 0, 1) . mb_substr($nameParts[1] ?? '', 0, 1));
    @endphp

    <div class="mx-auto" style="max-width: 60rem;">
        <header class="d-flex flex-wrap align-items-end justify-content-between gap-3 pb-4 mb-4 border-bottom">
            <div>
                <p class="bo-eyebrow mb-1">Account</p>
                <h2 class="h4 font-header fw-semibold mb-1">Account Details</h2>
                <p class="text-muted small mb-0">Review and update the details for your administrator account.</p>
            </div>
            <button class="btn btn-outline-primary btn-sm" type="button" data-bs-toggle="collapse"
                data-bs-target="#profileEditForm" aria-expanded="{{ $errors->any() ? 'true' : 'false' }}"
                aria-controls="profileEditForm">
                <i class="bi bi-pencil me-1" aria-hidden="true"></i>
                Edit profile
            </button>
        </header>

        <section class="card border shadow-sm" aria-labelledby="profile-details-title">
            <div class="d-flex align-items-center gap-3 p-4 border-bottom">
                <span class="bo-avatar" style="width: 3.4rem; height: 3.4rem; font-size: 1rem;"
                    aria-hidden="true">{{ $initials }}</span>
                <div class="overflow-hidden">
                    <h3 class="h5 font-header fw-semibold mb-1 text-truncate" id="profile-details-title">
                        {{ $displayName }}</h3>
                    <p class="text-muted small mb-0 text-truncate">{{ $user->email }}</p>
                </div>
            </div>

            <dl class="row g-0 mb-0">
                <div class="col-sm-6 px-4 py-3 border-bottom">
                    <dt class="small text-muted fw-normal mb-1">Full name</dt>
                    <dd class="mb-0 fw-semibold text-break">{{ $user->name ?: '—' }}</dd>
                </div>
                <div class="col-sm-6 px-4 py-3 border-bottom">
                    <dt class="small text-muted fw-normal mb-1">Username</dt>
                    <dd class="mb-0 fw-semibold text-break">{{ $user->username ?: '—' }}</dd>
                </div>
                <div class="col-sm-6 px-4 py-3 border-bottom">
                    <dt class="small text-muted fw-normal mb-1">Email address</dt>
                    <dd class="mb-0 fw-semibold text-break">{{ $user->email }}</dd>
                </div>
                <div class="col-sm-6 px-4 py-3 border-bottom">
                    <dt class="small text-muted fw-normal mb-1">Member since</dt>
                    <dd class="mb-0 fw-semibold text-break">
                        {{ $user->created_at?->format('F j, Y') ?? '—' }}
                    </dd>
                </div>
                <div class="col-sm-6 px-4 py-3">
                    <dt class="small text-muted fw-normal mb-1">Last updated</dt>
                    <dd class="mb-0 fw-semibold text-break">
                        {{ $user->updated_at?->format('F j, Y') ?? '—' }}
                    </dd>
                </div>
            </dl>
        </section>

        <div class="collapse mt-4 {{ $errors->any() ? 'show' : '' }}" id="profileEditForm">
            <section class="card border shadow-sm" aria-labelledby="profile-edit-title">
                <div class="card-body p-4">
                    <h3 class="h5 font-header fw-semibold mb-1" id="profile-edit-title">Edit profile</h3>
                    <p class="text-muted small mb-4">Leave the password fields blank to keep your current password.</p>

                    <form method="POST" action="{{ route('backoffice.profile.update') }}">
                        @csrf

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label small fw-semibold">Name</label>
                                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}"
                                    class="form-control @error('name') is-invalid @enderror" autocomplete="name" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="username" class="form-label small fw-semibold">Username</label>
                                <input type="text" id="username" name="username"
                                    value="{{ old('username', $user->username) }}"
                                    class="form-control @error('username') is-invalid @enderror" autocomplete="username"
                                    required>
                                @error('username')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="email" class="form-label small fw-semibold">Email address</label>
                                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}"
                                    class="form-control @error('email') is-invalid @enderror" autocomplete="email"
                                    required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <hr class="my-1">
                            </div>

                            <div class="col-md-6">
                                <label for="password" class="form-label small fw-semibold">New password</label>
                                <input type="password" id="password" name="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    autocomplete="new-password" minlength="8">
                                <div class="form-text">At least 8 characters.</div>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="password_confirmation" class="form-label small fw-semibold">Confirm new
                                    password</label>
                                <input type="password" id="password_confirmation" name="password_confirmation"
                                    class="form-control @error('password_confirmation') is-invalid @enderror"
                                    autocomplete="new-password" minlength="8">
                                @error('password_confirmation')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex flex-wrap align-items-center gap-3 mt-4">
                            <button type="submit" class="btn btn-primary px-4">Save changes</button>
                            <a href="{{ route('backoffice.profile') }}"
                                class="btn btn-link text-decoration-none text-muted px-0">Cancel</a>
                        </div>
                    </form>
                </div>
            </section>
        </div>
    </div>
@endsection
