@php
    $user = auth('admin')->user();

    $sections = [
        'Portal' => [['label' => 'Dashboard', 'icon' => 'bi-grid-1x2', 'route' => 'backoffice.index']],
    ];

    if ($user) {
        $sections['Portal'][] = [
            'label' => 'Administrators',
            'icon' => 'bi-shield-lock',
            'route' => 'backoffice.admins.index',
            'active' => 'backoffice.admins.*',
        ];
        $sections['Portal'][] = [
            'label' => 'Users',
            'icon' => 'bi-people',
            'route' => 'backoffice.users.index',
            'active' => 'backoffice.users.*',
        ];
        $sections['Portal'][] = [
            'label' => 'Articles',
            'icon' => 'bi-file-earmark-text',
            'route' => 'backoffice.articles.index',
            'active' => 'backoffice.articles.*',
        ];
        $sections['Portal'][] = [
            'label' => 'Contact messages',
            'icon' => 'bi-envelope',
            'route' => 'backoffice.contact-messages.index',
            'active' => 'backoffice.contact-messages.*',
        ];

        $sections['Content Management System'] = [
            [
                'label' => 'Site content',
                'icon' => 'bi-layout-text-window-reverse',
                'route' => 'backoffice.cms.pages.edit',
                'params' => ['page' => 'home'],
                'active' => 'backoffice.cms.pages.*',
            ],
            [
                'label' => 'Site settings',
                'icon' => 'bi-sliders',
                'route' => 'backoffice.cms.settings.edit',
                'active' => 'backoffice.cms.settings.*',
            ],
        ];
    }

    $displayName = $user ? ($user->name ?: $user->email) : '';
    $nameParts = preg_split('/\s+/', trim($displayName)) ?: [];
    $initials = mb_strtoupper(mb_substr($nameParts[0] ?? '', 0, 1) . mb_substr($nameParts[1] ?? '', 0, 1));
@endphp

