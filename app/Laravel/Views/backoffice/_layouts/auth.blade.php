<!DOCTYPE html>
<html lang="en">

<head>
    @include('backoffice._components.metas')
    <title>{{ $page_title ?? 'Admin Portal' }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">

    @include('backoffice._components.fonts')

    <style>
        .bo-auth {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: clamp(1rem, 4vw, 2rem);
            background-color: #FCF9EC;
            color: #222222;
            font-weight: 400;
        }

        .bo-auth__card {
            width: 100%;
            max-width: 440px;
            background-color: #ffffff;
            border: 1px solid #E3DFCE;
            border-radius: 6px;
            overflow: hidden;
            box-shadow: 0 1px 2px rgba(34, 34, 34, 0.04), 0 12px 32px rgba(34, 34, 34, 0.05);
        }

        .bo-auth__card--wide {
            max-width: 500px;
        }

        .bo-auth__masthead {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            padding: 0.95rem 1.5rem;
            background-color: #1e2430;
            color: #fcf9ec;
            border-bottom: 2px solid #efd6b4;
        }

        .bo-auth__masthead .bi {
            color: #efd6b4;
            font-size: 1.15rem;
            line-height: 1;
            flex-shrink: 0;
        }

        .bo-auth__brand {
            font-family: "IBM Plex Sans", sans-serif;
            font-weight: 600;
            font-size: 1.05rem;
            line-height: 1.2;
            white-space: nowrap;
        }

        .bo-auth__tag {
            margin-left: auto;
            padding: 0.2rem 0.5rem;
            color: #efd6b4;
            border: 1px solid rgba(239, 214, 180, 0.4);
            border-radius: 2px;
            font-size: 0.6rem;
            font-weight: 600;
            letter-spacing: 0.16em;
            line-height: 1.2;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .bo-auth__body {
            padding: clamp(1.35rem, 4vw, 2rem) 1.5rem;
        }

        .bo-auth__alert {
            display: flex;
            align-items: flex-start;
            gap: 0.5rem;
            margin-bottom: 1.25rem;
            padding: 0.7rem 0.85rem;
            border: 1px solid transparent;
            border-radius: 4px;
            font-size: 0.84rem;
            line-height: 1.5;
        }

        .bo-auth__alert .bi {
            flex-shrink: 0;
            margin-top: 0.05rem;
        }

        .bo-auth__alert ul {
            margin: 0;
            padding-left: 1rem;
        }

        .bo-auth__alert--danger {
            background-color: #FBECEC;
            border-color: #E7C3C3;
            color: #8A2B2B;
        }

        .bo-auth__alert--success {
            background-color: #EAF5EE;
            border-color: #C4E0CE;
            color: #1F6B45;
        }

        .bo-auth__eyebrow {
            margin-bottom: 0.5rem;
            color: #A68A64;
            font-size: 0.66rem;
            font-weight: 700;
            letter-spacing: 0.18em;
            text-transform: uppercase;
        }

        .bo-auth__title {
            margin: 0 0 0.4rem;
            color: #222222;
            font-family: "IBM Plex Sans", sans-serif;
            font-weight: 600;
            font-size: clamp(1.5rem, 3vw, 1.8rem);
            line-height: 1.2;
        }

        .bo-auth__lead {
            margin-bottom: 1.5rem;
            color: #777777;
            font-size: 0.92rem;
            line-height: 1.6;
        }

        .bo-auth__label {
            display: block;
            margin-bottom: 0.4rem;
            color: #555555;
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        .bo-auth .form-control {
            padding: 0.62rem 0.8rem;
            border: 1px solid #D8D3C2;
            border-radius: 4px;
            background-color: #FFFDF8;
            color: #222222;
            font-size: 0.92rem;
        }

        .bo-auth .form-control:focus {
            border-color: #00105B;
            background-color: #ffffff;
            box-shadow: 0 0 0 0.2rem rgba(0, 16, 91, 0.12);
        }

        .bo-auth .form-check-input {
            border-color: #D8D3C2;
            background-color: #FFFDF8;
        }

        .bo-auth .form-check-input:checked {
            background-color: #00105B;
            border-color: #00105B;
        }

        .bo-auth .form-check-input:focus {
            border-color: #00105B;
            box-shadow: 0 0 0 0.2rem rgba(0, 16, 91, 0.12);
        }

        .bo-auth .form-check-label {
            color: #444444;
            font-size: 0.86rem;
        }

        .bo-auth a {
            color: #00105B;
            font-weight: 600;
            text-decoration: underline;
            text-underline-offset: 2px;
        }

        .bo-auth a:hover {
            color: #6061B6;
        }

        .bo-auth a:focus-visible {
            border-radius: 2px;
            outline: 2px solid rgba(0, 16, 91, 0.35);
            outline-offset: 2px;
        }

        .bo-auth__submit {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            width: 100%;
            padding: 0.72rem 1rem;
            border: 0;
            border-radius: 4px;
            background-color: #00105B;
            color: #FCF9EC;
            font-size: 0.76rem;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            transition: background-color 0.2s ease;
        }

        .bo-auth__submit:hover {
            background-color: #001B8A;
            color: #FCF9EC;
        }

        .bo-auth__submit:focus-visible {
            outline: 0;
            box-shadow: 0 0 0 0.2rem rgba(0, 16, 91, 0.2);
        }

        .bo-auth__rule {
            height: 1px;
            margin: 1.35rem 0;
            background-color: #EAEAEA;
        }

        .bo-auth__switch {
            color: #777777;
            font-size: 0.84rem;
        }

        .bo-auth__switch p {
            margin: 0;
        }

        .bo-auth__meta {
            color: #777777;
            font-size: 0.8rem;
        }

        .bo-auth__note {
            display: flex;
            align-items: flex-start;
            gap: 0.5rem;
            margin-top: 1.1rem;
            color: #777777;
            font-size: 0.74rem;
            line-height: 1.5;
        }

        .bo-auth__note .bi {
            margin-top: 0.05rem;
            color: #A68A64;
            flex-shrink: 0;
        }

        .bo-auth__foot {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.4rem 1rem;
            padding: 0.8rem 1.5rem;
            border-top: 1px solid #EAEAEA;
            background-color: #FBF8EC;
            color: #777777;
            font-size: 0.74rem;
        }

        .bo-auth__foot p {
            margin: 0;
        }

        .bo-auth__foot a {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
        }

        @media (max-width: 575.98px) {
            .bo-auth {
                padding: 1rem;
            }

            .bo-auth__masthead,
            .bo-auth__body,
            .bo-auth__foot {
                padding-inline: 1.25rem;
            }
        }
    </style>
</head>

<body class="font-body">
    <main class="bo-auth">
        <div class="bo-auth__card @yield('auth-card-class')">
            <div class="bo-auth__masthead">
                <i class="bi bi-shield-lock-fill" aria-hidden="true"></i>
                <span class="bo-auth__brand">Admin Portal</span>
                <span class="bo-auth__tag">Administration</span>
            </div>

            <div class="bo-auth__body">
                <p class="bo-auth__eyebrow">Admin Portal</p>
                <h1 class="bo-auth__title">{{ $page_title }}</h1>
                <p class="bo-auth__lead">{{ $page_lead }}</p>
                @if (session('notification-msg'))
                    @php $notificationStatus = session('notification-status'); @endphp
                    <div class="bo-auth__alert {{ $notificationStatus === 'success' ? 'bo-auth__alert--success' : 'bo-auth__alert--danger' }}"
                        role="alert">
                        <i class="bi {{ $notificationStatus === 'success' ? 'bi-check-circle' : 'bi-exclamation-triangle' }}"
                            aria-hidden="true"></i>
                        <div>{{ session('notification-msg') }}</div>
                    </div>
                @endif

                @yield('auth-content')

                <div class="bo-auth__rule" role="presentation"></div>

                <div class="bo-auth__switch">
                    @yield('auth-switch')
                </div>

                <div class="bo-auth__note">
                    <i class="bi bi-lock" aria-hidden="true"></i>
                    <span>Authorized personnel only. Access and activity are logged.</span>
                </div>
            </div>

            <div class="bo-auth__foot">
                <p>
                    <a href="{{ route('web.home') }}">
                        <i class="bi bi-arrow-left" aria-hidden="true"></i>
                        <span>Back to public site</span>
                    </a>
                </p>
                <p>&copy; {{ date('Y') }} Admin Portal</p>
            </div>
        </div>
    </main>
</body>

</html>
