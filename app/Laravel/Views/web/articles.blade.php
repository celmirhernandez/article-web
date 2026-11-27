@extends('web._layouts.main')
@section('content')
    @if ($site_username)
        @if ($sections->isNotEmpty())
            <div class="home-page">
                @foreach ($sections as $section)
                    @include(\App\Laravel\Models\PageSection::publicView($section->type), [
                        'section' => $section,
                        'article' => $section_articles[$section->content['article_id'] ?? null] ?? null,
                        'site_username' => $site_username,
                        'site_user_id' => $site_user_id,
                    ])
                @endforeach
            </div>
        @endif
    @else
    <section class="articles-masthead">
        <div class="container">
            <div class="masthead-meta">
                <span>{{ $website_name }}</span>
            </div>
            <div class="row g-4 g-lg-5 align-items-center masthead-body">
                <div class="col-lg-7">
                    <span class="masthead-kicker">Articles &middot; The Reading Room</span>
                    <h1 class="masthead-title">
                        Stories for the <em>curious</em> mind.
                    </h1>
                    <p class="masthead-deck">
                        Lorem ipsum dolor sit amet consectetur adipiscing elit
                    </p>
                    <div class="masthead-actions">
                        <a href="#latest-articles" class="masthead-cta">
                            Browse the latest
                            <span class="masthead-cta-arrow" aria-hidden="true">&darr;</span>
                        </a>
                        <span class="masthead-note">12 new stories this month</span>
                    </div>
                </div>
                <div class="col-lg-5">
                    <figure class="masthead-cover">
                        <div class="masthead-cover-frame">
                            <img src="{{ asset('assets/images/home-image-1.jpg') }}" alt="Cover story image placeholder"
                                class="masthead-cover-image" width="1200" height="900">
                        </div>
                        <figcaption class="masthead-cover-caption">
                            <span class="masthead-cover-kicker">Cover Story</span>
                            <span class="masthead-cover-title">
                                Lorem ipsum dolor sit amet consectetur adipiscing elit
                            </span>
                        </figcaption>
                    </figure>
                </div>
            </div>
        </div>
    </section>

    <section class="editorial-section" id="trending-articles">
        <div class="container">
            <div class="chapter-head">
                <span class="chapter-index" aria-hidden="true">01</span>
                <div>
                    <span class="chapter-kicker">The Briefing</span>
                    <h2 class="chapter-title">Trending Articles</h2>
                </div>


                <div class="chapter-tools">
                    <span class="chapter-meta d-none d-sm-inline">Featured stories</span>
                    <div class="chapter-nav">
                        <button type="button" class="chapter-nav-btn" data-bs-target="#articles-carousel"
                            data-bs-slide="prev" aria-label="Previous articles">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        </button>
                        <button type="button" class="chapter-nav-btn" data-bs-target="#articles-carousel"
                            data-bs-slide="next" aria-label="Next articles">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        </button>
                    </div>
                </div>
            </div>
            <div id="articles-carousel" class="carousel slide" data-bs-ride="false" data-bs-interval="false">
                <div class="carousel-inner">
                    @foreach ($carousel_articles as $article)
                        <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                            <div class="row g-4 g-xl-5">
                                <div class="col-lg-8">
                                    <article class="briefing-lead">
                                        <a href="{{ route('web.article') }}" class="briefing-image-link">
                                            <img src="{{ asset($article['image']) }}" alt="{{ $article['title'] }}"
                                                class="briefing-image" loading="{{ $loop->first ? 'eager' : 'lazy' }}">
                                            <span class="briefing-badge">Featured</span>
                                        </a>
                                        <div class="briefing-body">
                                            <span class="briefing-kicker">Editor's selection</span>
                                            <h3 class="briefing-title">
                                                <a href="{{ route('web.article') }}">{{ $article['title'] }}</a>
                                            </h3>
                                            <p class="briefing-excerpt">
                                                {{ $article['excerpt'] }}
                                            </p>
                                            <a href="{{ route('web.article') }}" class="briefing-link">
                                                Read the story <span aria-hidden="true">&rarr;</span>
                                            </a>
                                        </div>
                                    </article>
                                </div>
                                <div class="col-lg-4">
                                    <aside class="briefing-list">
                                        <div class="briefing-list-head">
                                            <span>Also in this issue</span>
                                            <span>{{ count($article['sub_articles']) }} stories</span>
                                        </div>
                                        @foreach ($article['sub_articles'] as $sub_article)
                                            <article class="briefing-item">
                                                <span class="briefing-number"
                                                    aria-hidden="true">{{ '0' . $loop->index + 1 }}</span>
                                                <div>
                                                    <span class="briefing-category">{{ $sub_article['category'] }}</span>
                                                    <h3 class="briefing-item-title">
                                                        <a href="{{ route('web.article') }}">
                                                            {{ $sub_article['title'] }}
                                                        </a>
                                                    </h3>
                                                    <span class="briefing-excerpt">{{ $sub_article['excerpt'] }}</span>
                                                    <span class="briefing-time">{{ $sub_article['read_time'] }}</span>
                                                </div>
                                            </article>
                                        @endforeach
                                    </aside>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <hr class="mx-5">

    @include('web._components.body-articles')
    @endif
