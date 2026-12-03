@extends('portal._layouts.main')

@section('portal-content')
    @php
        $displayName = trim($user->name ?? '') ?: $user->email;
        $nameParts = preg_split('/\s+/', trim($displayName)) ?: [];
        $initials = mb_strtoupper(mb_substr($nameParts[0] ?? '', 0, 1) . mb_substr($nameParts[1] ?? '', 0, 1));
    @endphp

    <div class="portal-profile">
        <header class="portal-profile__head">
            <div>
                <p class="portal-eyebrow">Profile</p>
                <h1 class="portal-profile__title">Account Details</h1>
                <p class="portal-profile__lead">Review and update your account details.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <button class="portal-profile__edit" type="button" data-bs-toggle="collapse" data-bs-target="#profileEditForm"
                    aria-expanded="{{ $errors->hasAny(['name', 'email', 'avatar']) ? 'true' : 'false' }}"
                    aria-controls="profileEditForm">
                    <i class="bi bi-pencil" aria-hidden="true"></i>
                    Edit profile
                </button>
                <button class="portal-profile__edit" type="button" data-bs-toggle="modal"
                    data-bs-target="#passwordWarningModal" id="passwordChangeButton">
                    <i class="bi bi-shield-lock" aria-hidden="true"></i>
                    Change password
                </button>
            </div>
        </header>

        <section class="portal-panel portal-profile__details" aria-labelledby="profile-details-title">
            <div class="portal-profile__identity">
                @if ($user->avatar_url)
                    <img class="portal-profile__avatar portal-profile__avatar--image" src="{{ $user->avatar_url }}"
                        alt="{{ $displayName }}">
                @else
                    <span class="portal-profile__avatar" aria-hidden="true">{{ $initials }}</span>
                @endif
                <div class="overflow-hidden">
                    <h2 class="portal-profile__name" id="profile-details-title">{{ $displayName }}</h2>
                    <p class="portal-profile__email">{{ $user->email }}</p>
                </div>
            </div>

            <dl class="portal-profile__list">
                <div class="portal-profile__row">
                    <dt>Full name</dt>
                    <dd>{{ $user->name ?: '—' }}</dd>
                </div>
                <div class="portal-profile__row">
                    <dt>Account type</dt>
                    <dd>Reader</dd>
                </div>
                <div class="portal-profile__row">
                    <dt>Email address</dt>
                    <dd>{{ $user->email }}</dd>
                </div>
                <div class="portal-profile__row">
                    <dt>Member since</dt>
                    <dd>{{ $user->created_at?->format('F j, Y') ?? '—' }}</dd>
                </div>
                <div class="portal-profile__row">
                    <dt>Last updated</dt>
                    <dd>{{ $user->updated_at?->format('F j, Y') ?? '—' }}</dd>
                </div>
            </dl>
        </section>

        <div class="collapse portal-profile__edit-collapse {{ $errors->hasAny(['name', 'email', 'avatar']) ? 'show' : '' }}"
            id="profileEditForm">
            <section class="portal-panel" aria-labelledby="profile-edit-title">
                <h2 class="portal-panel__title" id="profile-edit-title">Edit profile</h2>
                <p class="portal-panel__lead">Update your account details below.</p>

                <form method="POST" action="" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="portal-label" for="profile-name">Full name</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="profile-name"
                                name="name" value="{{ old('name', $user->name) }}" autocomplete="name" spellcheck="false"
                                required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="portal-label" for="profile-email">Email address</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror"
                                id="profile-email" name="email" value="{{ old('email', $user->email) }}"
                                autocomplete="email" spellcheck="false" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label class="portal-label" for="profile-avatar">Profile photo</label>
                            <input type="file" class="form-control @error('avatar') is-invalid @enderror"
                                id="profile-avatar" name="avatar" accept="image/*">
                            @error('avatar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <p class="portal-profile__hint">JPG, PNG, WebP or GIF, up to 2 MB.</p>
                        </div>

                    </div>

                    <div class="portal-profile__actions">
                        <button type="submit" class="portal-profile__save">Save changes</button>
                        <a href="{{ route('portal.profile.index') }}" class="portal-profile__cancel">Cancel</a>
                    </div>
                </form>
            </section>
        </div>

        <div class="modal fade portal-modal" id="passwordWarningModal" tabindex="-1" aria-labelledby="passwordWarningTitle"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2 class="modal-title" id="passwordWarningTitle">Change your password?</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="portal-alert portal-alert--danger mb-0">
                            <i class="bi bi-exclamation-triangle" aria-hidden="true"></i>
                            <div>Your current password will stop working once you save a new one. Make sure you
                                remember it before continuing.</div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="portal-profile__cancel" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="portal-profile__save" id="passwordWarningContinue">Continue</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade portal-modal" id="passwordModal" tabindex="-1" aria-labelledby="passwordModalTitle"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <form method="POST" action="{{ route('portal.profile.password.update') }}">
                        @csrf
                        @method('PATCH')

                        <div class="modal-header">
                            <h2 class="modal-title" id="passwordModalTitle">Change password</h2>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="portal-label" for="password-current">Current password</label>
                                <input type="password"
                                    class="form-control @error('current_password') is-invalid @enderror"
                                    id="password-current" name="current_password" autocomplete="current-password"
                                    required>
                                @error('current_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="portal-label" for="password-new">New password</label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror"
                                    id="password-new" name="password" autocomplete="new-password" minlength="8"
                                    required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-0">
                                <label class="portal-label" for="password-confirmation">Confirm new password</label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror"
                                    id="password-confirmation" name="password_confirmation" autocomplete="new-password"
                                    minlength="8" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="portal-profile__cancel" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="portal-profile__save">Update password</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('portal-styles')
    <style>
        .portal-profile {
            max-width: 60rem;
            margin: 0 auto;
        }

        .portal-profile__head {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            justify-content: space-between;
            gap: 1rem 2rem;
            padding-bottom: clamp(1.5rem, 3vw, 2.25rem);
            margin-bottom: clamp(2rem, 4vw, 2.5rem);
            border-bottom: 1px solid var(--portal-line);
        }

        .portal-profile__title {
            margin: 0 0 0.55rem;
            color: var(--portal-ink);
            font-family: "Playfair Display SC", serif;
            font-size: clamp(1.9rem, 4vw, 3rem);
            font-weight: 700;
            line-height: 1.1;
            letter-spacing: -0.01em;
        }

        .portal-profile__lead {
            margin: 0;
            color: var(--portal-muted);
            font-size: 0.94rem;
            line-height: 1.6;
        }

        .portal-profile__edit {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.6rem 1.05rem;
            border: 1px solid var(--portal-navy);
            border-radius: 2px;
            background-color: transparent;
            color: var(--portal-navy);
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        .portal-profile__edit:hover {
            background-color: var(--portal-navy);
            color: #FFFFFF;
        }

        .portal-panel {
            padding: clamp(1.4rem, 3vw, 2rem);
            border: 1px solid var(--portal-line);
            border-top: 3px solid var(--portal-gold);
            border-radius: 2px;
            background-color: var(--portal-paper);
            box-shadow: 0 1px 2px rgba(34, 34, 34, 0.04), 0 12px 32px rgba(34, 34, 34, 0.05);
        }

        .portal-panel__title {
            margin: 0 0 0.4rem;
            color: var(--portal-ink);
            font-family: "Playfair Display", serif;
            font-size: 1.3rem;
            font-weight: 600;
            line-height: 1.2;
        }

        .portal-panel__lead {
            margin: 0 0 1.5rem;
            color: var(--portal-muted);
            font-size: 0.86rem;
            line-height: 1.6;
        }

        .portal-profile__identity {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding-bottom: 1.4rem;
            border-bottom: 1px solid var(--portal-line);
        }

        .portal-profile__avatar {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 3.4rem;
            height: 3.4rem;
            border-radius: 50%;
            background-color: var(--portal-navy);
            color: #FFFFFF;
            font-size: 1rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            flex-shrink: 0;
        }

        .portal-profile__avatar--image {
            object-fit: cover;
        }

        .portal-profile__hint {
            margin: 0.5rem 0 0;
            color: var(--portal-muted);
            font-size: 0.78rem;
        }

        .portal-profile__name {
            margin: 0;
            color: var(--portal-ink);
            font-family: "Playfair Display", serif;
            font-size: 1.3rem;
            font-weight: 600;
            line-height: 1.2;
        }

        .portal-profile__email {
            margin: 0.2rem 0 0;
            color: var(--portal-muted);
            font-size: 0.86rem;
            word-break: break-word;
        }

        .portal-profile__list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0 1.75rem;
            margin: 0;
        }

        .portal-profile__row {
            padding: 1rem 0;
            border-bottom: 1px solid var(--portal-line);
        }

        .portal-profile__row dt {
            margin: 0 0 0.3rem;
            color: var(--portal-muted);
            font-size: 0.64rem;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
        }

        .portal-profile__row dd {
            margin: 0;
            color: var(--portal-ink);
            font-size: 0.95rem;
            font-weight: 600;
            word-break: break-word;
        }

        .portal-profile__row:nth-last-child(-n + 2) {
            border-bottom: 0;
        }

        .portal-profile__edit-collapse {
            margin-top: 1.5rem;
        }

        .portal-profile .form-control {
            padding: 0.75rem 0.9rem;
            border: 1px solid #ded9c9;
            border-radius: 2px;
            background-color: #FFFFFF;
            color: #1f2937;
            font-size: 0.95rem;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .portal-profile .form-control:hover {
            border-color: var(--portal-lavender);
        }

        .portal-profile .form-control:focus {
            border-color: var(--portal-violet);
            box-shadow: 0 0 0 3px rgba(96, 97, 182, 0.15);
            outline: none;
        }

        .portal-profile .form-control.is-invalid {
            border-color: #C0392B;
        }

        .portal-profile .form-control.is-invalid:focus {
            box-shadow: 0 0 0 3px rgba(192, 57, 43, 0.12);
        }

        .portal-profile__actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 1rem;
            margin-top: 1.75rem;
        }

        .portal-profile__save {
            padding: 0.8rem 1.5rem;
            border: 1px solid var(--portal-navy);
            border-radius: 2px;
            background-color: var(--portal-navy);
            color: #FFFFFF;
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            transition: background-color 0.2s ease, border-color 0.2s ease;
        }

        .portal-profile__save:hover {
            border-color: var(--portal-violet);
            background-color: var(--portal-violet);
            color: #FFFFFF;
        }

        .portal-profile__cancel {
            color: var(--portal-muted);
            font-size: 0.82rem;
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .portal-profile__cancel:hover {
            color: var(--portal-navy);
        }

        .portal-profile__edit:focus-visible,
        .portal-profile__save:focus-visible,
        .portal-profile__cancel:focus-visible,
        .portal-profile .form-control:focus-visible {
            outline: 2px solid var(--portal-violet);
            outline-offset: 3px;
        }

        .portal-modal .modal-content {
            border: 1px solid var(--portal-line);
            border-top: 3px solid var(--portal-gold);
            border-radius: 2px;
            background-color: var(--portal-paper);
        }

        .portal-modal .modal-header,
        .portal-modal .modal-footer {
            padding: 1.1rem 1.4rem;
            border-color: var(--portal-line);
        }

        .portal-modal .modal-body {
            padding: 1.4rem;
            color: var(--portal-muted);
            font-size: 0.9rem;
            line-height: 1.6;
        }

        .portal-modal .modal-title {
            color: var(--portal-ink);
            font-family: "Playfair Display", serif;
            font-size: 1.3rem;
            font-weight: 600;
            line-height: 1.2;
        }

        .portal-modal .modal-footer {
            gap: 1rem;
        }

        button.portal-profile__cancel {
            padding: 0;
            border: 0;
            background: none;
        }

        @media (max-width: 575.98px) {
            .portal-profile__list {
                grid-template-columns: 1fr;
            }

            .portal-profile__row:nth-last-child(-n + 2) {
                border-bottom: 1px solid var(--portal-line);
            }

            .portal-profile__row:last-child {
                border-bottom: 0;
            }
        }
    </style>
@endsection

@section('portal-scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const warningEl = document.getElementById('passwordWarningModal');
            const passwordEl = document.getElementById('passwordModal');
            const continueBtn = document.getElementById('passwordWarningContinue');
            const trigger = document.getElementById('passwordChangeButton');
            if (!warningEl || !passwordEl || !continueBtn) return;

            const warning = bootstrap.Modal.getOrCreateInstance(warningEl);
            const password = bootstrap.Modal.getOrCreateInstance(passwordEl);
            const showPassword = () => password.show(trigger);

            continueBtn.addEventListener('click', () => {
                warningEl.addEventListener('hidden.bs.modal', showPassword, {
                    once: true
                });
                warning.hide();
            });

            @if ($errors->hasAny(['current_password', 'password']))
                showPassword();
            @endif
        });
    </script>
@endsection
