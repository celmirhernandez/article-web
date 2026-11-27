@php
    $links = [
        'home' => 'Home',
        'articles' => 'Articles',
        'about' => 'About Us',
        'contact' => 'Contact',
    ];

    $accountName = auth('web')->user()?->name ?? '';
    $previewSignedIn = app()->environment(['local', 'testing']) && request()->boolean('signed-in');

    if ($accountName === '' && $previewSignedIn) {
        $accountName = 'Jane Doe';
    }

    $accountInitials = '';
    if ($accountName !== '') {
        $nameParts = preg_split('/\s+/', trim($accountName)) ?: [];
        $accountInitials = mb_strtoupper(
            mb_substr($nameParts[0] ?? '', 0, 1) . mb_substr($nameParts[1] ?? '', 0, 1)
        );
    }
@endphp

<style>
    .editorial-navbar {
        background-color: #FFFFFF;
        border-bottom: 1px solid #EAEAEA;
    }

    .editorial-navbar .container-fluid {
        padding: 1.05rem clamp(1rem, 4vw, 3rem);
    }

    .editorial-navbar-brand {
        font-family: "Playfair Display", serif;
        font-size: 1.65rem;
        font-style: italic;
        font-weight: 600;
        line-height: 1;
        letter-spacing: -0.01em;
        color: #222222;
        padding: 0;
        transition: color 0.2s ease;
    }

    .editorial-navbar-brand:hover {
        color: #A68A64;
    }

    .editorial-navbar__links {
        gap: clamp(1.1rem, 3vw, 2.5rem);
        align-items: center;
    }

    .editorial-navbar .nav-link {
        font-family: "Source Sans 3", sans-serif;
        font-size: 0.72rem;
        font-weight: 600;
        letter-spacing: 0.16em;
        text-transform: uppercase;
        color: #777777;
        padding: 0.35rem 0;
        border-bottom: 1px solid transparent;
        transition: color 0.2s ease, border-color 0.2s ease;
    }

    .editorial-navbar .nav-link:hover,
    .editorial-navbar .nav-link.active {
        color: #222222;
        border-bottom-color: #A68A64;
    }

    .editorial-navbar .navbar-toggler {
        border: 0;
        padding: 0.25rem;
    }

    .editorial-navbar .navbar-toggler:focus {
        box-shadow: none;
    }

    .editorial-navbar__auth {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .editorial-navbar__signup {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background-color: #00105B;
        border: 1px solid #00105B;
        border-radius: 2px;
        color: #FFFFFF;
        font-family: "Source Sans 3", sans-serif;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        text-decoration: none;
        padding: 0.55rem 0.95rem;
        transition: background-color 0.2s ease, border-color 0.2s ease;
    }

    .editorial-navbar__signup:hover {
        background-color: #6061B6;
        border-color: #6061B6;
        color: #FFFFFF;
    }

    .editorial-navbar__signup:focus-visible,
    .editorial-account:focus-visible {
        outline: 2px solid #6061B6;
        outline-offset: 3px;
    }

    .editorial-account {
        display: inline-flex;
        align-items: center;
        gap: 0.55rem;
        background: transparent;
        border: 0;
        border-radius: 999px;
        padding: 0.2rem 0.5rem 0.2rem 0.2rem;
        color: #222222;
        transition: background-color 0.2s ease;
    }

    .editorial-account:hover,
    .editorial-account[aria-expanded="true"] {
        background-color: #FCF9EC;
    }

    .editorial-account::after {
        margin-left: 0.15rem;
        color: #777777;
    }

    .editorial-account__avatar {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background-color: #00105B;
        color: #FFFFFF;
        font-family: "Source Sans 3", sans-serif;
        font-size: 0.68rem;
        font-weight: 700;
        letter-spacing: 0.05em;
    }

    .editorial-account__name {
        max-width: 12rem;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        font-family: "Source Sans 3", sans-serif;
        font-size: 0.82rem;
        font-weight: 600;
        letter-spacing: 0.02em;
        color: #222222;
    }

    .editorial-account__menu {
        min-width: 11.5rem;
        border: 1px solid #EAEAEA;
        border-radius: 2px;
        box-shadow: 0 12px 28px rgba(34, 34, 34, 0.08);
        padding: 0.35rem;
    }

    .editorial-account__menu .dropdown-item {
        font-family: "Source Sans 3", sans-serif;
        font-size: 0.82rem;
        color: #444444;
        padding: 0.55rem 0.75rem;
        border-radius: 0;
    }

    .editorial-account__menu .dropdown-item:hover,
    .editorial-account__menu .dropdown-item:focus {
        background-color: #FCF9EC;
        color: #00105B;
    }

    .editorial-account__logout {
        width: 100%;
        text-align: left;
    }

    .editorial-account__menu .dropdown-divider {
        border-color: #EAEAEA;
        margin: 0.35rem 0;
    }

    @media (max-width: 991.98px) {
        .editorial-navbar .navbar-collapse {
            border-top: 1px solid #EAEAEA;
            margin-top: 1rem;
            padding: 1rem 0 0.75rem;
        }

        .editorial-navbar__links {
            gap: 0.25rem;
        }

        .editorial-navbar .nav-link {
            display: inline-block;
            padding: 0.55rem 0;
        }

        .editorial-navbar__auth {
            border-top: 1px solid #EAEAEA;
            margin-top: 0.75rem;
            padding-top: 0.9rem;
        }

        .editorial-navbar__account {
            width: 100%;
        }

        .editorial-account {
            width: 100%;
            justify-content: flex-start;
        }
    }
</style>

<nav class="navbar navbar-expand-lg editorial-navbar sticky-lg-top" aria-label="Main navigation">
    <div class="container-fluid">
        <a class="navbar-brand editorial-navbar-brand" href="{{ site_route($site_username ?? null, 'home') }}">
            {{ $website_name }}
        </a>
        <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar"
            aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav editorial-navbar__links mx-lg-auto">
                @foreach ($links as $page => $label)
                    @php
                        $active = request()->routeIs('web.'.$page, 'web.user.'.$page);
                    @endphp
                    <li class="nav-item">
                        <a class="nav-link {{ $active ? 'active' : '' }}"
                            href="{{ site_route($site_username ?? null, $page) }}"
                            {{ $active ? 'aria-current=page' : '' }}>
                            {{ $label }}
                        </a>
                    </li>
                @endforeach
            </ul>

            <div class="editorial-navbar__auth">
                @if ($accountName !== '')
                    <div class="dropdown editorial-navbar__account">
                        <button class="editorial-account dropdown-toggle" type="button" id="accountMenuButton"
                            data-bs-toggle="dropdown" aria-expanded="false"
                            aria-label="Account menu for {{ $accountName }}">
                            <span class="editorial-account__avatar" aria-hidden="true">{{ $accountInitials }}</span>
                            <span class="editorial-account__name">{{ $accountName }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end editorial-account__menu"
                            aria-labelledby="accountMenuButton">
                            <li><a class="dropdown-item" href="{{ route('portal.home') }}">Portal</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <form method="POST" action="{{ route('portal.logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item editorial-account__logout">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <a class="nav-link" href="{{ route('portal.auth.login') }}">Sign in</a>
                    <a class="editorial-navbar__signup" href="{{ route('portal.auth.register') }}">Sign up</a>
                @endif
            </div>
        </div>
    </div>
</nav>
