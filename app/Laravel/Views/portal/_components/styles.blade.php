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


<style>
    .portal-articles {
        max-width: 64rem;
        margin: 0 auto;
    }

    .portal-articles__breadcrumb {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.45rem;
        margin-bottom: 1.15rem;
        color: var(--portal-muted);
        font-size: 0.68rem;
        font-weight: 700;
        letter-spacing: 0.12em;
        text-transform: uppercase;
    }

    .portal-articles__breadcrumb a {
        color: var(--portal-muted);
        text-decoration: none;
        transition: color 0.2s ease;
    }

    .portal-articles__breadcrumb a:hover {
        color: var(--portal-navy);
    }

    .portal-articles__breadcrumb [aria-current="page"] {
        overflow: hidden;
        max-width: 26rem;
        color: var(--portal-ink);
        white-space: nowrap;
        text-overflow: ellipsis;
    }

    .portal-articles__head {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        justify-content: space-between;
        gap: 1.25rem;
        padding-bottom: clamp(1.5rem, 3vw, 2.25rem);
        margin-bottom: clamp(2rem, 4vw, 2.5rem);
        border-bottom: 1px solid var(--portal-line);
    }

    .portal-articles__head-main {
        min-width: 0;
    }

    .portal-articles__title {
        margin: 0 0 0.55rem;
        color: var(--portal-ink);
        font-family: "Playfair Display SC", serif;
        font-size: clamp(1.9rem, 4vw, 3rem);
        font-weight: 700;
        line-height: 1.1;
        letter-spacing: -0.01em;
    }

    .portal-articles--show .portal-articles__title {
        font-size: clamp(2.1rem, 4.5vw, 3.4rem);
        overflow-wrap: break-word;
    }

    .portal-articles__lead {
        margin: 0;
        color: var(--portal-muted);
        font-size: 0.94rem;
        line-height: 1.6;
    }

    .portal-articles__byline {
        display: flex;
        align-items: center;
        gap: 0.8rem;
        margin-top: 1.35rem;
    }

    .portal-articles__avatar {
        display: inline-flex;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        width: 2.6rem;
        height: 2.6rem;
        border-radius: 50%;
        background-color: var(--portal-navy);
        color: #FFFFFF;
        font-size: 1.05rem;
        object-fit: cover;
    }

    .portal-articles__byline-name {
        margin: 0 0 0.15rem;
        color: var(--portal-ink);
        font-size: 0.92rem;
        font-weight: 600;
        line-height: 1.3;
    }

    .portal-articles__head-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
    }

    .portal-articles__button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.45rem;
        padding: 0.7rem 1.2rem;
        border: 1px solid var(--portal-navy);
        border-radius: 2px;
        background-color: var(--portal-navy);
        color: #FFFFFF;
        font-family: inherit;
        font-size: 0.68rem;
        font-weight: 700;
        line-height: 1;
        letter-spacing: 0.14em;
        text-decoration: none;
        text-transform: uppercase;
        cursor: pointer;
        transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease;
    }

    .portal-articles__button:hover {
        border-color: var(--portal-violet);
        background-color: var(--portal-violet);
        color: #FFFFFF;
    }

    .portal-articles__button--ghost {
        border-color: var(--portal-line);
        background-color: transparent;
        color: var(--portal-navy);
    }

    .portal-articles__button--ghost:hover {
        border-color: var(--portal-lavender);
        background-color: var(--portal-cream);
        color: var(--portal-navy);
    }

    .portal-articles__button--danger {
        border-color: #C0392B;
        background-color: #C0392B;
    }

    .portal-articles__button--danger:hover {
        border-color: #A93226;
        background-color: #A93226;
    }

    .portal-articles__list {
        display: grid;
        gap: 1rem;
        padding: 0;
        margin: 0;
        list-style: none;
    }

    .portal-articles__item {
        display: grid;
        grid-template-columns: 10rem minmax(0, 1fr);
        gap: clamp(1rem, 3vw, 1.5rem);
        align-items: start;
        padding: clamp(1.3rem, 3vw, 1.75rem);
        border: 1px solid var(--portal-line);
        border-top: 3px solid var(--portal-gold);
        border-radius: 2px;
        background-color: var(--portal-paper);
        box-shadow: 0 1px 2px rgba(34, 34, 34, 0.04), 0 12px 32px rgba(34, 34, 34, 0.05);
        transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
    }

    .portal-articles__item:hover {
        border-color: #E3D4BC;
        box-shadow: 0 2px 4px rgba(34, 34, 34, 0.05), 0 18px 44px rgba(34, 34, 34, 0.08);
        transform: translateY(-2px);
    }

    .portal-articles__item--text {
        grid-template-columns: minmax(0, 1fr);
    }

    .portal-articles__thumb {
        display: block;
        overflow: hidden;
        aspect-ratio: 4 / 3;
        background-color: var(--portal-sand);
    }

    .portal-articles__thumb img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.35s ease;
    }

    .portal-articles__item:hover .portal-articles__thumb img {
        transform: scale(1.04);
    }

    .portal-articles__body {
        min-width: 0;
    }

    .portal-articles__meta {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.5rem;
        margin: 0;
        color: var(--portal-muted);
        font-size: 0.66rem;
        font-weight: 700;
        letter-spacing: 0.16em;
        text-transform: uppercase;
    }

    .portal-articles__item-title {
        margin: 0.5rem 0 0;
        font-family: "Playfair Display", serif;
        font-size: 1.4rem;
        font-weight: 600;
        line-height: 1.25;
    }

    .portal-articles__item-title a {
        color: var(--portal-ink);
        text-decoration: none;
        transition: color 0.2s ease;
    }

    .portal-articles__item-title a:hover {
        color: var(--portal-gold);
    }

    .portal-articles__item-description {
        display: -webkit-box;
        overflow: hidden;
        margin: 0.6rem 0 0;
        color: var(--portal-muted);
        font-size: 0.9rem;
        line-height: 1.6;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 2;
    }

    .portal-articles__actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 1.35rem;
        margin-top: 1.1rem;
        padding-top: 0.9rem;
        border-top: 1px solid var(--portal-line);
    }

    .portal-articles__actions form {
        margin: 0;
    }

    .portal-articles__action {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0;
        border: 0;
        background: none;
        color: var(--portal-navy);
        font-family: inherit;
        font-size: 0.68rem;
        font-weight: 700;
        letter-spacing: 0.14em;
        line-height: 1;
        text-decoration: none;
        text-transform: uppercase;
        cursor: pointer;
        transition: color 0.2s ease;
    }

    .portal-articles__action i {
        font-size: 0.85rem;
        opacity: 0.7;
        transition: opacity 0.2s ease;
    }

    .portal-articles__action:hover i {
        opacity: 1;
    }

    .portal-articles__action:hover {
        color: var(--portal-gold);
    }

    .portal-articles__action--danger {
        color: #C0392B;
    }

    .portal-articles__action--danger:hover {
        color: #A93226;
    }

    .portal-articles__empty {
        padding: clamp(2.5rem, 6vw, 4rem) clamp(1.5rem, 5vw, 3.5rem);
        border: 1px dashed #DDD5C3;
        border-radius: 2px;
        background: linear-gradient(180deg, var(--portal-paper), #FDFBF4);
        text-align: center;
    }

    .portal-articles__empty i {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 3.5rem;
        height: 3.5rem;
        border-radius: 50%;
        background-color: var(--portal-cream);
        color: var(--portal-gold);
        font-size: 1.5rem;
    }

    .portal-articles__empty-title {
        margin: 0.8rem 0 0.3rem;
        color: var(--portal-ink);
        font-family: "Playfair Display", serif;
        font-size: 1.3rem;
        font-weight: 600;
    }

    .portal-articles__empty-text {
        margin: 0;
        color: var(--portal-muted);
        font-size: 0.9rem;
    }

    .portal-articles__empty-actions {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 0.75rem;
        margin-top: 1.2rem;
    }

    .portal-articles__pagination {
        margin-top: 2rem;
    }

    .portal-articles__pagination .pagination {
        --bs-pagination-color: var(--portal-navy);
        --bs-pagination-bg: var(--portal-paper);
        --bs-pagination-border-color: var(--portal-line);
        --bs-pagination-hover-color: var(--portal-violet);
        --bs-pagination-hover-bg: var(--portal-cream);
        --bs-pagination-hover-border-color: var(--portal-lavender);
        --bs-pagination-focus-color: var(--portal-violet);
        --bs-pagination-focus-bg: var(--portal-cream);
        --bs-pagination-focus-box-shadow: 0 0 0 3px rgba(96, 97, 182, 0.15);
        --bs-pagination-active-bg: var(--portal-navy);
        --bs-pagination-active-border-color: var(--portal-navy);
        --bs-pagination-disabled-color: #B9B4A7;
        gap: 0.25rem;
    }

    .portal-articles__pagination .page-link {
        border-radius: 2px;
        font-size: 0.78rem;
        font-weight: 600;
    }

    .portal-articles__panel {
        padding: clamp(1.5rem, 4vw, 2.5rem);
        border: 1px solid var(--portal-line);
        border-top: 3px solid var(--portal-gold);
        border-radius: 2px;
        background-color: var(--portal-paper);
        box-shadow: 0 1px 2px rgba(34, 34, 34, 0.04), 0 12px 32px rgba(34, 34, 34, 0.05);
    }

    .portal-articles__editor {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 19rem;
        gap: clamp(1.25rem, 3vw, 1.75rem);
        align-items: start;
    }

    .portal-articles__main {
        min-width: 0;
    }

    .portal-articles__side {
        position: sticky;
        top: 5.25rem;
        display: grid;
        gap: 1rem;
    }

    .portal-articles__side .portal-articles__panel {
        padding: 1.35rem;
    }

    .portal-articles__side-title {
        margin: 0 0 0.9rem;
        color: var(--portal-navy);
        font-size: 0.66rem;
        font-weight: 700;
        letter-spacing: 0.16em;
        text-transform: uppercase;
    }

    .portal-articles__side-actions {
        display: grid;
        gap: 0.65rem;
    }

    .portal-articles__side-actions .portal-articles__save {
        width: 100%;
    }

    .portal-articles__side-actions .portal-articles__cancel {
        text-align: center;
    }

    .portal-articles__form-grid {
        display: grid;
        gap: 1.4rem;
        max-width: 48rem;
    }

    .portal-articles__field {
        display: grid;
        gap: 0.45rem;
    }

    .portal-articles__field .portal-label {
        margin: 0;
    }

    .portal-articles__field .form-control {
        padding: 0.75rem 0.9rem;
        border: 1px solid #ded9c9;
        border-radius: 2px;
        background-color: #FFFFFF;
        color: #1f2937;
        font-size: 0.95rem;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .portal-articles__field .form-control:hover {
        border-color: var(--portal-lavender);
    }

    .portal-articles__field .form-control:focus {
        border-color: var(--portal-violet);
        box-shadow: 0 0 0 3px rgba(96, 97, 182, 0.15);
        outline: none;
    }

    .portal-articles__field .form-control.is-invalid {
        border-color: #C0392B;
    }

    .portal-articles__field .form-control.is-invalid:focus {
        box-shadow: 0 0 0 3px rgba(192, 57, 43, 0.12);
    }

    .portal-articles__field textarea.form-control {
        min-height: 12rem;
        resize: vertical;
    }

    .portal-articles__field input[type="file"].form-control {
        padding: 0.45rem 0.5rem;
        color: var(--portal-muted);
        font-size: 0.82rem;
    }

    .portal-articles__field input[type="file"].form-control::file-selector-button {
        margin: -0.45rem 0.75rem -0.45rem -0.5rem;
        padding: 0.55rem 0.85rem;
        border: 0;
        border-right: 1px solid #ded9c9;
        background-color: var(--portal-sand);
        color: var(--portal-navy);
        font-family: inherit;
        font-size: 0.64rem;
        font-weight: 700;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        cursor: pointer;
        transition: background-color 0.2s ease, color 0.2s ease;
    }

    .portal-articles__field input[type="file"].form-control::file-selector-button:hover {
        background-color: var(--portal-cream);
        color: var(--portal-violet);
    }

    .portal-articles .ck.ck-editor__top .ck-sticky-panel .ck-toolbar {
        border: 1px solid #ded9c9;
        border-bottom: 0;
        border-radius: 2px 2px 0 0;
        background-color: var(--portal-sand);
    }

    .portal-articles .ck.ck-editor__main>.ck-editor__editable {
        min-height: 18rem;
        border: 1px solid #ded9c9;
        border-radius: 0 0 2px 2px;
        background-color: #FFFFFF;
        box-shadow: none;
    }

    .portal-articles .ck-editor__editable_inline {
        min-height: 18rem;
    }

    .portal-articles .ck.ck-editor__main>.ck-editor__editable.ck-focused {
        border-color: var(--portal-violet);
        box-shadow: 0 0 0 3px rgba(96, 97, 182, 0.15);
    }

    .portal-articles .ck.ck-content {
        color: var(--portal-ink);
        font-family: "Source Sans 3", sans-serif;
        font-size: 0.95rem;
        line-height: 1.7;
    }

    .portal-articles .ck.ck-button:focus-visible {
        outline: 2px solid var(--portal-violet);
        outline-offset: 2px;
    }

    .portal-articles__current-image {
        overflow: hidden;
        margin-bottom: 1rem;
        border: 1px solid var(--portal-line);
        background-color: var(--portal-sand);
    }

    .portal-articles__current-image img {
        display: block;
        width: 100%;
        aspect-ratio: 4 / 3;
        object-fit: cover;
    }

    .portal-articles__save {
        padding: 0.8rem 1.5rem;
        border: 1px solid var(--portal-navy);
        border-radius: 2px;
        background-color: var(--portal-navy);
        color: #FFFFFF;
        font-family: inherit;
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        cursor: pointer;
        transition: background-color 0.2s ease, border-color 0.2s ease;
    }

    .portal-articles__save:hover {
        border-color: var(--portal-violet);
        background-color: var(--portal-violet);
        color: #FFFFFF;
    }

    .portal-articles__cancel {
        color: var(--portal-muted);
        font-size: 0.82rem;
        text-decoration: none;
        transition: color 0.2s ease;
    }

    .portal-articles__cancel:hover {
        color: var(--portal-navy);
    }

    .portal-articles__figure {
        overflow: hidden;
        margin: 0 0 clamp(1.75rem, 4vw, 2.5rem);
        border: 1px solid var(--portal-line);
        background-color: var(--portal-sand);
    }

    .portal-articles__image {
        display: block;
        width: 100%;
        aspect-ratio: 16 / 9;
        object-fit: cover;
    }

    .portal-articles__body-copy {
        max-width: 780px;
        margin-inline: auto;
        color: #333;
        font-family: "Source Sans 3", sans-serif;
        font-size: 1.075rem;
        line-height: 1.9;
    }

    .portal-articles__body-copy>p:first-of-type::first-letter {
        float: left;
        margin: 0.08em 0.12em 0 0;
        color: var(--portal-gold);
        font-family: "Playfair Display SC", serif;
        font-size: 3.9em;
        font-weight: 700;
        line-height: 0.78;
    }

    .portal-articles__body-copy p {
        margin: 0 0 1.5rem;
    }

    .portal-articles__body-copy h1,
    .portal-articles__body-copy h2,
    .portal-articles__body-copy h3,
    .portal-articles__body-copy h4 {
        margin: 2.5rem 0 1rem;
        color: var(--portal-navy);
        font-family: "Playfair Display SC", serif;
        font-weight: 700;
        line-height: 1.15;
    }

    .portal-articles__body-copy h1 {
        font-size: clamp(1.6rem, 3vw, 2rem);
    }

    .portal-articles__body-copy h2 {
        font-size: clamp(1.3rem, 2.5vw, 1.75rem);
    }

    .portal-articles__body-copy h3,
    .portal-articles__body-copy h4 {
        font-size: 1.3rem;
    }

    .portal-articles__body-copy ul,
    .portal-articles__body-copy ol {
        margin: 0 0 1.5rem;
        padding-left: 1.4rem;
    }

    .portal-articles__body-copy li {
        margin-bottom: 0.4rem;
    }

    .portal-articles__body-copy blockquote {
        margin: 2rem 0;
        padding: 1rem 1.5rem;
        border-left: 3px solid var(--portal-navy);
        background: var(--portal-cream);
        color: var(--portal-navy);
        font-size: 1.15rem;
        font-style: italic;
    }

    .portal-articles__body-copy a {
        color: var(--portal-navy);
        text-underline-offset: 0.18em;
    }

    .portal-articles__body-copy img {
        max-width: 100%;
        height: auto;
        margin: 1.5rem 0;
    }

    .portal-articles__body-copy hr {
        margin: 2rem 0;
        border: 0;
        border-top: 1px solid var(--portal-line);
    }

    .portal-articles__footer {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-top: 2.5rem;
        padding-top: 1.25rem;
        border-top: 1px solid var(--portal-line);
    }

    .portal-articles__back {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        color: var(--portal-navy);
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.14em;
        text-decoration: none;
        text-transform: uppercase;
        transition: color 0.2s ease;
    }

    .portal-articles__back:hover {
        color: var(--portal-violet);
    }

    .portal-articles__danger {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 1.25rem;
        margin-top: 3rem;
        padding: 1.4rem clamp(1.2rem, 3vw, 1.75rem);
        border: 1px solid #E7C3C3;
        border-left: 3px solid #C0392B;
        background-color: #FDF7F7;
    }

    .portal-articles__danger-title {
        margin: 0 0 0.2rem;
        color: #8A2B2B;
        font-size: 0.68rem;
        font-weight: 700;
        letter-spacing: 0.14em;
        text-transform: uppercase;
    }

    .portal-articles__danger-text {
        margin: 0;
        color: var(--portal-muted);
        font-size: 0.86rem;
        line-height: 1.5;
    }

    .portal-articles__danger .portal-articles__button {
        flex-shrink: 0;
    }

    .portal-articles__breadcrumb a:focus-visible,
    .portal-articles__button:focus-visible,
    .portal-articles__action:focus-visible,
    .portal-articles__save:focus-visible,
    .portal-articles__cancel:focus-visible,
    .portal-articles__back:focus-visible,
    .portal-articles__thumb:focus-visible,
    .portal-articles__item-title a:focus-visible,
    .portal-articles__field .form-control:focus-visible,
    .portal-modal .btn-close:focus-visible {
        outline: 2px solid var(--portal-violet);
        outline-offset: 3px;
    }

    .portal-modal .modal-content {
        border: 1px solid var(--portal-line);
        border-top: 3px solid #C0392B;
        border-radius: 2px;
        box-shadow: 0 18px 48px rgba(34, 34, 34, 0.16);
    }

    .portal-modal .modal-header {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        padding: 1.5rem 1.5rem 1rem;
        border-bottom: 0;
    }

    .portal-modal__icon {
        display: inline-flex;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        width: 2.6rem;
        height: 2.6rem;
        border-radius: 50%;
        background-color: #FBECEC;
        color: #C0392B;
        font-size: 1.15rem;
    }

    .portal-modal__copy {
        min-width: 0;
    }

    .portal-modal__title {
        margin: 0 0 0.35rem;
        color: var(--portal-ink);
        font-family: "Playfair Display SC", serif;
        font-size: 1.35rem;
        font-weight: 700;
        line-height: 1.2;
    }

    .portal-modal__text {
        margin: 0;
        color: var(--portal-muted);
        font-size: 0.9rem;
        line-height: 1.6;
    }

    .portal-modal__text strong {
        overflow-wrap: anywhere;
        color: var(--portal-ink);
        font-weight: 600;
    }

    .portal-modal .btn-close {
        flex-shrink: 0;
        margin-left: auto;
    }

    .portal-modal .modal-footer {
        gap: 0.65rem;
        padding: 0 1.5rem 1.5rem;
        border-top: 0;
    }

    .portal-modal .modal-footer form {
        margin: 0;
    }

    .portal-modal .modal-footer .portal-articles__button {
        min-height: 2.7rem;
    }

    @media (max-width: 991.98px) {
        .portal-articles__editor {
            grid-template-columns: minmax(0, 1fr);
        }

        .portal-articles__side {
            position: static;
        }
    }

    @media (max-width: 575.98px) {
        .portal-articles__head {
            align-items: flex-start;
        }

        .portal-articles__byline {
            align-items: flex-start;
        }

        .portal-articles__item {
            grid-template-columns: minmax(0, 1fr);
        }

        .portal-articles__thumb {
            aspect-ratio: 16 / 9;
        }

        .portal-articles__footer,
        .portal-articles__danger {
            align-items: flex-start;
        }

        .portal-articles__breadcrumb [aria-current="page"] {
            max-width: 100%;
            white-space: normal;
        }

        .portal-articles .ck.ck-editor__main>.ck-editor__editable,
        .portal-articles .ck-editor__editable_inline {
            min-height: 15rem;
        }
    }

    @media (prefers-reduced-motion: reduce) {

        .portal-articles *,
        .portal-articles *::before,
        .portal-articles *::after,
        .portal-modal *,
        .portal-modal *::before,
        .portal-modal *::after {
            transition-duration: 0.01ms !important;
            animation-duration: 0.01ms !important;
        }

        .portal-articles__item:hover {
            transform: none;
        }

        .portal-articles__item:hover .portal-articles__thumb img {
            transform: none;
        }
    }
</style>
