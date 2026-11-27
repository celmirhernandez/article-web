<header class="portal-topbar d-flex align-items-center gap-2">
    <button class="portal-topbar__toggle d-lg-none" type="button" data-bs-toggle="offcanvas"
        data-bs-target="#portalSidebar" aria-controls="portalSidebar" aria-label="Open navigation">
        <i class="bi bi-list fs-5" aria-hidden="true"></i>
    </button>

    <button class="portal-topbar__toggle d-none d-lg-inline-flex" type="button" id="portalSidebarToggle"
        aria-controls="portalSidebar" aria-expanded="true" aria-label="Toggle sidebar">
        <i class="bi bi-layout-sidebar-inset fs-5" aria-hidden="true"></i>
    </button>

    <p class="portal-topbar__title mb-0">{{ $page_title ?? 'Member Portal' }}</p>

    <a class="portal-topbar__journal" href="{{ site_route(auth('web')->user()?->username, 'home') }}">
        The Journal <span aria-hidden="true">&rarr;</span>
    </a>
</header>


<style>
    .portal-topbar {
        position: sticky;
        top: 0;
        z-index: 1020;
        min-height: 4rem;
        padding: 0.65rem clamp(1rem, 4vw, 3rem);
        background-color: var(--portal-paper);
        border-bottom: 1px solid var(--portal-line);
    }

    .portal-topbar__toggle {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 2.3rem;
        height: 2.3rem;
        padding: 0;
        border: 1px solid var(--portal-line);
        border-radius: 2px;
        background-color: var(--portal-paper);
        color: var(--portal-ink);
        transition: border-color 0.2s ease, color 0.2s ease;
    }

    .portal-topbar__toggle:hover {
        border-color: var(--portal-gold);
        color: var(--portal-gold);
    }

    .portal-topbar__toggle:focus-visible,
    .portal-topbar__journal:focus-visible,
    .portal-sidebar__brand:focus-visible,
    .portal-sidebar .portal-nav-link:focus-visible,
    .portal-sidebar .dropdown-item:focus-visible {
        outline: 2px solid var(--portal-violet);
        outline-offset: 3px;
    }

    .portal-topbar__title {
        min-width: 0;
        overflow: hidden;
        color: var(--portal-navy);
        font-family: "Playfair Display SC", serif;
        font-size: 1rem;
        font-weight: 700;
        line-height: 1.2;
        white-space: nowrap;
        text-overflow: ellipsis;
    }

    .portal-topbar__journal {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        margin-left: auto;
        padding-bottom: 0.2rem;
        border-bottom: 1px solid var(--portal-gold);
        color: var(--portal-muted);
        font-size: 0.66rem;
        font-weight: 700;
        letter-spacing: 0.16em;
        text-decoration: none;
        text-transform: uppercase;
        transition: color 0.2s ease, gap 0.2s ease;
    }

    .portal-topbar__journal:hover {
        gap: 0.65rem;
        color: var(--portal-navy);
    }

    @media (max-width: 575.98px) {
        .portal-topbar__journal {
            display: none;
        }
    }
</style>