<div class="offcanvas-lg offcanvas-start portal-sidebar d-flex flex-column flex-shrink-0" tabindex="-1" id="portalSidebar"
    aria-labelledby="portalSidebarLabel">
    <div class="portal-sidebar__header d-flex align-items-center gap-2">
        <div class="overflow-hidden">
            <a class="portal-sidebar__brand" id="portalSidebarLabel" href="{{ route('backoffice.index') }}">
                {{ $website_name ?? 'The Blogs' }}
            </a>
            <span class="portal-sidebar__eyebrow">Admin Portal</span>
        </div>
        <button class="btn-close ms-auto d-lg-none" type="button" data-bs-dismiss="offcanvas"
            data-bs-target="#portalSidebar" aria-label="Close navigation"></button>
    </div>

    <div class="offcanvas-body d-flex flex-column flex-grow-1">
        <nav class="flex-grow-1 overflow-y-auto portal-sidebar__nav" aria-label="Admin portal navigation">
            @foreach ($sections as $heading => $items)
                <p class="portal-sidebar__heading {{ $loop->first ? '' : 'mt-4' }}">
                    {{ $heading }}
                </p>
                <ul class="nav flex-column gap-1">
                    @foreach ($items as $item)
                        @php $isActive = request()->routeIs($item['active'] ?? $item['route']); @endphp
                        <li class="nav-item">
                            <a class="portal-nav-link d-flex align-items-center gap-2 {{ $isActive ? 'active' : '' }}"
                                href="{{ route($item['route'], $item['params'] ?? []) }}"
                                @if ($isActive) aria-current="page" @endif>
                                <i class="bi {{ $item['icon'] }}" aria-hidden="true"></i>
                                <span>{{ $item['label'] }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endforeach
        </nav>

        <div class="portal-sidebar__footer">
            @if ($user)
                <div class="dropup">
                    <button
                        class="portal-nav-link portal-sidebar__account dropdown-toggle w-100 d-flex align-items-center gap-2 text-start border-0 bg-transparent"
                        type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        @if ($user->avatar_url)
                            <img class="portal-sidebar__avatar" src="{{ $user->avatar_url }}" alt="{{ $displayName }}">
                        @else
                            <span class="portal-sidebar__avatar" aria-hidden="true">{{ $initials }}</span>
                        @endif
                        <span class="portal-sidebar__identity overflow-hidden">
                            <span class="portal-sidebar__user-name d-block text-truncate">{{ $displayName }}</span>
                            <span class="portal-sidebar__user-email d-block text-truncate">{{ $user->email }}</span>
                        </span>
                    </button>
                    <ul class="dropdown-menu w-100">
                        <li>
                            <a class="dropdown-item d-flex align-items-center gap-2"
                                href="{{ route('backoffice.profile.index') }}">
                                <i class="bi bi-person" aria-hidden="true"></i>
                                Profile
                            </a>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <form method="POST" action="{{ route('backoffice.logout') }}">
                                @csrf
                                <button type="submit"
                                    class="dropdown-item d-flex align-items-center gap-2 text-danger">
                                    <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                                    Sign out
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            @endif
        </div>
    </div>
</div>


<style>
    .portal-sidebar.offcanvas-lg {
        --portal-sidebar-line: var(--portal-line);
        --portal-sidebar-muted: var(--portal-muted);
        --bs-offcanvas-width: 17rem;
        width: 17rem;
        overflow: hidden;
        background-color: var(--portal-paper) !important;
        border-right: 1px solid var(--portal-sidebar-line);
    }

    .portal-sidebar {
        font-family: "Source Sans 3", sans-serif;
    }

    .portal-sidebar__header {
        padding: 1.25rem 1.25rem 1.1rem;
        border-bottom: 1px solid var(--portal-line);
        flex-shrink: 0;
    }

    .portal-sidebar__brand {
        display: block;
        color: var(--portal-ink);
        font-family: "Playfair Display", serif;
        font-size: 1.55rem;
        font-style: italic;
        font-weight: 600;
        line-height: 1;
        letter-spacing: -0.01em;
        text-decoration: none;
        transition: color 0.2s ease;
    }

    .portal-sidebar__brand:hover {
        color: var(--portal-gold);
    }

    .portal-sidebar__eyebrow {
        display: block;
        margin-top: 0.35rem;
        color: var(--portal-gold);
        font-size: 0.58rem;
        font-weight: 700;
        letter-spacing: 0.18em;
        text-transform: uppercase;
    }

    .portal-sidebar .offcanvas-body {
        min-height: 0;
        padding: 0;
        overflow: hidden;
    }

    .portal-sidebar__nav {
        min-height: 0;
        padding: 1.25rem 0.9rem;
    }

    .portal-sidebar__heading {
        margin: 0 0 0.4rem;
        padding: 0 0.7rem;
        color: var(--portal-sidebar-muted);
        font-size: 0.62rem;
        font-weight: 700;
        letter-spacing: 0.18em;
        text-transform: uppercase;
    }

    .portal-sidebar .portal-nav-link {
        padding: 0.55rem 0.7rem;
        border-radius: 2px;
        color: #444444;
        font-size: 0.88rem;
        text-decoration: none;
        transition: background-color 0.2s ease, color 0.2s ease;
    }

    .portal-sidebar .portal-nav-link i {
        width: 1rem;
        color: var(--portal-gold);
        font-size: 0.95rem;
        text-align: center;
        transition: color 0.2s ease;
    }

    .portal-sidebar .portal-nav-link:hover,
    .portal-sidebar .portal-nav-link:focus-visible {
        background-color: var(--portal-cream);
        color: var(--portal-navy);
    }

    .portal-sidebar .portal-nav-link.active {
        background-color: var(--portal-cream);
        color: var(--portal-navy);
        font-weight: 700;
        box-shadow: inset 3px 0 0 var(--portal-gold);
    }

    .portal-sidebar .portal-nav-link.active i {
        color: var(--portal-navy);
    }

    .portal-sidebar__footer {
        padding: 0.9rem;
        border-top: 1px solid var(--portal-line);
        flex-shrink: 0;
    }

    .portal-sidebar__account::after {
        margin-left: auto;
        color: var(--portal-muted);
    }

    .portal-sidebar__avatar {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 2.25rem;
        height: 2.25rem;
        border-radius: 50%;
        background-color: var(--portal-navy);
        color: #FFFFFF;
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.05em;
        flex-shrink: 0;
        object-fit: cover;
    }

    .portal-sidebar__identity {
        min-width: 0;
    }

    .portal-sidebar__user-name {
        color: var(--portal-ink);
        font-size: 0.84rem;
        font-weight: 600;
    }

    .portal-sidebar__user-email {
        color: var(--portal-muted);
        font-size: 0.74rem;
    }

    .portal-sidebar .dropdown-menu {
        padding: 0.35rem;
        border: 1px solid var(--portal-line);
        border-radius: 2px;
        box-shadow: 0 12px 28px rgba(34, 34, 34, 0.08);
    }

    .portal-sidebar .dropdown-item {
        padding: 0.5rem 0.7rem;
        border-radius: 0;
        color: #444444;
        font-size: 0.82rem;
    }

    .portal-sidebar .dropdown-item:hover,
    .portal-sidebar .dropdown-item:focus {
        background-color: var(--portal-cream);
        color: var(--portal-navy);
    }

    .portal-sidebar .dropdown-divider {
        margin: 0.35rem 0;
        border-color: var(--portal-line);
    }

    @media (min-width: 992px) {
        .portal-sidebar.offcanvas-lg {
            position: sticky;
            top: 0;
            height: 100vh;
            height: 100dvh;
        }

        .portal-sidebar.portal-sidebar--collapsed {
            display: none !important;
        }
    }
</style>
