<style>
    .portal-articles {
        max-width: 64rem;
        margin: 0 auto;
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

    .portal-articles__title {
        margin: 0 0 0.55rem;
        color: var(--portal-ink);
        font-family: "Playfair Display SC", serif;
        font-size: clamp(1.9rem, 4vw, 3rem);
        font-weight: 700;
        line-height: 1.1;
        letter-spacing: -0.01em;
    }

    .portal-articles__lead {
        margin: 0;
        color: var(--portal-muted);
        font-size: 0.94rem;
        line-height: 1.6;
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
        margin: 0.6rem 0 0;
        color: var(--portal-muted);
        font-size: 0.9rem;
        line-height: 1.6;
    }

    .portal-articles__actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.75rem;
        margin-top: 1rem;
    }

    .portal-articles__actions form {
        margin: 0;
    }

    .portal-articles__action {
        padding: 0;
        border: 0;
        background: none;
        color: var(--portal-navy);
        font-family: inherit;
        font-size: 0.68rem;
        font-weight: 700;
        letter-spacing: 0.14em;
        text-decoration: none;
        text-transform: uppercase;
        cursor: pointer;
        transition: color 0.2s ease;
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
        padding: clamp(2rem, 5vw, 3.5rem);
        border: 1px dashed var(--portal-line);
        border-radius: 2px;
        background-color: var(--portal-paper);
        text-align: center;
    }

    .portal-articles__empty i {
        color: var(--portal-gold);
        font-size: 2rem;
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

    .portal-articles__panel {
        padding: clamp(1.5rem, 4vw, 2.5rem);
        border: 1px solid var(--portal-line);
        border-top: 3px solid var(--portal-gold);
        border-radius: 2px;
        background-color: var(--portal-paper);
        box-shadow: 0 1px 2px rgba(34, 34, 34, 0.04), 0 12px 32px rgba(34, 34, 34, 0.05);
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

    .portal-articles__current-image {
        display: grid;
        gap: 0.5rem;
        margin-bottom: 0.25rem;
    }

    .portal-articles__current-image img {
        display: block;
        width: 100%;
        max-width: 20rem;
        aspect-ratio: 4 / 3;
        border: 1px solid var(--portal-line);
        background-color: var(--portal-sand);
        object-fit: cover;
    }

    .portal-articles__form-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 1rem;
        margin-top: 0.5rem;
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
        margin: 0 0 clamp(1.75rem, 4vw, 2.5rem);
        border: 1px solid var(--portal-line);
        background-color: var(--portal-sand);
    }

    .portal-articles__image {
        display: block;
        width: 100%;
        max-height: 34rem;
        object-fit: cover;
    }

    .portal-articles__body-copy {
        max-width: 48rem;
        color: #333333;
        font-family: Georgia, "Times New Roman", serif;
        font-size: 1.05rem;
        line-height: 1.85;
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

    .portal-articles__footer form {
        margin: 0;
    }

    .portal-articles__back {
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

    .portal-articles__button:focus-visible,
    .portal-articles__action:focus-visible,
    .portal-articles__save:focus-visible,
    .portal-articles__cancel:focus-visible,
    .portal-articles__back:focus-visible,
    .portal-articles__thumb:focus-visible,
    .portal-articles__item-title a:focus-visible,
    .portal-articles__field .form-control:focus-visible {
        outline: 2px solid var(--portal-violet);
        outline-offset: 3px;
    }

    @media (max-width: 575.98px) {
        .portal-articles__head {
            align-items: flex-start;
        }

        .portal-articles__item {
            grid-template-columns: minmax(0, 1fr);
        }

        .portal-articles__thumb {
            aspect-ratio: 16 / 9;
        }

        .portal-articles__footer {
            align-items: flex-start;
        }
    }
</style>