@endsection

@section('page-style')
    <style>
        .articles-masthead {
            padding-bottom: 4.5rem;
        }

        .masthead-meta {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.65rem 1rem;
            padding: 0.9rem 0;
            border-top: 2px solid #00105B;
            border-bottom: 1px solid rgba(0, 16, 91, 0.22);
            color: #6061B6;
            font-size: 0.68rem;
            font-weight: 600;
            letter-spacing: 0.14em;
            text-transform: uppercase;
        }

        .masthead-meta-date {
            margin-left: auto;
            color: #6c757d;
        }

        .masthead-body {
            padding-top: clamp(2.5rem, 6vw, 4.5rem);
        }

        .masthead-kicker {
            display: inline-flex;
            align-items: center;
            gap: 0.65rem;
            margin-bottom: 1.1rem;
            color: #6061B6;
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.18em;
            text-transform: uppercase;
        }

        .masthead-kicker::before {
            content: "";
            width: 34px;
            height: 1px;
            background-color: #6061B6;
        }

        .masthead-title {
            max-width: 12ch;
            margin: 0 0 1.5rem;
            color: #00105B;
            font-family: "Playfair Display SC", serif;
            font-size: clamp(2.6rem, 6vw, 4.8rem);
            font-weight: 700;
            line-height: 1.02;
            letter-spacing: -0.015em;
        }

        .masthead-title em {
            color: #6061B6;
            font-style: italic;
        }

        .masthead-deck {
            max-width: 540px;
            margin: 0 0 2rem;
            color: #4b5563;
            font-size: clamp(1rem, 1.4vw, 1.1rem);
            line-height: 1.75;
        }

        .masthead-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem 1.5rem;
        }

        .masthead-cta {
            display: inline-flex;
            align-items: center;
            gap: 0.7rem;
            padding-bottom: 0.35rem;
            border-bottom: 1px solid #00105B;
            color: #00105B;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-decoration: none;
            text-transform: uppercase;
            transition: color 0.2s ease, border-color 0.2s ease;
        }

        .masthead-cta-arrow {
            transition: transform 0.2s ease;
        }

        .masthead-cta:hover {
            border-color: #6061B6;
            color: #6061B6;
        }

        .masthead-cta:hover .masthead-cta-arrow {
            transform: translateY(3px);
        }

        .masthead-note {
            color: #6c757d;
            font-size: 0.78rem;
            letter-spacing: 0.03em;
        }

        .masthead-cover {
            position: relative;
            max-width: 470px;
            margin: 0 0 0 auto;
            padding: 0 14px 14px 0;
        }

        .masthead-cover::before {
            content: "";
            position: absolute;
            inset: 14px 0 0 14px;
            border: 1px solid #C9B5E0;
            z-index: 0;
        }

        .masthead-cover-frame {
            position: relative;
            z-index: 1;
            padding: 10px;
            border: 1px solid #e5e1d4;
            background-color: #fff;
        }

        .masthead-cover-image {
            display: block;
            width: 100%;
            height: auto;
            aspect-ratio: 4 / 3;
            object-fit: cover;
        }

        .masthead-cover-caption {
            position: relative;
            z-index: 1;
            display: flex;
            flex-direction: column;
            gap: 0.3rem;
            padding-top: 1rem;
        }

        .masthead-cover-kicker {
            color: #6061B6;
            font-size: 0.66rem;
            font-weight: 700;
            letter-spacing: 0.16em;
            text-transform: uppercase;
        }

        .masthead-cover-title {
            max-width: 32ch;
            color: #00105B;
            font-family: "Playfair Display SC", serif;
            font-size: 0.95rem;
            line-height: 1.4;
        }

        .chapter-head {
            display: flex;
            align-items: flex-end;
            gap: 1.25rem;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #00105B;
        }

        .chapter-index {
            color: #C9B5E0;
            font-family: "Playfair Display SC", serif;
            font-size: clamp(2rem, 3.5vw, 2.8rem);
            font-weight: 700;
            line-height: 0.9;
        }

        .chapter-kicker {
            display: block;
            margin-bottom: 0.25rem;
            color: #6061B6;
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.18em;
            text-transform: uppercase;
        }

        .chapter-title {
            margin: 0;
            color: #00105B;
            font-family: "Playfair Display SC", serif;
            font-size: clamp(1.4rem, 2.4vw, 2rem);
            font-weight: 700;
            line-height: 1.1;
        }

        .chapter-head>.chapter-meta {
            margin-left: auto;
        }

        .chapter-meta {
            padding-bottom: 0.25rem;
            color: #6c757d;
            font-size: 0.72rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .chapter-tools {
            display: flex;
            align-items: center;
            gap: 1.25rem;
            margin-left: auto;
        }

        .chapter-nav {
            display: flex;
            gap: 0.5rem;
            margin-left: auto;
        }

        .chapter-nav-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            border: 1px solid #C9B5E0;
            border-radius: 50%;
            background-color: #00105B;
            opacity: 1;
            transition: background-color 0.2s ease, border-color 0.2s ease;
        }

        .chapter-nav-btn:hover {
            border-color: #6061B6;
            background-color: #6061B6;
        }

        .chapter-nav-btn .carousel-control-prev-icon,
        .chapter-nav-btn .carousel-control-next-icon {
            width: 1rem;
            height: 1rem;
        }

        .editorial-section {
            padding: 3.5rem 0;
            scroll-margin-top: 5.5rem;
        }

        .briefing-lead {
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .briefing-image-link {
            position: relative;
            display: block;
            overflow: hidden;
            background-color: #e9e5d8;
        }

        .briefing-image {
            display: block;
            width: 100%;
            height: 460px;
            object-fit: cover;
            transition: transform 0.45s ease;
        }

        .briefing-image-link:hover .briefing-image {
            transform: scale(1.03);
        }

        .briefing-badge {
            position: absolute;
            top: 1rem;
            left: 1rem;
            padding: 0.4rem 0.65rem;
            background-color: #FCF9EC;
            color: #00105B;
            font-size: 0.65rem;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
        }

        .briefing-body {
            padding-top: 1.5rem;
        }

        .briefing-kicker {
            display: block;
            margin-bottom: 0.55rem;
            color: #6061B6;
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.16em;
            text-transform: uppercase;
        }

        .briefing-title {
            margin: 0 0 0.8rem;
            font-family: "Playfair Display SC", serif;
            font-size: clamp(1.6rem, 3vw, 2.35rem);
            font-weight: 700;
            line-height: 1.18;
        }

        .briefing-title a {
            color: #00105B;
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .briefing-title a:hover {
            color: #6061B6;
        }

        .briefing-excerpt {
            max-width: 660px;
            margin: 0 0 1.1rem;
            color: #4b5563;
            font-size: 0.95rem;
            line-height: 1.7;
        }

        .briefing-link {
            color: #6061B6;
            font-size: 0.82rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-decoration: none;
            text-transform: uppercase;
            transition: color 0.2s ease;
        }

        .briefing-link:hover {
            color: #00105B;
        }

        .briefing-list {
            display: flex;
            flex-direction: column;
            height: 100%;
            padding-top: 0.2rem;
        }

        .briefing-list-head {
            display: flex;
            justify-content: space-between;
            gap: 1rem;
            padding-bottom: 0.9rem;
            border-bottom: 1px solid #e5e1d4;
            color: #6c757d;
            font-size: 0.65rem;
            font-weight: 600;
            letter-spacing: 0.14em;
            text-transform: uppercase;
        }

        .briefing-item {
            display: grid;
            grid-template-columns: 2rem minmax(0, 1fr);
            gap: 0.75rem;
            padding: 1.4rem 0;
            border-bottom: 1px solid #e5e1d4;
        }

        .briefing-number {
            color: #C9B5E0;
            font-family: "Playfair Display SC", serif;
            font-size: 1.4rem;
            font-weight: 700;
            line-height: 1;
        }

        .briefing-category {
            display: block;
            margin-bottom: 0.3rem;
            color: #6061B6;
            font-size: 0.65rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        .briefing-item-title {
            margin: 0 0 0.4rem;
            font-family: "Playfair Display SC", serif;
            font-size: 1.02rem;
            font-weight: 700;
            line-height: 1.35;
        }

        .briefing-item-title a {
            color: #00105B;
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .briefing-item-title a:hover {
            color: #6061B6;
        }

        .briefing-time {
            color: #6c757d;
            font-size: 0.7rem;
            letter-spacing: 0.04em;
        }

        .briefing-list-link {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            align-self: flex-start;
            margin-top: auto;
            padding-top: 1.25rem;
            color: #00105B;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-decoration: none;
            text-transform: uppercase;
            transition: color 0.2s ease;
        }

        .briefing-list-link:hover {
            color: #6061B6;
        }

        /* =====================================
                                                                                                                                                                                                                                                                                                                           EDITOR'S NOTE STRIP
                                                                                                                                                                                                                                                                                                                        ===================================== */

        .articles-note {
            padding-bottom: 0;
        }

        .articles-note-inner {
            display: flex;
            align-items: baseline;
            justify-content: center;
            gap: 1.5rem;
            padding: 2rem 1rem;
            border-top: 1px solid #e5e1d4;
            border-bottom: 1px solid #e5e1d4;
            text-align: center;
        }

        .articles-note-label {
            color: #6061B6;
            font-size: 0.66rem;
            font-weight: 700;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .articles-note-text {
            margin: 0;
            color: #00105B;
            font-family: "Playfair Display SC", serif;
            font-size: clamp(1.1rem, 2vw, 1.45rem);
            line-height: 1.4;
        }

        /* =====================================
                                                                                                                                                                                                                                                                                                                           RESPONSIVE
                                                                                                                                                                                                                                                                                                                        ===================================== */

        @media (max-width: 991.98px) {
            .masthead-cover {
                margin: 2.5rem auto 0;
            }

            .briefing-image {
                height: 360px;
            }

            .briefing-list {
                margin-top: 1.5rem;
            }
        }

        @media (max-width: 767.98px) {
            .chapter-head {
                align-items: flex-start;
                flex-wrap: wrap;
                gap: 0.75rem 1rem;
            }

            .chapter-index {
                font-size: 1.9rem;
            }

            .chapter-index,
            .chapter-kicker {
                align-self: flex-start;
            }

            .chapter-tools,
            .chapter-head>.chapter-meta {
                width: 100%;
                margin-left: 0;
            }

            .chapter-tools {
                justify-content: space-between;
            }

            .masthead-meta-date {
                width: 100%;
                margin-left: 0;
            }

            .masthead-cover {
                max-width: 100%;
            }

            .articles-note-inner {
                flex-direction: column;
                gap: 0.65rem;
            }
        }

        @media (max-width: 575.98px) {
            .articles-masthead {
                padding-bottom: 3rem;
            }

            .masthead-meta {
                gap: 0.4rem 0.75rem;
                font-size: 0.62rem;
            }

            .masthead-title {
                font-size: clamp(2.35rem, 12vw, 3.2rem);
            }

            .masthead-cover {
                margin-top: 2rem;
                padding: 0 10px 10px 0;
            }

            .masthead-cover::before {
                inset: 10px 0 0 10px;
            }

            .briefing-image {
                height: 260px;
            }

            .briefing-item {
                grid-template-columns: 1.6rem minmax(0, 1fr);
            }

            .briefing-number {
                font-size: 1.15rem;
            }

        }
    </style>
@endsection
