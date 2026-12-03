<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
<style>
@verbatim
:root {
    --tb-navy: #00105B;
    --tb-violet: #6061B6;
    --tb-lavender: #C9B5E0;
    --tb-cream: #FCF9EC;
    --tb-paper: #FFFFFF;
    --tb-sand: #F7F6F2;
    --tb-ink: #222222;
    --tb-muted: #777777;
    --tb-accent: #A68A64;
    --tb-line: #EAEAEA;
    --tb-container: 1320px;
    --tb-radius: 2px;
    --tb-section-y: clamp(4.5rem, 9vw, 7.5rem);
    --tb-transition: 180ms ease;
}

*,
*::before,
*::after {
    box-sizing: border-box;
}

html {
    -webkit-text-size-adjust: 100%;
    scroll-behavior: smooth;
}

body.site-body {
    margin: 0;
    background: var(--tb-cream);
    color: var(--tb-ink);
    font-family: "Source Sans 3", sans-serif;
    font-size: 1rem;
    line-height: 1.65;
    -webkit-font-smoothing: antialiased;
}

body.site-body img {
    max-width: 100%;
    height: auto;
}

body.site-body a {
    color: inherit;
}

::selection {
    background: var(--tb-lavender);
    color: var(--tb-navy);
}

:focus-visible {
    outline: 2px solid var(--tb-violet);
    outline-offset: 3px;
}

.site-container {
    width: 100%;
    max-width: var(--tb-container);
    margin-inline: auto;
    padding-inline: clamp(1rem, 4vw, 3rem);
}

.site-main {
    min-height: 50vh;
}

.skip-link {
    position: absolute;
    top: -100%;
    left: 1rem;
    z-index: 2000;
    padding: 0.65rem 1rem;
    background: var(--tb-navy);
    color: #fff;
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 0.12em;
    text-decoration: none;
    text-transform: uppercase;
}

.skip-link:focus {
    top: 1rem;
    color: #fff;
}

.site-eyebrow {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin: 0 0 0.75rem;
    color: var(--tb-violet);
    font-size: 0.7rem;
    font-weight: 700;
    letter-spacing: 0.18em;
    text-transform: uppercase;
}

.site-eyebrow::before {
    content: "";
    flex: 0 0 auto;
    width: 2rem;
    height: 1px;
    background: currentColor;
    opacity: 0.6;
}

.site-heading {
    margin: 0;
    color: var(--tb-ink);
    font-family: "Playfair Display", serif;
    font-weight: 600;
    line-height: 1.12;
    letter-spacing: -0.015em;
}

.site-heading--display {
    font-size: clamp(2.2rem, 5vw, 4.4rem);
}

.site-heading--section {
    margin-bottom: 1.25rem;
    font-size: clamp(1.8rem, 3.4vw, 3rem);
}

.site-section {
    padding-block: var(--tb-section-y);
}

.site-section--sand {
    background: var(--tb-sand);
}

.site-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    min-height: 2.9rem;
    padding: 0.7rem 1.25rem;
    border: 1px solid transparent;
    border-radius: var(--tb-radius);
    font-family: "Source Sans 3", sans-serif;
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.14em;
    line-height: 1;
    text-decoration: none;
    text-transform: uppercase;
    cursor: pointer;
    transition: background-color var(--tb-transition), border-color var(--tb-transition), color var(--tb-transition);
}

.site-button--primary {
    background: var(--tb-navy);
    border-color: var(--tb-navy);
    color: #fff;
}

.site-button--primary:hover,
.site-button--primary:focus-visible {
    background: var(--tb-violet);
    border-color: var(--tb-violet);
    color: #fff;
}

.site-button--outline {
    background: transparent;
    border-color: var(--tb-navy);
    color: var(--tb-navy);
}

.site-button--outline:hover,
.site-button--outline:focus-visible {
    background: var(--tb-navy);
    color: #fff;
}

.site-button--link {
    min-height: 0;
    padding: 0 0 0.2rem;
    border: 0;
    border-bottom: 1px solid currentColor;
    border-radius: 0;
    background: transparent;
    color: var(--tb-navy);
}

