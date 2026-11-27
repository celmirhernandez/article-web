@extends('web._layouts.main')
@section('content')
    <div class="home-page">
        @if ($site_username)
            @foreach ($sections as $section)
                @include(\App\Laravel\Models\PageSection::publicView($section->type), [
                    'section' => $section,
                    'article' => $section_articles[$section->content['article_id'] ?? null] ?? null,
                    'site_username' => $site_username ?? null,
                    'site_user_id' => $site_user_id ?? null,
                ])
            @endforeach
        @else
        <section class="home-hero" aria-labelledby="home-hero-title">
            <img src="{{ asset($home_hero['image']) }}" class="home-hero__media" width="3840" height="2160"
                fetchpriority="high">
            <div class="home-hero__scrim" aria-hidden="true"></div>
            <div class="container home-hero__inner">
                <div class="home-hero__content">
                    <p class="home-hero__category">{{ $home_hero['category'] }}</p>
                    <h1 class="home-hero__title" id="home-hero-title">
                        {{ $home_hero['title'] }}
                    </h1>
                    <p class="home-hero__deck">
                        {{ $home_hero['excerpt'] }}
                    </p>
                    <div class="home-hero__meta">
                        <span>By {{ $home_hero['author'] }}</span>
                        <span>
                            <time datetime="{{ $home_hero['date_time'] }}">{{ $home_hero['date'] }}</time>
                        </span>
                        <span>{{ $home_hero['read_time'] }}</span>
                    </div>
                    <a class="home-hero__cta" href="{{ route('web.article') }}">
                        Read Story
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>
            </div>
        </section>

        <section class="home-section home-trending" aria-labelledby="trending-title">
            <div class="container">
                <header class="home-section__head">
                    <div class="home-section__titles">
                        <p class="home-kicker">
                            <span class="home-section__index" aria-hidden="true">01</span>
                            The Briefing
                        </p>
                        <h2 class="home-section__title" id="trending-title">Trending Now</h2>
                        <p class="home-section__caption">The stories everyone&rsquo;s talking about.</p>
                    </div>
                </header>
                <div id="home-trending-carousel" class="carousel slide" data-bs-ride="false" data-bs-interval="false"
                    aria-label="Trending articles">
                    <div class="carousel-inner">
                        @foreach (array_chunk($articles, 3) as $slide)
                            <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                                <div class="row g-4 g-lg-5">
                                    @foreach ($slide as $article)
                                        <div class="col-12 col-md-6 col-lg-4">
                                            <article class="trend-card">
                                                <a class="home-card-media trend-card__media"
                                                    href="{{ route('web.article') }}" tabindex="-1" aria-hidden="true">
                                                    <img src="{{ asset($article['image']) }}" loading="lazy">
                                                </a>
                                                <div class="trend-card__body">
                                                    <p class="home-meta">
                                                        <a class="home-meta__cat"
                                                            href="{{ route('web.articles') }}">{{ $article['category'] }}</a>
                                                        <span>
                                                            <time
                                                                datetime="{{ $article['date_time'] }}">{{ $article['date'] }}</time>
                                                        </span>
                                                        <span>{{ $article['read_time'] }}</span>
                                                    </p>
                                                    <h3 class="trend-card__title">
                                                        <a href="{{ route('web.article') }}">
                                                            {{ $article['title'] }}
                                                        </a>
                                                    </h3>
                                                    <p class="trend-card__excerpt">
                                                        {{ $article['excerpt'] }}
                                                    </p>
                                                </div>
                                            </article>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="home-carousel-foot">
                        <div class="carousel-indicators home-indicators">
                            @foreach (array_chunk($articles, 3) as $slide)
                                <button type="button" data-bs-target="#home-trending-carousel"
                                    data-bs-slide-to="{{ $loop->index }}" class="{{ $loop->first ? 'active' : '' }}"
                                    {{ $loop->first ? 'aria-current=true' : '' }}
                                    aria-label="Slide {{ $loop->iteration }}"></button>
                            @endforeach
                        </div>
                        <div class="home-carousel-controls">
                            <button type="button" data-bs-target="#home-trending-carousel" data-bs-slide="prev"
                                aria-label="Previous trending articles">
                                <span aria-hidden="true">&larr;</span>
                            </button>
                            <button type="button" data-bs-target="#home-trending-carousel" data-bs-slide="next"
                                aria-label="Next trending articles">
                                <span aria-hidden="true">&rarr;</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="home-section home-latest" aria-labelledby="latest-title">
            <div class="container">
                <header class="home-section__head">
                    <div class="home-section__titles">
                        <p class="home-kicker">
                            <span class="home-section__index" aria-hidden="true">02</span>
                            New &amp; Notable
                        </p>
                        <h2 class="home-section__title" id="latest-title">Freshly Published</h2>
                        <p class="home-section__caption">New perspectives, stories, and ideas.</p>
                    </div>
                    <a class="home-text-link home-section__aside" href="{{ route('web.articles') }}">
                        Explore All Articles
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </header>
                <div class="row g-4 g-lg-5">
                    @foreach ($articles as $article)
                        <div class="col-12 col-sm-6 col-lg-4">
                            <article class="latest-card">
                                <a class="home-card-media latest-card__media" href="{{ route('web.article') }}"
                                    tabindex="-1" aria-hidden="true">
                                    <img src="{{ asset($article['image']) }}" loading="lazy">
                                </a>
                                <p class="home-meta">
                                    <a class="home-meta__cat"
                                        href="{{ route('web.articles') }}">{{ $article['category'] }}</a>
                                    <span>
                                        <time datetime="{{ $article['date_time'] }}">{{ $article['date'] }}</time>
                                    </span>
                                </p>
                                <h3 class="latest-card__title">
                                    <a href="{{ route('web.article') }}">
                                        {{ $article['title'] }}
                                    </a>
                                </h3>
                                <p class="latest-card__excerpt">
                                    {{ $article['excerpt'] }}
                                </p>
                            </article>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="home-section home-section--sand home-picks" aria-labelledby="picks-title">
            <div class="container">
                <header class="home-section__head">
                    <div class="home-section__titles">
                        <p class="home-kicker">
                            <span class="home-section__index" aria-hidden="true">03</span>
                            From the Editors
                        </p>
                        <h2 class="home-section__title" id="picks-title">Selected for You</h2>
                        <p class="home-section__caption">A collection of stories worth slowing down for.</p>
                    </div>
                </header>
                <div class="row g-4 g-lg-5">
                    <div class="col-lg-7">
                        <article class="pick-feature">
                            <a class="home-card-media pick-feature__media" href="{{ route('web.article') }}"
                                tabindex="-1" aria-hidden="true">
                                <img src="{{ asset($featured_pick['image']) }}" loading="lazy">
                            </a>
                            <p class="home-meta">
                                <a class="home-meta__cat"
                                    href="{{ route('web.articles') }}">{{ $featured_pick['category'] }}</a>
                                <span>
                                    <time
                                        datetime="{{ $featured_pick['date_time'] }}">{{ $featured_pick['date'] }}</time>
                                </span>
                            </p>
                            <h3 class="pick-feature__title">
                                <a href="{{ route('web.article') }}">
                                    {{ $featured_pick['title'] }}
                                </a>
                            </h3>
                            <p class="pick-feature__excerpt">
                                {{ $featured_pick['excerpt'] }}
                            </p>
                            <p class="home-meta pick-feature__meta">
                                <span>By {{ $featured_pick['author'] }}</span>
                                <span>{{ $featured_pick['read_time'] }}</span>
                            </p>
                        </article>
                    </div>
                    <div class="col-lg-5">
                        <div class="pick-stack">
                            @foreach ($articles as $article)
                                <article class="pick-row">
                                    <a class="home-card-media pick-row__media" href="{{ route('web.article') }}"
                                        tabindex="-1" aria-hidden="true">
                                        <img src="{{ asset($article['image']) }}" loading="lazy">
                                    </a>
                                    <div class="pick-row__body">
                                        <p class="home-meta">
                                            <a class="home-meta__cat"
                                                href="{{ route('web.articles') }}">{{ $article['category'] }}</a>
                                            <span>
                                                <time
                                                    datetime="{{ $article['date_time'] }}">{{ $article['date'] }}</time>
                                            </span>
                                        </p>
                                        <h3 class="pick-row__title">
                                            <a href="{{ route('web.article') }}">
                                                {{ $article['title'] }}
                                            </a>
                                        </h3>
                                        <a class="home-text-link" href="{{ route('web.article') }}">
                                            Read Story
                                            <span aria-hidden="true">&rarr;</span>
                                        </a>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>
        @endif
    </div>
