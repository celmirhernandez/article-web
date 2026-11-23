<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">

<style>
    :root {
        --portal-ink: #222222;
        --portal-muted: #777777;
        --portal-gold: #A68A64;
        --portal-line: #EAEAEA;
        --portal-navy: #00105B;
        --portal-violet: #6061B6;
        --portal-lavender: #C9B5E0;
        --portal-cream: #FCF9EC;
        --portal-paper: #FFFFFF;
        --portal-sand: #F7F6F2;
    }

    body {
        min-height: 100vh;
        margin: 0;
        background-color: var(--portal-cream);
        overflow-x: hidden;
    }

    .portal-shell {
        display: flex;
        min-height: 100vh;
    }

    .portal-workspace {
        display: flex;
        flex: 1;
        flex-direction: column;
        min-width: 0;
        min-height: 100vh;
    }

    .portal-content {
        flex: 1;
        width: 100%;
        padding: clamp(1.75rem, 4vw, 3rem) clamp(1rem, 4vw, 3rem);
    }

    .portal-shell-footer {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.4rem 1.5rem;
        padding: 1.2rem clamp(1rem, 4vw, 3rem);
        border-top: 1px solid var(--portal-line);
        background-color: var(--portal-paper);
        color: var(--portal-muted);
        font-size: 0.68rem;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }

    .portal-shell-footer p {
        margin: 0;
    }

    @media (max-width: 576px) {
        .portal-content {
            padding: 1.5rem 1rem;
        }
    }
</style>


{{-- ==================================================================================== --}}