.site-button--link:hover,
.site-button--link:focus-visible {
    color: var(--tb-violet);
}

.site-header {
    position: sticky;
    top: 0;
    z-index: 1030;
    background: var(--tb-paper);
    border-bottom: 1px solid var(--tb-line);
}

.site-header__inner {
    display: grid;
    grid-template-columns: minmax(0, 1fr) auto minmax(0, 1fr);
    align-items: center;
    gap: 0.75rem 2.5rem;
    min-height: 4.75rem;
    padding-block: 0.75rem;
}

.site-brand {
    display: inline-flex;
    align-items: center;
    gap: 0.6rem;
    grid-column: 1;
    justify-self: start;
    min-width: 0;
    color: var(--tb-ink);
    font-family: "Playfair Display", serif;
    font-size: 1.9rem;
    font-style: italic;
    font-weight: 600;
    line-height: 1.05;
    letter-spacing: -0.015em;
    text-decoration: none;
    transition: color var(--tb-transition);
}

.site-brand:hover,
.site-brand:focus-visible {
    color: var(--tb-accent);
}

.site-brand__logo {
    display: block;
    width: auto;
    max-width: 200px;
    max-height: 48px;
    object-fit: contain;
}

.site-nav {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    grid-column: 2;
    justify-self: center;
    max-width: 100%;
    gap: 0.15rem 1.75rem;
}

.site-nav__link {
    padding: 0.35rem 0 0.4rem;
    border-bottom: 1px solid transparent;
    color: var(--tb-muted);
    font-size: 0.7rem;
    font-weight: 600;
    letter-spacing: 0.15em;
    line-height: 1.4;
    text-decoration: none;
    text-transform: uppercase;
    transition: color var(--tb-transition), border-color var(--tb-transition);
}

.site-nav__link:hover,
.site-nav__link:focus-visible {
    border-bottom-color: var(--tb-accent);
    color: var(--tb-ink);
}

.site-nav__link.is-active {
    border-bottom-color: var(--tb-accent);
    color: var(--tb-navy);
    font-weight: 700;
}

.site-account {
    display: flex;
    align-items: center;
    grid-column: 3;
    justify-self: end;
    gap: 0.75rem;
}

.site-account__link,
.site-account__toggle,
.site-account__menu-link,
.site-account__menu-button {
    color: var(--tb-muted);
    font-family: "Source Sans 3", sans-serif;
    font-size: 0.7rem;
    font-weight: 700;
    letter-spacing: 0.15em;
    text-decoration: none;
    text-transform: uppercase;
    cursor: pointer;
    transition: color var(--tb-transition), background var(--tb-transition);
}

.site-account__link,
.site-account__toggle {
    border: 0;
    background: transparent;
}

.site-account__link {
    padding: 0.5rem 0.65rem;
    border-radius: var(--tb-radius);
}

.site-account__link:hover,
.site-account__link:focus-visible {
    background: var(--tb-sand);
    color: var(--tb-ink);
}

.site-account__dropdown {
    position: relative;
}

.site-account__toggle {
    display: inline-flex;
    align-items: center;
    gap: 0.6rem;
    padding: 0.35rem 0.55rem 0.35rem 0.4rem;
    border-radius: var(--tb-radius);
    list-style: none;
    text-align: left;
}

.site-account__toggle::-webkit-details-marker {
    display: none;
}

.site-account__toggle:hover,
.site-account__toggle:focus-visible,
.site-account__dropdown[open] > .site-account__toggle {
    background: var(--tb-sand);
    color: var(--tb-ink);
}

.site-account__toggle::after {
    content: "";
    flex-shrink: 0;
    width: 0.35rem;
    height: 0.35rem;
    border-right: 1.5px solid currentColor;
    border-bottom: 1.5px solid currentColor;
    opacity: 0.7;
    transform: rotate(45deg) translateY(-1px);
    transition: transform var(--tb-transition);
}