@endsection

@section('page-style')
    <style>
        body {
            background-color: #FFFFFF;
        }

        .home-page {
            --hp-paper: #FFFFFF;
            --hp-sand: #F7F6F2;
            --hp-ink: #222222;
            --hp-muted: #777777;
            --hp-accent: #A68A64;
            --hp-line: #EAEAEA;
            --hp-section-y: clamp(4.5rem, 9vw, 7.5rem);

            background-color: var(--hp-paper);
            color: var(--hp-ink);
            font-family: "Source Sans 3", sans-serif;
            overflow-x: hidden;
        }

        .home-page h1,
        .home-page h2,
        .home-page h3 {
            font-family: "Playfair Display", serif;
            color: var(--hp-ink);
        }

        .home-page a:focus-visible,
        .home-page button:focus-visible,
        .home-page input:focus-visible {
            outline: 2px solid var(--hp-accent);
            outline-offset: 3px;
        }

        .home-kicker {
            margin: 0 0 0.65rem;
            color: var(--hp-muted);
            font-size: 0.66rem;
            font-weight: 600;
            letter-spacing: 0.2em;
            text-transform: uppercase;
        }

        /* ---------- Section rhythm ---------- */

        .home-section {
            padding: var(--hp-section-y) 0;
        }

        .home-section--sand {
            background-color: var(--hp-sand);
        }

        .home-latest,
        .home-topics {
            border-top: 1px solid var(--hp-line);
        }

        .home-section__head {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            gap: 1rem 1.5rem;
            padding-bottom: 1.25rem;
            margin-bottom: clamp(2rem, 4vw, 3rem);
            border-bottom: 1px solid var(--hp-line);
        }

        .home-section__index {
            display: inline-block;
            margin-right: 0.45rem;
            color: var(--hp-accent);
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.18em;
        }

        .home-section__titles {
            min-width: 0;
        }

        .home-section__title {
            margin: 0;
            font-size: clamp(1.85rem, 3.2vw, 2.6rem);
            font-weight: 600;
            line-height: 1.1;
            letter-spacing: -0.01em;
        }

        .home-section__caption {
            max-width: 56ch;
            margin: 0.55rem 0 0;
            color: var(--hp-muted);
            font-size: 0.95rem;
            line-height: 1.55;
        }

        .home-section__aside {
            margin-left: auto;
            align-self: flex-end;
            padding-bottom: 0.25rem;
        }

        .home-text-link {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding-bottom: 0.3rem;
            border-bottom: 1px solid var(--hp-accent);
            color: var(--hp-ink);
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.16em;
            text-decoration: none;
            text-transform: uppercase;
            transition: color 0.2s ease, gap 0.2s ease;
        }

        .home-text-link:hover {
            gap: 0.75rem;
            color: var(--hp-accent);
        }

        /* ---------- Shared editorial card parts ---------- */

        .home-card-media {
            display: block;
            overflow: hidden;
            background-color: var(--hp-sand);
        }

        .home-card-media img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.55s ease;
        }

        .home-card-media:hover img,
        .home-card-media:focus-visible img {
            transform: scale(1.04);
        }

        .home-meta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.35rem 0.7rem;
            margin: 0 0 0.6rem;
            color: var(--hp-muted);
            font-size: 0.66rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        .home-meta>*+*::before {
            content: "\00b7";
            margin-right: 0.7rem;
            color: #b5b5b5;
        }

        .home-meta__cat {
            color: var(--hp-accent);
            font-weight: 700;
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .home-meta__cat:hover {
            color: var(--hp-ink);
        }

        /* ---------- Hero ---------- */

        .home-hero {
            position: relative;
            display: flex;
            align-items: flex-end;
            min-height: clamp(32rem, 76vh, 50rem);
            overflow: hidden;
            background-color: #1b1b1b;
        }

        .home-hero__media {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center 42%;
        }

        .home-hero__scrim {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg,
                    rgba(17, 17, 17, 0.06) 0%,
                    rgba(17, 17, 17, 0.2) 45%,
                    rgba(17, 17, 17, 0.86) 100%);
        }

        .home-hero__inner {
            position: relative;
            z-index: 1;
            width: 100%;
            padding-top: clamp(6rem, 12vh, 9rem);
            padding-bottom: clamp(2rem, 6vh, 4rem);
        }

        .home-hero__content {
            max-width: 58rem;
        }

        .home-hero__category {
            display: inline-block;
            margin: 0 0 1.25rem;
            padding: 0.42rem 0.75rem;
            background-color: var(--hp-accent);
            color: #FFFFFF;
            font-size: 0.64rem;
            font-weight: 700;
            letter-spacing: 0.18em;
            text-transform: uppercase;
        }

        .home-page .home-hero__title {
            max-width: 18ch;
            margin: 0 0 1.25rem;
            color: #FFFFFF;
            font-size: clamp(2.3rem, 5.2vw, 4.6rem);
            font-weight: 600;
            line-height: 1.04;
            letter-spacing: -0.015em;
        }

        .home-hero__deck {
            max-width: 58ch;
            margin: 0 0 1.6rem;
            color: rgba(255, 255, 255, 0.82);
            font-size: clamp(0.98rem, 1.15vw, 1.1rem);
            line-height: 1.7;
        }

        .home-hero__meta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.35rem 0.85rem;
            margin: 0 0 1.6rem;
            color: rgba(255, 255, 255, 0.84);
            font-size: 0.66rem;
            letter-spacing: 0.14em;
            text-transform: uppercase;
        }

        .home-hero__meta>span+span::before {
            content: "\00b7";
            margin-right: 0.85rem;
            color: rgba(255, 255, 255, 0.4);
        }

        .home-hero__cta {
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            border: 1px solid rgba(255, 255, 255, 0.55);
            padding: 0.8rem 1.25rem;
            color: #FFFFFF;
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.18em;
            text-decoration: none;
            text-transform: uppercase;
            transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease;
        }

        .home-hero__cta span {
            transition: transform 0.2s ease;
        }

        .home-hero__cta:hover {
            background-color: #FFFFFF;
            border-color: #FFFFFF;
            color: var(--hp-ink);
        }

        .home-hero__cta:hover span {
            transform: translateX(4px);
        }

        /* ---------- Trending ---------- */

        .trend-card {
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .trend-card__media {
            aspect-ratio: 3 / 2;
            margin-bottom: 1.1rem;
        }

        .trend-card__title {
            margin: 0 0 0.6rem;
            font-size: 1.35rem;
            font-weight: 600;
            line-height: 1.3;
            letter-spacing: -0.005em;
        }

        .trend-card__title a,
        .latest-card__title a,
        .pick-feature__title a,
        .pick-row__title a {
            color: inherit;
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .trend-card__title a:hover,
        .latest-card__title a:hover,
        .pick-feature__title a:hover,
        .pick-row__title a:hover {
            color: var(--hp-accent);
        }

        .trend-card__excerpt {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            margin: 0;
            color: var(--hp-muted);
            font-size: 0.9rem;
            line-height: 1.65;
        }

        .home-carousel-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1.5rem;
            margin-top: clamp(2rem, 3.5vw, 2.75rem);
            padding-top: 1.25rem;
            border-top: 1px solid var(--hp-line);
        }

        .home-indicators {
            position: static;
            justify-content: flex-start;
            gap: 0.45rem;
            margin: 0;
            padding: 0;
        }

        .home-indicators [data-bs-target] {
            width: 2.25rem;
            height: 2px;
            margin: 0;
            border: 0;
            background-color: var(--hp-line);
            opacity: 1;
            text-indent: -999px;
            transition: background-color 0.2s ease;
        }

        .home-indicators .active {
            background-color: var(--hp-accent);
        }

        .home-carousel-controls {
            display: flex;
            gap: 0.5rem;
        }

        .home-carousel-controls button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2.6rem;
            height: 2.6rem;
            border: 1px solid var(--hp-line);
            background-color: transparent;
            color: var(--hp-ink);
            font-size: 1.05rem;
            line-height: 1;
            transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease;
        }

        .home-carousel-controls button:hover {
            border-color: var(--hp-ink);
            background-color: var(--hp-ink);
            color: #FFFFFF;
        }

        /* ---------- Latest articles ---------- */

        .latest-card {
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .latest-card__media {
            aspect-ratio: 3 / 2;
            margin-bottom: 1.2rem;
        }

        .latest-card__title {
            margin: 0 0 0.7rem;
            font-size: clamp(1.3rem, 1.7vw, 1.55rem);
            font-weight: 600;
            line-height: 1.3;
        }

        .latest-card__excerpt {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            margin: 0;
            color: var(--hp-muted);
            font-size: 0.93rem;
            line-height: 1.7;
        }

        /* ---------- Editor's picks ---------- */

        .pick-feature__media {
            aspect-ratio: 4 / 3;
            margin-bottom: 1.5rem;
        }

        .pick-feature__title {
            margin: 0 0 1rem;
            font-size: clamp(1.9rem, 3.4vw, 2.85rem);
            font-weight: 600;
            line-height: 1.14;
            letter-spacing: -0.01em;
        }

        .pick-feature__excerpt {
            max-width: 60ch;
            margin: 0 0 1.25rem;
            color: var(--hp-muted);
            font-size: 0.97rem;
            line-height: 1.75;
        }

        .pick-feature__meta {
            margin: 0;
        }

        .pick-stack {
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .pick-row {
            display: grid;
            grid-template-columns: minmax(8rem, 42%) minmax(0, 1fr);
            gap: 1.35rem;
            align-items: start;
            padding: 1.5rem 0;
            border-top: 1px solid var(--hp-line);
        }

        .pick-row:first-child {
            padding-top: 0;
            border-top: 0;
        }

        .pick-row:last-child {
            padding-bottom: 0;
        }

        .pick-row__media {
            aspect-ratio: 4 / 3;
        }

        .pick-row__title {
            margin: 0 0 0.55rem;
            font-size: 1.22rem;
            font-weight: 600;
            line-height: 1.35;
        }

        .pick-row__meta {
            margin: 0;
        }

        /* ---------- Topics ---------- */

        .topic-tile {
            display: grid;
            grid-template-columns: 1fr auto;
            grid-template-rows: auto 1fr;
            gap: 0.9rem 1rem;
            min-height: 7.25rem;
            padding: 1.25rem 1.35rem;
            border: 1px solid var(--hp-line);
            background-color: #FFFFFF;
            color: var(--hp-ink);
            text-decoration: none;
            transition: background-color 0.2s ease, border-color 0.2s ease;
        }

        .topic-tile__num {
            color: var(--hp-muted);
            font-size: 0.62rem;
            font-weight: 600;
            letter-spacing: 0.16em;
        }

        .topic-tile__arrow {
            color: var(--hp-muted);
            font-size: 0.9rem;
            line-height: 1;
            transition: color 0.2s ease, transform 0.2s ease;
        }

        .topic-tile__name {
            grid-column: 1 / -1;
            align-self: end;
            font-family: "Playfair Display", serif;
            font-size: clamp(1.15rem, 1.6vw, 1.35rem);
            font-weight: 600;
            line-height: 1.2;
        }

        .topic-tile:hover {
            border-color: var(--hp-accent);
            background-color: var(--hp-sand);
        }

        .topic-tile:hover .topic-tile__arrow {
            color: var(--hp-accent);
            transform: translateX(3px);
        }

        /* ---------- Responsive ---------- */

        @media (max-width: 991.98px) {
            .home-hero {
                min-height: 38rem;
            }

            .pick-stack {
                margin-top: 0.5rem;
            }
        }

        @media (max-width: 767.98px) {
            .home-hero {
                min-height: 30rem;
            }

            .home-hero__deck {
                font-size: 0.95rem;
            }

            .home-hero__meta {
                font-size: 0.62rem;
            }

            .trend-card {
                display: grid;
                grid-template-columns: 38% minmax(0, 1fr);
                gap: 1rem;
                align-items: start;
            }

            .trend-card__media {
                aspect-ratio: 4 / 3;
                margin-bottom: 0;
            }

            .trend-card__title {
                font-size: 1.08rem;
            }

            .trend-card__excerpt {
                display: none;
            }

            .trend-card .home-meta>span:last-child {
                display: none;
            }

            .trend-card .home-meta>*+*::before,
            .pick-row .home-meta>*+*::before {
                content: none;
                margin-right: 0;
            }

            .home-section__aside {
                margin-left: 0;
            }
        }

        @media (max-width: 575.98px) {
            .home-section {
                padding: 3.5rem 0;
            }

            .home-section__head {
                gap: 0.75rem 1rem;
            }

            .home-hero__meta {
                gap: 0.25rem 0.55rem;
            }

            .home-hero__meta>span+span::before {
                margin-right: 0.55rem;
            }

            .pick-row {
                grid-template-columns: 42% minmax(0, 1fr);
                gap: 1rem;
            }

            .pick-row__title {
                font-size: 1.05rem;
            }

            .home-carousel-foot {
                gap: 1rem;
            }
        }
    </style>
@endsection