<style>
    body {
        display: flex;
        flex-direction: column;
        min-height: 100vh;
        background-color: #FCF9EC;
        color: #222222;
        font-family: "Source Sans 3", sans-serif;
    }

    .portal-brand {
        font-family: "Playfair Display", serif;
        font-size: 1.65rem;
        font-style: italic;
        font-weight: 600;
        line-height: 1;
        letter-spacing: -0.01em;
        color: #222222;
        text-decoration: none;
        transition: color 0.2s ease;
    }

    .portal-brand:hover {
        color: #A68A64;
    }

    .portal-header {
        background-color: #FFFFFF;
        border-bottom: 1px solid #EAEAEA;
    }

    .portal-header__inner {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem 1.5rem;
        padding: 1.05rem clamp(1rem, 4vw, 3rem);
    }

    .portal-header__link {
        color: #777777;
        font-size: 0.68rem;
        font-weight: 700;
        letter-spacing: 0.16em;
        text-decoration: none;
        text-transform: uppercase;
        transition: color 0.2s ease;
    }

    .portal-header__link:hover {
        color: #00105B;
    }

    .portal-main {
        display: flex;
        flex: 1;
        align-items: center;
        justify-content: center;
        padding: clamp(2.5rem, 7vw, 5.5rem) 1rem;
    }

    .portal-card {
        width: 100%;
        max-width: 460px;
        padding: clamp(1.75rem, 4vw, 2.75rem);
        background-color: #FFFFFF;
        border: 1px solid #EAEAEA;
        border-top: 3px solid #A68A64;
        border-radius: 2px;
        box-shadow: 0 1px 2px rgba(34, 34, 34, 0.04), 0 12px 32px rgba(34, 34, 34, 0.05);
    }

    .portal-card--wide {
        max-width: 520px;
    }

    .portal-eyebrow {
        margin: 0 0 0.6rem;
        color: #A68A64;
        font-size: 0.66rem;
        font-weight: 700;
        letter-spacing: 0.18em;
        text-transform: uppercase;
    }

    .portal-title {
        margin: 0 0 0.5rem;
        color: #00105B;
        font-family: "Playfair Display SC", serif;
        font-size: clamp(1.7rem, 3vw, 2.15rem);
        font-weight: 700;
        line-height: 1.15;
    }

    .portal-lead {
        margin: 0 0 1.75rem;
        color: #777777;
        font-size: 0.94rem;
        line-height: 1.65;
    }

    .portal-label {
        display: block;
        margin-bottom: 0.45rem;
        color: #00105B;
        font-size: 0.64rem;
        font-weight: 700;
        letter-spacing: 0.14em;
        text-transform: uppercase;
    }

    .portal-card .form-control {
        padding: 0.75rem 0.9rem;
        border: 1px solid #ded9c9;
        border-radius: 2px;
        background-color: #FFFFFF;
        color: #1f2937;
        font-size: 0.95rem;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .portal-card .form-control:hover {
        border-color: #C9B5E0;
    }

    .portal-card .form-control:focus {
        border-color: #6061B6;
        box-shadow: 0 0 0 3px rgba(96, 97, 182, 0.15);
        outline: none;
    }

    .portal-card .form-control.is-invalid {
        border-color: #C0392B;
    }

    .portal-card .form-control.is-invalid:focus {
        box-shadow: 0 0 0 3px rgba(192, 57, 43, 0.12);
    }

    .portal-card .form-check-input {
        border-color: #ded9c9;
        border-radius: 2px;
    }

    .portal-card .form-check-input:checked {
        border-color: #00105B;
        background-color: #00105B;
    }

    .portal-card .form-check-input:focus {
        border-color: #6061B6;
        box-shadow: 0 0 0 3px rgba(96, 97, 182, 0.15);
    }

    .portal-card .form-check-label {
        color: #444444;
        font-size: 0.86rem;
    }

    .portal-submit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.65rem;
        width: 100%;
        padding: 0.85rem 1.25rem;
        border: 1px solid #00105B;
        border-radius: 2px;
        background-color: #00105B;
        color: #FFFFFF;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        transition: background-color 0.2s ease, border-color 0.2s ease;
    }

    .portal-submit:hover {
        border-color: #6061B6;
        background-color: #6061B6;
        color: #FFFFFF;
    }

    .portal-submit:active {
        transform: translateY(1px);
    }

    .portal-card a {
        color: #00105B;
        font-weight: 600;
        text-decoration: underline;
        text-underline-offset: 2px;
        transition: color 0.2s ease;
    }

    .portal-card a:hover {
        color: #6061B6;
    }

    .portal-brand:focus-visible,
    .portal-header__link:focus-visible,
    .portal-card a:focus-visible,
    .portal-submit:focus-visible,
    .portal-card .form-control:focus-visible,
    .portal-card .form-check-input:focus-visible {
        outline: 2px solid #6061B6;
        outline-offset: 3px;
    }

    .portal-submit:focus-visible {
        outline-offset: 2px;
    }

    .portal-rule {
        height: 1px;
        margin: 1.6rem 0;
        background-color: #EAEAEA;
    }

    .portal-switch {
        margin: 0;
        color: #777777;
        font-size: 0.88rem;
        line-height: 1.6;
    }

    .portal-alert {
        display: flex;
        align-items: flex-start;
        gap: 0.5rem;
        margin-bottom: 1.35rem;
        padding: 0.75rem 0.9rem;
        border: 1px solid transparent;
        border-radius: 2px;
        font-size: 0.84rem;
        line-height: 1.5;
    }

    .portal-alert ul {
        margin: 0;
        padding-left: 1rem;
    }

    .portal-alert--danger {
        background-color: #FBECEC;
        border-color: #E7C3C3;
        color: #8A2B2B;
    }

    .portal-alert--success {
        background-color: #EAF5EE;
        border-color: #C4E0CE;
        color: #1F6B45;
    }

    .portal-hint {
        margin: 0.4rem 0 0;
        color: #777777;
        font-size: 0.78rem;
        line-height: 1.5;
    }

    .portal-footer {
        padding: 1.4rem clamp(1rem, 4vw, 3rem);
        background-color: #FFFFFF;
        border-top: 1px solid #EAEAEA;
    }

    .portal-footer__inner {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.4rem 1.5rem;
        color: #777777;
        font-size: 0.7rem;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }

    .portal-footer__inner p {
        margin: 0;
    }

    @media (max-width: 575.98px) {
        .portal-main {
            padding: 2rem 1rem;
        }

        .portal-card {
            padding: 1.5rem;
        }
    }
</style>