.site-account__dropdown[open] > .site-account__toggle::after {
    transform: rotate(225deg) translateY(-1px);
}

.site-account__menu {
    position: absolute;
    top: calc(100% + 0.75rem);
    right: 0;
    z-index: 1040;
    display: grid;
    min-width: 13.5rem;
    max-width: 17rem;
    padding: 0.4rem;
    background: var(--tb-paper);
    border: 1px solid var(--tb-line);
    border-top: 2px solid var(--tb-accent);
    border-radius: var(--tb-radius);
    box-shadow: 0 1.25rem 2.5rem rgba(0, 16, 91, 0.12), 0 2px 6px rgba(0, 16, 91, 0.05);
}

.site-account__dropdown[open] > .site-account__menu {
    animation: site-account-reveal 140ms ease both;
}

@keyframes site-account-reveal {
    from {
        opacity: 0;
        transform: translateY(-4px);
    }
}

.site-account__menu-link,
.site-account__menu-button {
    display: block;
    width: 100%;
    padding: 0.6rem 0.75rem;
    border: 0;
    background: transparent;
    font-size: 0.72rem;
    letter-spacing: 0.1em;
    text-align: left;
}

.site-account__menu-link:hover,
.site-account__menu-link:focus-visible,
.site-account__menu-button:hover,
.site-account__menu-button:focus-visible {
    background: var(--tb-sand);
    color: var(--tb-navy);
}

.site-account__menu-form {
    margin: 0.35rem 0 0;
    padding-top: 0.35rem;
    border-top: 1px solid var(--tb-line);
}

.site-account__menu-button {
    color: #b42318;
}

.site-account__menu-button:hover,
.site-account__menu-button:focus-visible {
    color: #8f1b12;
}

.site-account__avatar {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    width: 2rem;
    height: 2rem;
    border: 1px solid var(--tb-line);
    border-radius: 50%;
    background: var(--tb-sand);
    color: var(--tb-navy);
    font-size: 0.68rem;
    font-weight: 700;
    letter-spacing: 0.05em;
    object-fit: cover;
}

.site-account__identity-text {
    min-width: 0;
    max-width: 10.5rem;
}

.site-account__name,
.site-account__email {
    display: block;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    text-transform: none;
    letter-spacing: normal;
}

.site-account__name {
    color: var(--tb-ink);
    font-size: 0.78rem;
    font-weight: 700;
    line-height: 1.3;
}

.site-account__email {
    color: var(--tb-muted);
    font-size: 0.66rem;
    font-weight: 400;
    line-height: 1.3;
}

.site-footer {
    padding-block: clamp(3rem, 6vw, 5rem) 1.5rem;
    background: var(--tb-paper);
    border-top: 1px solid var(--tb-line);
}

.site-footer__grid {
    display: flex;
    flex-wrap: wrap;
    gap: 2.5rem;
}

.site-footer__brand-col {
    flex: 2 1 320px;
    min-width: 0;
}

.site-footer__col {
    flex: 1 1 160px;
    min-width: 0;
}

.site-footer__brand {
    display: inline-block;
    margin-bottom: 0.75rem;
    color: var(--tb-ink);
    font-family: "Playfair Display", serif;
    font-size: 1.9rem;
    font-style: italic;
    font-weight: 600;
    line-height: 1;
    text-decoration: none;
}

.site-footer__brand:hover {
    color: var(--tb-accent);
}

.site-footer__text {
    max-width: 36ch;
    margin: 0;
    color: var(--tb-muted);
    font-size: 0.95rem;
    line-height: 1.75;
}

.site-footer__heading {
    margin: 0 0 1rem;
    color: var(--tb-ink);
    font-size: 0.7rem;
    font-weight: 700;
    letter-spacing: 0.16em;
    text-transform: uppercase;
}

.site-footer__links {
    display: grid;
    gap: 0.55rem;
    margin: 0;
    padding: 0;
    list-style: none;
}

.site-footer__link {
    color: var(--tb-muted);
    font-size: 0.92rem;
    text-decoration: none;
    transition: color var(--tb-transition);
}

