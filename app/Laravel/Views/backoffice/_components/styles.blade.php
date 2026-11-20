{{--

Base - #FCF9EC
Primary - #00105B
Secondary - #6061B6
Tertiary - #C9B5E0

--}}

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">

<style>
    .container-fluid {
        padding: 0%;
        margin: 0%;
        min-height: 100vh;
    }
</style>

{{-- Sidebar --}}
<link
    href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..700;1,400..600&family=Source+Sans+3:ital,wght@0,300..700;1,300..600&display=swap"
    rel="stylesheet">

<style>
    .bo-sidebar.offcanvas-lg {
        --bo-sidebar-bg: #1e2430;
        --bo-sidebar-line: rgba(255, 255, 255, 0.1);
        --bo-sidebar-text: rgba(252, 249, 236, 0.86);
        --bo-sidebar-muted: rgba(252, 249, 236, 0.66);
        --bo-sidebar-text-strong: #fcf9ec;
        --bo-sidebar-hover: rgba(255, 255, 255, 0.06);
        --bo-sidebar-active: rgba(255, 255, 255, 0.1);
        --bo-sidebar-accent: #efd6b4;
        --bs-offcanvas-width: 17rem;
        width: 17rem;
        overflow: hidden;
        background-color: var(--bo-sidebar-bg) !important;
        border-right: 1px solid #141922;
    }

    .bo-sidebar {
        font-family: "Inter", sans-serif;
        font-optical-sizing: auto;
        font-weight: 400;
        font-style: normal;
    }

    .bo-sidebar .offcanvas-body {
        min-height: 0;
        overflow: hidden;
    }

    .bo-sidebar .offcanvas-body>nav {
        min-height: 0;
    }

    .bo-sidebar__header {
        border-bottom: 1px solid var(--bo-sidebar-line);
        flex-shrink: 0;
    }

    .bo-sidebar__mark {
        color: var(--bo-sidebar-accent);
        font-size: 1.25rem;
        line-height: 1;
        flex-shrink: 0;
    }

    .bo-sidebar__brand {
        font-family: "IBM Plex Sans", sans-serif;
        font-optical-sizing: auto;
        font-style: normal;
        font-variation-settings:
            "wdth" 100;
        font-size: 1.55rem;
        font-weight: 600;
        line-height: 1;
        color: #fcf9ec;
        text-decoration: none;
        transition: color 0.2s ease;
    }

    .bo-sidebar__brand:hover {
        color: var(--bo-sidebar-accent);
    }

    .bo-sidebar__label {
        color: var(--bo-sidebar-muted);
        font-size: 0.62rem;
        font-weight: 600;
        letter-spacing: 0.18em;
        text-transform: uppercase;
    }

    .bo-sidebar .bo-sidebar__label.border-start {
        border-left-color: var(--bo-sidebar-line) !important;
    }

    .bo-sidebar__heading {
        margin-bottom: 0.35rem;
        padding: 0 0.75rem;
        color: var(--bo-sidebar-muted);
        font-size: 0.66rem;
        font-weight: 700;
        letter-spacing: 0.18em;
        text-transform: uppercase;
    }

    .bo-sidebar .bo-nav-link {
        padding: 0.5rem 0.75rem;
        border-radius: 0;
        color: var(--bo-sidebar-text);
        font-size: 0.92rem;
    }

    .bo-sidebar .bo-nav-link:hover,
    .bo-sidebar .bo-nav-link:focus-visible {
        color: var(--bo-sidebar-text-strong);
        background-color: var(--bo-sidebar-hover);
    }

    .bo-sidebar .bo-nav-link.active {
        color: var(--bo-sidebar-text-strong);
        font-weight: 600;
        background-color: var(--bo-sidebar-active);
        box-shadow: inset 2px 0 0 var(--bo-sidebar-accent);
    }

    .bo-sidebar__avatar {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 2.25rem;
        height: 2.25rem;
        border-radius: 50%;
        background-color: #f7f6f2;
        color: var(--bo-sidebar-bg);
        font-weight: 600;
        flex-shrink: 0;
    }

    .bo-sidebar__user-name {
        color: var(--bo-sidebar-text-strong);
        font-size: 0.875rem;
        font-weight: 600;
    }

    .bo-sidebar__user-email {
        color: var(--bo-sidebar-muted);
        font-size: 0.75rem;
    }

    .bo-sidebar__footer {
        border-top: 1px solid var(--bo-sidebar-line);
        flex-shrink: 0;
    }

    .bo-topbar {
        position: sticky;
        top: 0;
        z-index: 1020;
        background-color: #ffffff;
        border-bottom: 1px solid #e9ecef;
    }

    @media (min-width: 992px) {
        .bo-sidebar.offcanvas-lg {
            position: sticky;
            top: 0;
            height: 100vh;
            height: 100dvh;
        }

        .bo-sidebar.bo-sidebar--collapsed {
            display: none !important;
        }
    }
