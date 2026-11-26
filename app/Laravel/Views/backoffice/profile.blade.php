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
                data-bs-target="#profileEditForm"
                aria-expanded="{{ $errors->hasAny(['name', 'username', 'email']) ? 'true' : 'false' }}"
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

        <div class="collapse mt-4 {{ $errors->hasAny(['name', 'username', 'email']) ? 'show' : '' }}" id="profileEditForm">
            <section class="card border shadow-sm" aria-labelledby="profile-edit-title">
                <div class="card-body p-4">
                    <h3 class="h5 font-header fw-semibold mb-1" id="profile-edit-title">Edit profile</h3>
                    <p class="text-muted small mb-4">Update the details for your administrator account.</p>

                    <form method="POST" action="">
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
                                <input type="email" id="email" name="email"
                                    value="{{ old('email', $user->email) }}"
                                    class="form-control @error('email') is-invalid @enderror" autocomplete="email" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex flex-wrap align-items-center gap-3 mt-4">
                            <button type="submit" class="btn btn-primary px-4">Save changes</button>
                            <a href="{{ route('backoffice.profile.index') }}"
                                class="btn btn-link text-decoration-none text-muted px-0">Cancel</a>
                        </div>
                    </form>
                </div>
            </section>
        </div>

        <section class="card border shadow-sm mt-4" aria-labelledby="profile-password-title">
            <div class="card-body p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div>
                    <h3 class="h6 font-header fw-semibold mb-1" id="profile-password-title">Password</h3>
                    <p class="text-muted small mb-0">Set a new password for your account.</p>
                </div>
                <button type="button" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2"
                    data-bs-toggle="modal" data-bs-target="#changePasswordConfirmModal">
                    <i class="bi bi-key" aria-hidden="true"></i>
                    <span>Change password</span>
                </button>
            </div>
        </section>
    </div>

    <div class="modal fade" id="changePasswordConfirmModal" tabindex="-1" aria-labelledby="changePasswordConfirmLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title h5" id="changePasswordConfirmLabel">Change password</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-0">Are you sure you want to change your password?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-link text-decoration-none text-muted px-0"
                        data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="confirmChangePassword">Continue</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="changePasswordModal" tabindex="-1" aria-labelledby="changePasswordLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content" method="POST" action="{{ route('backoffice.profile.password') }}">
                @csrf
                @method('PATCH')

                <div class="modal-header">
                    <h3 class="modal-title h5" id="changePasswordLabel">Set new password</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <p class="text-muted small">Enter a new password for your account.</p>

                    <div class="mb-3">
                        <label for="password" class="form-label small fw-semibold">New password</label>
                        <input type="password" id="password" name="password"
                            class="form-control @error('password') is-invalid @enderror" autocomplete="new-password"
                            minlength="8" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-0">
                        <label for="password_confirmation" class="form-label small fw-semibold">Confirm new
                            password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                            class="form-control @error('password_confirmation') is-invalid @enderror"
                            autocomplete="new-password" minlength="8" required>
                        @error('password_confirmation')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-link text-decoration-none text-muted px-0"
                        data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update password</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('backoffice-scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const confirmEl = document.getElementById('changePasswordConfirmModal');
            const formEl = document.getElementById('changePasswordModal');
            if (!confirmEl || !formEl) return;

            const confirmModal = bootstrap.Modal.getOrCreateInstance(confirmEl);
            const formModal = bootstrap.Modal.getOrCreateInstance(formEl);
            let proceed = false;

            document.getElementById('confirmChangePassword').addEventListener('click', () => {
                proceed = true;
                confirmModal.hide();
            });

            confirmEl.addEventListener('hidden.bs.modal', () => {
                if (!proceed) return;
                proceed = false;
                formModal.show();
            });

            @if ($errors->has('password') || $errors->has('password_confirmation'))
                formModal.show();
            @endif
        });
    </script>
@endsection
