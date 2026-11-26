@extends('backoffice._layouts.main')

@section('admin-content')
    <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4">
        <div>
            <p class="bo-eyebrow mb-1">Administration</p>
            <h2 class="h4 font-header fw-semibold mb-1">Edit administrator</h2>
            <p class="text-muted small mb-0">Update the account details for {{ $record->name ?: $record->username }}.</p>
        </div>
        <a href="{{ route('backoffice.admins.index') }}"
            class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-2">
            <i class="bi bi-arrow-left" aria-hidden="true"></i>
            <span>Back to administrators</span>
        </a>
    </div>

    <div class="row">
        <div class="col-12 col-xl-8">
            <div class="card border shadow-sm mb-4">
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('backoffice.admins.update', $record->id) }}">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label small fw-semibold">Name</label>
                            <input type="text" id="name" name="name" value="{{ old('name', $record->name) }}"
                                class="form-control @error('name') is-invalid @enderror" autocomplete="name" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="username" class="form-label small fw-semibold">Username</label>
                            <input type="text" id="username" name="username"
                                value="{{ old('username', $record->username) }}"
                                class="form-control @error('username') is-invalid @enderror" autocomplete="username"
                                required>
                            @error('username')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label small fw-semibold">Email address</label>
                            <input type="email" id="email" name="email" value="{{ old('email', $record->email) }}"
                                class="form-control @error('email') is-invalid @enderror" autocomplete="email" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex flex-wrap align-items-center gap-3">
                            <button type="submit" class="btn btn-primary px-4">Save changes</button>
                            <a href="{{ route('backoffice.admins.index') }}"
                                class="btn btn-link text-decoration-none text-muted px-0">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card border shadow-sm">
                <div class="card-body p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
                    <div>
                        <h3 class="h6 font-header fw-semibold mb-1">Password</h3>
                        <p class="text-muted small mb-0">Set a new password for this administrator.</p>
                    </div>
                    <button type="button" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2"
                        data-bs-toggle="modal" data-bs-target="#changePasswordConfirmModal">
                        <i class="bi bi-key" aria-hidden="true"></i>
                        <span>Change password</span>
                    </button>
                </div>
            </div>
        </div>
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
                    <p class="mb-0">
                        Are you sure you want to change the password for
                        <strong>{{ $record->name ?: $record->username }}</strong>?
                    </p>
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
            <form class="modal-content" method="POST" action="{{ route('backoffice.admins.password', $record->id) }}">
                @csrf
                @method('PATCH')

                <div class="modal-header">
                    <h3 class="modal-title h5" id="changePasswordLabel">Set new password</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <p class="text-muted small">Enter a new password for
                        {{ $record->name ?: $record->username }}.</p>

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