</style>

{{-- Project palette --}}
<style>
    :root {
        --bo-primary: #00105b;
        --bo-primary-hover: #001b8a;
        --bo-secondary: #6061b6;
        --bo-tertiary: #c9b5e0;
        --bo-base: #fcf9ec;

        --bs-primary: var(--bo-primary);
        --bs-primary-rgb: 0, 16, 91;
        --bs-secondary: var(--bo-secondary);
        --bs-secondary-rgb: 96, 97, 182;
        --bs-link-color: var(--bo-primary);
        --bs-link-color-rgb: 0, 16, 91;
        --bs-link-hover-color: var(--bo-secondary);
        --bs-link-hover-color-rgb: 96, 97, 182;
    }

    body {
        background-color: var(--bo-base);
    }

    .btn-primary {
        --bs-btn-bg: var(--bo-primary);
        --bs-btn-border-color: var(--bo-primary);
        --bs-btn-hover-bg: var(--bo-primary-hover);
        --bs-btn-hover-border-color: var(--bo-primary-hover);
        --bs-btn-active-bg: var(--bo-primary-hover);
        --bs-btn-active-border-color: var(--bo-primary-hover);
        --bs-btn-disabled-bg: var(--bo-primary);
        --bs-btn-disabled-border-color: var(--bo-primary);
        --bs-btn-focus-shadow-rgb: 0, 16, 91;
    }

    .btn-outline-primary {
        --bs-btn-color: var(--bo-primary);
        --bs-btn-border-color: var(--bo-primary);
        --bs-btn-hover-bg: var(--bo-primary);
        --bs-btn-hover-border-color: var(--bo-primary);
        --bs-btn-active-bg: var(--bo-primary-hover);
        --bs-btn-active-border-color: var(--bo-primary-hover);
        --bs-btn-focus-shadow-rgb: 0, 16, 91;
    }

    .btn-outline-secondary {
        --bs-btn-color: var(--bo-secondary);
        --bs-btn-border-color: var(--bo-secondary);
        --bs-btn-hover-bg: var(--bo-secondary);
        --bs-btn-hover-border-color: var(--bo-secondary);
        --bs-btn-active-bg: var(--bo-secondary);
        --bs-btn-active-border-color: var(--bo-secondary);
        --bs-btn-focus-shadow-rgb: 96, 97, 182;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: var(--bo-secondary);
        box-shadow: 0 0 0 0.2rem rgba(0, 16, 91, 0.12);
    }

    .table-light {
        --bs-table-bg: var(--bo-base);
        --bs-table-border-color: #e3dfce;
    }

    .bo-eyebrow {
        color: #a68a64;
        font-size: 0.66rem;
        font-weight: 700;
        letter-spacing: 0.18em;
        text-transform: uppercase;
    }

    .bo-avatar {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 2rem;
        height: 2rem;
        border-radius: 50%;
        background-color: #ece6f5;
        color: #3c2f5c;
        font-size: 0.72rem;
        font-weight: 700;
        flex-shrink: 0;
    }
</style>

{{-- Alerts — matches the auth screens --}}
<style>
    .alert-success {
        --bs-alert-color: #1f6b45;
        --bs-alert-bg: #eaf5ee;
        --bs-alert-border-color: #c4e0ce;
    }

    .alert-danger {
        --bs-alert-color: #8a2b2b;
        --bs-alert-bg: #fbecec;
        --bs-alert-border-color: #e7c3c3;
    }
</style>

{{-- Pagination — project palette --}}
<style>
    .pagination {
        --bs-pagination-color: var(--bo-primary);
        --bs-pagination-hover-color: var(--bo-secondary);
        --bs-pagination-focus-color: var(--bo-secondary);
        --bs-pagination-focus-box-shadow: 0 0 0 0.2rem rgba(0, 16, 91, 0.12);
        --bs-pagination-active-bg: var(--bo-primary);
        --bs-pagination-active-border-color: var(--bo-primary);
        --bs-pagination-disabled-color: #9a9a90;
    }
</style>