.site-footer__link:hover {
    color: var(--tb-accent);
}

.site-footer__rule {
    margin: 2.5rem 0 1.25rem;
    border: 0;
    border-top: 1px solid var(--tb-line);
}

.site-footer__bottom {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    color: var(--tb-muted);
    font-size: 0.68rem;
    font-weight: 600;
    letter-spacing: 0.14em;
    text-transform: uppercase;
}

.site-footer__bottom p {
    margin: 0;
}

.site-hero {
    position: relative;
    isolation: isolate;
    overflow: hidden;
    background: var(--tb-navy);
    color: #fff;
}

.site-hero__media {
    position: absolute;
    inset: 0;
    z-index: -2;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
}

.site-hero__scrim {
    position: absolute;
    inset: 0;
    z-index: -1;
    background: linear-gradient(90deg, rgba(0, 16, 91, 0.9) 0%, rgba(0, 16, 91, 0.58) 62%, rgba(0, 16, 91, 0.38) 100%);
}

.site-hero__inner {
    position: relative;
    display: flex;
    align-items: flex-end;
    min-height: clamp(420px, 68vh, 720px);
    padding-block: clamp(4rem, 9vw, 7rem);
}

.site-hero__content {
    width: 100%;
    max-width: 760px;
}

.site-hero__eyebrow {
    margin: 0 0 0.75rem;
    color: var(--tb-lavender);
    font-size: 0.7rem;
    font-weight: 700;
    letter-spacing: 0.18em;
    text-transform: uppercase;
}

.site-hero__title {
    max-width: 18ch;
    margin: 0 0 1rem;
    color: #fff;
    font-family: "Playfair Display", serif;
    font-size: clamp(2.4rem, 5.5vw, 4.8rem);
    font-weight: 600;
    line-height: 1.04;
    letter-spacing: -0.025em;
    overflow-wrap: break-word;
}

.site-hero__deck {
    max-width: 62ch;
    margin: 0 0 1.25rem;
    color: rgba(255, 255, 255, 0.8);
    font-size: clamp(1rem, 1.5vw, 1.15rem);
    line-height: 1.65;
}

.site-hero__meta {
    margin: 0 0 1.5rem;
    color: rgba(255, 255, 255, 0.65);
    font-size: 0.7rem;
    font-weight: 600;
    letter-spacing: 0.16em;
    text-transform: uppercase;
}

.site-hero__actions {
    display: flex;
    flex-wrap: wrap;
    gap: 0.75rem;
}

.site-hero .site-button--primary {
    background: #fff;
    border-color: #fff;
    color: var(--tb-navy);
}

.site-hero .site-button--primary:hover,
.site-hero .site-button--primary:focus-visible {
    background: var(--tb-lavender);
    border-color: var(--tb-lavender);
    color: var(--tb-navy);
}

.site-hero .site-button--outline {
    border-color: rgba(255, 255, 255, 0.7);
    color: #fff;
}

.site-hero .site-button--outline:hover,
.site-hero .site-button--outline:focus-visible {
    background: #fff;
    border-color: #fff;
    color: var(--tb-navy);
}

.site-hero .site-button--link {
    color: #fff;
}

.site-hero .site-button--link:hover,
.site-hero .site-button--link:focus-visible {
    color: var(--tb-lavender);
}

.site-hero--centered .site-hero__inner {
    align-items: center;
    justify-content: center;
    text-align: center;
}

.site-hero--centered .site-hero__content {
    margin-inline: auto;
}

.site-hero--centered .site-hero__title,
.site-hero--centered .site-hero__deck {
    margin-inline: auto;
}

.site-hero--centered .site-hero__actions {
    justify-content: center;
}

.site-hero--editorial {
    background: var(--tb-paper);
    color: var(--tb-ink);
}

.site-hero--editorial .site-hero__scrim {
    background: linear-gradient(90deg, rgba(252, 249, 236, 0.98) 0%, rgba(252, 249, 236, 0.86) 55%, rgba(252, 249, 236, 0.22) 100%);
}

