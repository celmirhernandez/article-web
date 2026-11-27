<style>
    .editorial-sidebar {
        --es-navy: #00105B;
        --es-violet: #6061B6;
        --es-lavender: #C9B5E0;
        --es-ink: #374151;
        --es-muted: #6c757d;
        --es-line: #e6e1d1;
        --es-divider: #efede4;
        background: #fff;
        border: 1px solid var(--es-line);
        border-radius: 4px;
        padding: 0 1.4rem;
        box-shadow: 0 1px 3px rgba(0, 16, 91, 0.05);
    }

    .editorial-sidebar__section {
        padding: 1.4rem 0;
    }

    .editorial-sidebar__section:first-child {
        padding-top: 1.6rem;
    }

    .editorial-sidebar__section:last-child {
        padding-bottom: 1.6rem;
    }

    .editorial-sidebar__section+.editorial-sidebar__section {
        border-top: 1px solid var(--es-divider);
    }

    .editorial-sidebar__eyebrow {
        display: block;
        font-size: 0.66rem;
        letter-spacing: 0.16em;
        text-transform: uppercase;
        color: var(--es-muted);
        margin-bottom: 0.3rem;
    }

    .editorial-sidebar__title {
        font-family: "Playfair Display SC", serif;
        font-size: 1.08rem;
        font-weight: 700;
        line-height: 1.3;
        color: var(--es-navy);
        margin: 0 0 0.3rem;
    }

    .editorial-sidebar__caption {
        font-size: 0.82rem;
        line-height: 1.5;
        color: var(--es-muted);
        margin: 0 0 1rem;
    }

    .editorial-sidebar a:focus-visible,
    .editorial-sidebar button:focus-visible,
    .editorial-sidebar input:focus-visible {
        outline: 2px solid var(--es-violet);
        outline-offset: 2px;
    }

    /* --- Editor's Picks --- */

    .editorial-sidebar__picks {
        margin-top: 1rem;
    }

    .editorial-sidebar__pick+.editorial-sidebar__pick {
        margin-top: 0.9rem;
        padding-top: 0.9rem;
        border-top: 1px solid var(--es-divider);
    }

    .editorial-sidebar__pick-link {
        display: grid;
        grid-template-columns: 96px minmax(0, 1fr);
        gap: 0.8rem;
        align-items: start;
        text-decoration: none;
        color: inherit;
    }

    .editorial-sidebar__thumb {
        width: 96px;
        height: 72px;
        border-radius: 2px;
        overflow: hidden;
        background: #f3f1e8;
    }

    .editorial-sidebar__thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.35s ease;
    }

    .editorial-sidebar__pick-link:hover .editorial-sidebar__thumb img {
        transform: scale(1.06);
    }

    .editorial-sidebar__pick-body {
        min-width: 0;
    }

    .editorial-sidebar__pick-title {
        font-family: "Playfair Display SC", serif;
        font-size: 0.95rem;
        font-weight: 700;
        line-height: 1.4;
        color: var(--es-navy);
        margin: 0 0 0.25rem;
        transition: color 0.2s ease;
        overflow-wrap: break-word;
    }

    .editorial-sidebar__pick-link:hover .editorial-sidebar__pick-title {
        color: var(--es-violet);
    }

    .editorial-sidebar__pick-excerpt {
        font-size: 0.8rem;
        line-height: 1.45;
        color: var(--es-muted);
        margin: 0 0 0.35rem;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .editorial-sidebar__pick-meta {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        gap: 0.5rem;
        font-size: 0.67rem;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: var(--es-muted);
    }

    .editorial-sidebar__pick-cat {
        color: var(--es-violet);
        font-weight: 700;
    }

    .editorial-sidebar__pick-time {
        color: var(--es-muted);
        white-space: nowrap;
    }

    /* --- Explore Topics --- */

    .editorial-sidebar__topics {
        list-style: none;
        display: flex;
        flex-wrap: wrap;
        gap: 0.45rem;
        margin: 0.95rem 0 0;
        padding: 0;
    }

    .editorial-sidebar__topics a {
        display: inline-block;
        border: 1px solid #e0e2e9;
        border-radius: 999px;
        padding: 0.35rem 0.72rem;
        font-size: 0.76rem;
        line-height: 1.2;
        color: var(--es-ink);
        text-decoration: none;
        transition: color 0.2s ease, border-color 0.2s ease, background-color 0.2s ease;
    }

    .editorial-sidebar__topics a:hover {
        color: var(--es-navy);
        border-color: var(--es-lavender);
        background-color: #faf7fd;
    }

    /* --- Reader Favorites --- */

    .editorial-sidebar__ranked {
        list-style: none;
        counter-reset: es-rank;
        margin: 0.9rem 0 0;
        padding: 0;
    }

    .editorial-sidebar__ranked li {
        counter-increment: es-rank;
        display: grid;
        grid-template-columns: 1.8rem minmax(0, 1fr);
        column-gap: 0.7rem;
        padding: 0.7rem 0;
    }

    .editorial-sidebar__ranked li:first-child {
        padding-top: 0;
    }

    .editorial-sidebar__ranked li:last-child {
        padding-bottom: 0;
    }

    .editorial-sidebar__ranked li+li {
        border-top: 1px solid var(--es-divider);
    }

    .editorial-sidebar__ranked li::before {
        content: counter(es-rank, decimal-leading-zero);
        font-family: "Playfair Display SC", serif;
        font-size: 1.3rem;
        font-weight: 700;
        line-height: 1;
        color: var(--es-violet);
    }

    .editorial-sidebar__ranked a {
        display: block;
        font-size: 0.88rem;
        font-weight: 600;
        line-height: 1.4;
        color: var(--es-ink);
        text-decoration: none;
        overflow-wrap: break-word;
        transition: color 0.2s ease;
    }

    .editorial-sidebar__ranked a:hover {
        color: var(--es-violet);
    }

    .editorial-sidebar__ranked-time {
        display: block;
        margin-top: 0.2rem;
        font-size: 0.7rem;
        color: var(--es-muted);
    }

    /* --- From the Archive --- */

    .editorial-sidebar__archive {
        list-style: none;
        margin: 0.85rem 0 0;
        padding: 0;
    }

    .editorial-sidebar__archive li+li {
        border-top: 1px solid var(--es-divider);
    }

    .editorial-sidebar__archive a {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        padding: 0.55rem 0;
        font-size: 0.85rem;
        color: var(--es-ink);
        text-decoration: none;
        transition: color 0.2s ease;
    }

    .editorial-sidebar__archive a:hover {
        color: var(--es-violet);
    }

    .editorial-sidebar__archive-arrow {
        color: #b9bec7;
        transition: transform 0.2s ease, color 0.2s ease;
    }

    .editorial-sidebar__archive a:hover .editorial-sidebar__archive-arrow {
        color: var(--es-violet);
        transform: translateX(3px);
    }

    @media (max-width: 575.98px) {
        .editorial-sidebar {
            padding: 0 1rem;
        }

        .editorial-sidebar__pick-link {
            grid-template-columns: 84px minmax(0, 1fr);
            gap: 0.7rem;
        }

        .editorial-sidebar__thumb {
            width: 84px;
            height: 66px;
        }
    }
</style>

<aside class="editorial-sidebar" aria-label="Editorial highlights">

    {{-- A. Editor's Picks --}}
    <section class="editorial-sidebar__section" aria-labelledby="sidebar-picks-title">
        <span class="editorial-sidebar__eyebrow">The Edit</span>
        <h2 class="editorial-sidebar__title" id="sidebar-picks-title">Editor's Picks</h2>
        <p class="editorial-sidebar__caption">
            Stories worth your time, handpicked for your next read.
        </p>

        <div class="editorial-sidebar__picks">
            @foreach ($sidebar_articles as $article)
                <article class="editorial-sidebar__pick">
                    <a href="{{ $article['url'] ?? route('web.article') }}" class="editorial-sidebar__pick-link">
                        @if (filled($article['image'] ?? null))
                            <div class="editorial-sidebar__thumb">
                                <img src="{{ asset($article['image']) }}" width="96" height="72" loading="lazy">
                            </div>
                        @endif
                        <div class="editorial-sidebar__pick-body">
                            <h3 class="editorial-sidebar__pick-title">
                                {{ $article['title'] }}
                            </h3>
                            <p class="editorial-sidebar__pick-excerpt">
                                {{ $article['excerpt'] }}
                            </p>
                            <div class="editorial-sidebar__pick-meta">
                                <span class="editorial-sidebar__pick-cat">{{ $article['category'] }}</span>
                                <span class="editorial-sidebar__pick-time">{{ $article['read_time'] }}</span>
                            </div>
                        </div>
                    </a>
                </article>
            @endforeach
        </div>
    </section>

    <section class="editorial-sidebar__section" aria-labelledby="sidebar-topics-title">
        <span class="editorial-sidebar__eyebrow">Browse</span>
        <h2 class="editorial-sidebar__title" id="sidebar-topics-title">Explore Topics</h2>
        <ul class="editorial-sidebar__topics">
            @foreach (['Technology', 'Lifestyle', 'Business', 'Culture', 'Education', 'Innovation', 'Travel', 'Perspectives'] as $topic)
                <li>
                    <a href="{{ $articles_url ?? route('web.articles') }}">{{ $topic }}</a>
                </li>
            @endforeach
        </ul>
    </section>

    <section class="editorial-sidebar__section" aria-labelledby="sidebar-archive-title">
        <span class="editorial-sidebar__eyebrow">Back issues</span>
        <h2 class="editorial-sidebar__title" id="sidebar-archive-title">From the Archive</h2>
        <ul class="editorial-sidebar__archive">
            @foreach ([['2026-11', 'November 2026'], ['2026-10', 'October 2026'], ['2026-09', 'September 2026'], ['2026-08', 'August 2026'], ['2026-07', 'July 2026']] as [$value, $label])
                <li>
                    <a href="{{ $articles_url ?? route('web.articles') }}">
                        <time datetime="{{ $value }}">{{ $label }}</time>
                        <span class="editorial-sidebar__archive-arrow" aria-hidden="true">→</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </section>

</aside>
