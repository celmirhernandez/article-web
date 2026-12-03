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
        display: flex;
        flex-direction: column;
        min-height: 100vh;
        margin: 0;
        background-color: var(--portal-cream);
        color: var(--portal-ink);
        font-family: "Source Sans 3", sans-serif;
        font-optical-sizing: auto;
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

    @media (max-width: 576px) {
        .portal-content {
            padding: 1.5rem 1rem;
        }
    }
</style>


{{-- ==================================================================================== --}}

<style>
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


{{-- CMS STYLES --}}

<style>
    .cms-page {
        max-width: 80rem;
        margin: 0 auto;
    }

    .cms-head {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        justify-content: space-between;
        gap: 1rem 2rem;
        padding-bottom: clamp(1.5rem, 3vw, 2.25rem);
        margin-bottom: clamp(2rem, 4vw, 2.75rem);
        border-bottom: 1px solid var(--portal-line);
    }

    .cms-title {
        margin: 0 0 0.5rem;
        color: var(--portal-ink);
        font-family: "Playfair Display SC", serif;
        font-size: clamp(1.9rem, 4vw, 3rem);
        font-weight: 700;
        line-height: 1.1;
        letter-spacing: -0.01em;
    }

    .cms-lead {
        max-width: 62ch;
        margin: 0;
        color: var(--portal-muted);
        font-size: 0.94rem;
        line-height: 1.6;
    }

    .cms-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.65rem;
    }

    .cms-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.45rem;
        padding: 0.7rem 1.1rem;
        border: 1px solid var(--portal-line);
        border-radius: 2px;
        background: transparent;
        color: var(--portal-ink);
        font-family: "Source Sans 3", sans-serif;
        font-size: 0.68rem;
        font-weight: 700;
        letter-spacing: 0.13em;
        line-height: 1;
        text-decoration: none;
        text-transform: uppercase;
        cursor: pointer;
        transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease;
    }

    .cms-btn:hover {
        border-color: var(--portal-navy);
        color: var(--portal-navy);
    }

    .cms-btn--primary {
        border-color: var(--portal-navy);
        background: var(--portal-navy);
        color: #FFFFFF;
    }

    .cms-btn--primary:hover {
        border-color: var(--portal-violet);
        background: var(--portal-violet);
        color: #FFFFFF;
    }

    .cms-btn--danger {
        border-color: transparent;
        color: #B3261E;
    }

    .cms-btn--danger:hover {
        border-color: #B3261E;
        background: #B3261E;
        color: #FFFFFF;
    }

    .cms-btn--small {
        padding: 0.45rem 0.7rem;
        font-size: 0.62rem;
    }

    .cms-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 0.25rem;
        margin-bottom: 1.5rem;
        border-bottom: 1px solid var(--portal-line);
    }

    .cms-tab {
        padding: 0.7rem 1rem;
        border-bottom: 2px solid transparent;
        color: var(--portal-muted);
        font-size: 0.68rem;
        font-weight: 700;
        letter-spacing: 0.12em;
        text-decoration: none;
        text-transform: uppercase;
        transition: border-color 0.2s ease, color 0.2s ease;
    }

    .cms-tab:hover {
        color: var(--portal-navy);
    }

    .cms-tab.is-active {
        border-bottom-color: var(--portal-gold);
        color: var(--portal-navy);
    }

    .cms-panel {
        padding: clamp(1.25rem, 3vw, 2rem);
        border: 1px solid var(--portal-line);
        border-top: 3px solid var(--portal-gold);
        border-radius: 2px;
        background: var(--portal-paper);
        box-shadow: 0 1px 2px rgba(34, 34, 34, 0.04), 0 12px 32px rgba(34, 34, 34, 0.05);
    }

    .cms-panel+.cms-panel {
        margin-top: 1.5rem;
    }

    .cms-panel__title {
        margin: 0 0 0.35rem;
        color: var(--portal-ink);
        font-family: "Playfair Display", serif;
        font-size: 1.3rem;
        font-weight: 600;
    }

    .cms-panel__lead {
        margin: 0 0 1.35rem;
        color: var(--portal-muted);
        font-size: 0.86rem;
        line-height: 1.6;
    }

    .cms-table-wrap {
        overflow-x: auto;
    }

    .cms-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.9rem;
    }

    .cms-table th {
        padding: 0.65rem 0.75rem;
        border-bottom: 1px solid var(--portal-line);
        color: var(--portal-muted);
        font-size: 0.62rem;
        font-weight: 700;
        letter-spacing: 0.14em;
        text-align: left;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .cms-table td {
        padding: 0.9rem 0.75rem;
        border-bottom: 1px solid var(--portal-line);
        color: var(--portal-ink);
        vertical-align: middle;
    }

    .cms-table tr:last-child td {
        border-bottom: 0;
    }

    .cms-table__title {
        display: block;
        color: var(--portal-navy);
        font-family: "Playfair Display", serif;
        font-size: 1.05rem;
        font-weight: 600;
        text-decoration: none;
    }

    .cms-table__title:hover {
        color: var(--portal-violet);
    }

    .cms-table__slug {
        color: var(--portal-muted);
        font-size: 0.76rem;
    }

    .cms-table__actions {
        display: flex;
        justify-content: flex-end;
        gap: 0.4rem;
        white-space: nowrap;
    }

    .cms-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.25rem 0.5rem;
        border: 1px solid var(--portal-line);
        border-radius: 999px;
        color: var(--portal-muted);
        font-size: 0.62rem;
        font-weight: 700;
        letter-spacing: 0.1em;
        text-transform: uppercase;
    }

    .cms-badge::before {
        content: "";
        width: 0.4rem;
        height: 0.4rem;
        border-radius: 50%;
        background: currentColor;
    }

    .cms-badge--published {
        border-color: rgba(30, 126, 52, 0.25);
        color: #1E7E34;
    }

    .cms-badge--draft {
        border-color: rgba(166, 138, 100, 0.3);
        color: var(--portal-gold);
    }

    .cms-empty {
        padding: 2.5rem 1.5rem;
        border: 1px dashed var(--portal-line);
        border-radius: 2px;
        color: var(--portal-muted);
        text-align: center;
    }

    .cms-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1rem 1.25rem;
    }

    .cms-form-grid--full {
        grid-column: 1 / -1;
    }

    .cms-field label,
    .cms-label {
        display: block;
        margin-bottom: 0.4rem;
        color: var(--portal-ink);
        font-size: 0.68rem;
        font-weight: 700;
        letter-spacing: 0.12em;
        text-transform: uppercase;
    }

    .cms-hint {
        margin: 0.4rem 0 0;
        color: var(--portal-muted);
        font-size: 0.76rem;
        line-height: 1.5;
    }

    .cms-page .form-control,
    .cms-page .form-select {
        padding: 0.7rem 0.85rem;
        border: 1px solid #ded9c9;
        border-radius: 2px;
        background-color: #FFFFFF;
        color: #1f2937;
        font-size: 0.92rem;
    }

    .cms-page .form-control:focus,
    .cms-page .form-select:focus {
        border-color: var(--portal-violet);
        box-shadow: 0 0 0 3px rgba(96, 97, 182, 0.15);
        outline: none;
    }

    .cms-page .form-control.is-invalid,
    .cms-page .form-select.is-invalid {
        border-color: #C0392B;
    }

    .cms-check {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        min-height: 2.4rem;
    }

    .cms-check input {
        width: 1rem;
        height: 1rem;
        accent-color: var(--portal-navy);
    }

    .cms-check label {
        margin: 0;
        color: var(--portal-ink);
        font-size: 0.86rem;
    }

    .cms-form-footer {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 1rem;
        margin-top: 1.5rem;
        padding-top: 1.25rem;
        border-top: 1px solid var(--portal-line);
    }

    .cms-section-list {
        display: grid;
        gap: 1rem;
    }

    .cms-section-card {
        border: 1px solid var(--portal-line);
        border-left: 3px solid var(--portal-gold);
        border-radius: 2px;
        background: var(--portal-paper);
    }

    .cms-section-card__head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.75rem;
        padding: 0.85rem 1rem;
    }

    .cms-section-card__identity {
        min-width: 0;
        margin-right: auto;
    }

    .cms-section-card__type {
        display: block;
        color: var(--portal-ink);
        font-family: "Playfair Display", serif;
        font-size: 1rem;
        font-weight: 600;
        line-height: 1.2;
    }

    .cms-section-card__meta {
        display: block;
        margin-top: 0.2rem;
        color: var(--portal-muted);
        font-size: 0.72rem;
    }

    .cms-section-card__body {
        padding: 0 1rem 1.25rem;
        border-top: 1px solid var(--portal-line);
    }

    .cms-section-card__body .cms-form-grid {
        padding-top: 1rem;
    }

    .cms-drag {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 2rem;
        height: 2rem;
        border: 1px solid var(--portal-line);
        border-radius: 2px;
        color: var(--portal-muted);
        cursor: grab;
        flex-shrink: 0;
    }

    .cms-drag:active {
        cursor: grabbing;
    }

    .cms-section-card.is-dragging {
        opacity: 0.45;
    }

    .cms-add-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 0.9rem;
    }

    .cms-add-card {
        display: block;
        width: 100%;
        height: 100%;
        padding: 1rem;
        border: 1px solid var(--portal-line);
        border-radius: 2px;
        background: #FFFFFF;
        color: inherit;
        text-align: left;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .cms-add-card:hover {
        border-color: var(--portal-gold);
        box-shadow: 0 8px 20px rgba(34, 34, 34, 0.06);
    }

    .cms-add-card strong {
        display: block;
        margin-bottom: 0.3rem;
        color: var(--portal-navy);
        font-family: "Playfair Display", serif;
        font-size: 1.05rem;
    }

    .cms-add-card span {
        display: block;
        color: var(--portal-muted);
        font-size: 0.8rem;
        line-height: 1.5;
    }

    .cms-image-preview {
        display: block;
        width: 100%;
        max-width: 22rem;
        margin-top: 0.65rem;
        border: 1px solid var(--portal-line);
        border-radius: 2px;
        aspect-ratio: 16 / 7;
        object-fit: cover;
    }

    .cms-pagination {
        margin-top: 1.5rem;
    }

    @media (max-width: 767.98px) {

        .cms-form-grid,
        .cms-add-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