.site-hero--compact {
    background: var(--tb-sand);
    color: var(--tb-ink);
}

.site-hero--compact .site-hero__inner {
    min-height: auto;
    padding-block: clamp(2.5rem, 5vw, 4rem);
}

.site-hero--compact .site-hero__scrim {
    background: linear-gradient(90deg, rgba(247, 246, 242, 0.97) 0%, rgba(247, 246, 242, 0.78) 100%);
}

.site-hero--editorial .site-hero__eyebrow,
.site-hero--compact .site-hero__eyebrow {
    color: var(--tb-violet);
}

.site-hero--editorial .site-hero__title,
.site-hero--compact .site-hero__title {
    color: var(--tb-navy);
}

.site-hero--editorial .site-hero__title {
    font-size: clamp(2.2rem, 4.8vw, 4rem);
}

.site-hero--compact .site-hero__title {
    font-size: clamp(2rem, 3.6vw, 3.2rem);
}

.site-hero--editorial .site-hero__deck,
.site-hero--compact .site-hero__deck {
    color: #4b5563;
}

.site-hero--editorial .site-hero__meta,
.site-hero--compact .site-hero__meta {
    color: var(--tb-muted);
}

.site-hero--editorial .site-button--primary,
.site-hero--compact .site-button--primary {
    background: var(--tb-navy);
    border-color: var(--tb-navy);
    color: #fff;
}

.site-hero--editorial .site-button--primary:hover,
.site-hero--editorial .site-button--primary:focus-visible,
.site-hero--compact .site-button--primary:hover,
.site-hero--compact .site-button--primary:focus-visible {
    background: var(--tb-violet);
    border-color: var(--tb-violet);
    color: #fff;
}

.site-hero--editorial .site-button--outline,
.site-hero--compact .site-button--outline {
    border-color: var(--tb-navy);
    color: var(--tb-navy);
}

.site-hero--editorial .site-button--outline:hover,
.site-hero--editorial .site-button--outline:focus-visible,
.site-hero--compact .site-button--outline:hover,
.site-hero--compact .site-button--outline:focus-visible {
    background: var(--tb-navy);
    color: #fff;
}

.site-hero--editorial .site-button--link,
.site-hero--compact .site-button--link {
    color: var(--tb-navy);
}

.site-hero--editorial .site-button--link:hover,
.site-hero--editorial .site-button--link:focus-visible,
.site-hero--compact .site-button--link:hover,
.site-hero--compact .site-button--link:focus-visible {
    color: var(--tb-violet);
}

.site-rich-text {
    padding-block: var(--tb-section-y);
    background: var(--tb-paper);
}

.site-rich-text--editorial {
    background: var(--tb-sand);
    border-block: 1px solid var(--tb-line);
}

.site-rich-text__inner {
    max-width: 820px;
    margin-inline: auto;
}

.site-rich-text__heading {
    margin-bottom: 1.25rem;
}

.site-rich-text__body {
    color: #3f3f3f;
    font-size: 1.05rem;
    line-height: 1.85;
}

.site-rich-text--editorial .site-rich-text__body {
    font-size: 1.12rem;
}

.site-prose {
    color: #3f3f3f;
    font-size: 1.05rem;
    line-height: 1.85;
    overflow-wrap: anywhere;
}

.site-prose a {
    color: var(--tb-navy);
    text-underline-offset: 0.18em;
}

.site-article-list {
    padding-block: var(--tb-section-y);
}

.site-article-list__head {
    margin-bottom: clamp(1.75rem, 4vw, 3rem);
}

.site-article-list__grid {
    display: grid;
    gap: 2rem;
}

.site-article-list__grid--grid {
    grid-template-columns: repeat(3, minmax(0, 1fr));
}

.site-article-list__grid--list {
    grid-template-columns: 1fr;
}

.site-article-card {
    display: flex;
    flex-direction: column;
    height: 100%;
    min-width: 0;
    padding: clamp(1rem, 2vw, 1.25rem);
    border: 1px solid var(--tb-line);
    border-top: 3px solid var(--tb-accent);
    border-radius: var(--tb-radius);
    background: var(--tb-paper);
}

.site-article-card__media {
    overflow: hidden;
    aspect-ratio: 3 / 2;
    background: var(--tb-sand);
}

.site-article-card__media img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 350ms ease;
}

.site-article-card:hover .site-article-card__media img {
    transform: scale(1.03);
}

.site-article-card__body {
    flex: 1;
    padding-top: 1rem;
}

.site-article-card--text .site-article-card__body {
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.site-article-card__meta {
    margin: 0 0 0.4rem;
    color: var(--tb-muted);
    font-size: 0.68rem;
    font-weight: 700;
    letter-spacing: 0.14em;
    text-transform: uppercase;
}

.site-article-card__title {
    margin: 0 0 0.5rem;
    color: var(--tb-ink);
    font-family: "Playfair Display", serif;
    font-size: clamp(1.25rem, 1.8vw, 1.55rem);
    font-weight: 600;
    line-height: 1.25;
    letter-spacing: -0.01em;
    overflow-wrap: break-word;
}

.site-article-card__title a {
    color: inherit;
    text-decoration: none;
    transition: color var(--tb-transition);
}

.site-article-card__title a:hover {
    color: var(--tb-violet);
}

.site-article-card__description {
    display: -webkit-box;
    overflow: hidden;
    margin: 0;
    color: var(--tb-muted);
    font-size: 0.95rem;
    line-height: 1.65;
    -webkit-box-orient: vertical;
    -webkit-line-clamp: 3;
}

.site-article-list__grid--list .site-article-card {
    display: grid;
    grid-template-columns: minmax(180px, 260px) minmax(0, 1fr);
    gap: 1.5rem;
    align-items: start;
}

.site-article-list__grid--list .site-article-card__body {
    padding-top: 0;
}

.site-article-list__grid--list .site-article-card--text {
    display: block;
}

.site-contact {
    background: var(--tb-sand);
    border-block: 1px solid var(--tb-line);
}

.site-contact__details {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 1.25rem 2rem;
    margin: 0;
}

.site-contact__item {
    padding-top: 0.8rem;
    border-top: 1px solid var(--tb-line);
}

.site-contact__item dt {
    margin-bottom: 0.35rem;
    color: var(--tb-muted);
    font-size: 0.68rem;
    font-weight: 700;
    letter-spacing: 0.16em;
    text-transform: uppercase;
}

.site-contact__item dd {
    margin: 0;
    color: var(--tb-ink);
    font-size: 1rem;
    line-height: 1.6;
    overflow-wrap: anywhere;
}

.site-contact__item dd a {
    color: var(--tb-navy);
    text-underline-offset: 0.18em;
}

.site-contact__item dd a:hover {
    color: var(--tb-violet);
}

.site-contact-form {
    background: var(--tb-cream);
}

.site-contact-form__grid {
    display: grid;
    grid-template-columns: minmax(0, 0.8fr) minmax(0, 1.2fr);
    gap: clamp(2rem, 6vw, 5rem);
    align-items: start;
}

.site-contact-form__lead {
    max-width: 34rem;
    margin: 0;
    color: var(--tb-muted);
    font-size: 1.02rem;
    line-height: 1.7;
}

.site-contact-form__fields {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 1.25rem;
}

.site-contact-form__field {
    display: flex;
    flex-direction: column;
    gap: 0.45rem;
}

.site-contact-form__field--full {
    grid-column: 1 / -1;
}

.site-contact-form__field label {
    color: var(--tb-muted);
    font-size: 0.68rem;
    font-weight: 700;
    letter-spacing: 0.16em;
    text-transform: uppercase;
}

.site-contact-form__field label span {
    font-weight: 400;
    letter-spacing: 0;
    text-transform: none;
}

.site-contact-form__field input,
.site-contact-form__field textarea {
    width: 100%;
    padding: 0.75rem 0.9rem;
    border: 1px solid var(--tb-line);
    border-radius: var(--tb-radius);
    background: var(--tb-paper);
    color: var(--tb-ink);
    font-family: "Source Sans 3", sans-serif;
    font-size: 0.98rem;
    line-height: 1.5;
    transition: border-color var(--tb-transition);
}

.site-contact-form__field textarea {
    resize: vertical;
}

.site-contact-form__field input:focus,
.site-contact-form__field textarea:focus {
    border-color: var(--tb-violet);
    outline: none;
}

.site-contact-form__field [aria-invalid="true"] {
    border-color: #B42318;
}

.site-contact-form__error {
    margin: 0;
    color: #B42318;
    font-size: 0.82rem;
}

.site-contact-form__status {
    margin: 0 0 1.25rem;
    padding: 0.85rem 1rem;
    border-left: 3px solid var(--tb-accent);
    background: var(--tb-sand);
    color: var(--tb-ink);
    font-size: 0.92rem;
}

.site-contact-form__form .site-button {
    margin-top: 1.5rem;
}

@media (max-width: 991.98px) {
    .site-contact-form__grid {
        grid-template-columns: minmax(0, 1fr);
    }
}

@media (max-width: 575.98px) {
    .site-contact-form__fields {
        grid-template-columns: minmax(0, 1fr);
    }
}

.site-pagination {
    margin-top: 2.75rem;
}

.site-pagination .pagination {
    gap: 0.35rem;
    margin: 0;
}

.site-pagination .page-link {
    border: 1px solid var(--tb-line);
    border-radius: var(--tb-radius);
    color: var(--tb-navy);
}

.site-pagination .page-link:hover {
    background: var(--tb-sand);
    color: var(--tb-navy);
}

.site-pagination .page-item.active .page-link {
    background: var(--tb-navy);
    border-color: var(--tb-navy);
    color: #fff;
}

.site-pagination .page-item.disabled .page-link {
    color: var(--tb-muted);
}

@media (max-width: 991.98px) {
    .site-header__inner {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.75rem 1rem;
        min-height: 0;
        padding-block: 0.75rem;
    }

    .site-brand {
        flex: 1 1 auto;
        min-width: 0;
        width: auto;
        margin-right: 0;
        overflow-wrap: break-word;
    }

    .site-account {
        flex: 0 0 auto;
        margin-left: auto;
    }

    .site-nav {
        order: 3;
        width: 100%;
        padding-block: 0.6rem 0;
        border-top: 1px solid var(--tb-line);
        justify-content: flex-start;
    }

    .site-hero__inner {
        min-height: clamp(360px, 55vh, 560px);
    }

    .site-article-list__grid--grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 767.98px) {
    .site-account__email {
        display: none;
    }

    .site-account__identity-text {
        max-width: 7rem;
    }

    .site-article-list__grid--grid {
        grid-template-columns: 1fr;
    }

    .site-article-list__grid--list .site-article-card {
        grid-template-columns: 1fr;
    }

    .site-article-list__grid--list .site-article-card__media {
        aspect-ratio: 16 / 9;
    }
}

@media (max-width: 575.98px) {
    .site-brand {
        font-size: 1.45rem;
    }

    .site-brand__logo {
        max-height: 34px;
    }

    .site-account__identity-text {
        display: none;
    }

    .site-account__toggle {
        gap: 0.4rem;
        padding: 0.25rem;
    }

    .site-nav {
        gap: 0.35rem 1rem;
    }

    .site-nav__link {
        font-size: 0.66rem;
    }

    .site-hero__actions {
        flex-direction: column;
        align-items: flex-start;
    }

    .site-hero--centered .site-hero__actions {
        align-items: center;
    }

    .site-hero__actions .site-button {
        width: 100%;
    }

    .site-hero--centered .site-hero__actions .site-button {
        width: auto;
    }
}

@media (prefers-reduced-motion: reduce) {
    html {
        scroll-behavior: auto;
    }

    *,
    *::before,
    *::after {
        animation-duration: 0.01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: 0.01ms !important;
    }
}
@endverbatim
</style>
