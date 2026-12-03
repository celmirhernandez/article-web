@extends('web._layouts.main')

@section('content')
    <article class="article-page">
        <div class="site-container">
            <header class="article-page__head">
                <h1 class="article-page__title">{{ $article['title'] }}</h1>

                @if (!empty($article['author']) || $article['date'] !== null || !empty($article['category']))
                    <p class="article-page__meta">
                        @if (!empty($article['author']))
                            <span>By {{ $article['author'] }}</span>
                            @if ($article['date'] !== null)
                                <span aria-hidden="true">&middot;</span>
                            @endif
                        @endif

                        @if ($article['date'] !== null)
                            @if ($article['date_time'] !== null)
                                <time datetime="{{ $article['date_time'] }}">{{ $article['date'] }}</time>
                            @else
                                {{ $article['date'] }}
                            @endif
                        @endif

                        @if (!empty($article['category']))
                            @if (!empty($article['author']) || $article['date'] !== null)
                                <span aria-hidden="true">&middot;</span>
                            @endif
                            <span>{{ $article['category'] }}</span>
                        @endif
                    </p>
                @endif
            </header>

            @if ($article['image_url'] !== null)
                <figure class="article-page__figure">
                    <img class="article-page__image" src="{{ $article['image_url'] }}" alt="{{ $article['image_alt'] ?? '' }}">
                </figure>
            @endif

            @php
                $body = ($article['content'] ?? null) ?: ($article['description'] ?? null);
            @endphp
            @if ($body !== null)
                <div class="site-prose article-page__body">{!! $body !!}</div>
            @endif

            <p class="article-page__back">
                <a href="{{ route('web.articles') }}">Back to Articles</a>
            </p>
        </div>
    </article>
@endsection

@push('page-style')
    <style>
        @verbatim
        .article-page {
            padding-block: var(--tb-section-y);
            background: var(--tb-paper);
        }

        .article-page__head {
            max-width: 920px;
            margin: 0 auto 2rem;
            padding-top: 1.25rem;
            border-top: 2px solid var(--tb-navy);
        }

        .article-page__title {
            margin: 0 0 1rem;
            color: var(--tb-navy);
            font-family: "Playfair Display SC", serif;
            font-size: clamp(2rem, 4.5vw, 3.8rem);
            font-weight: 700;
            line-height: 1.08;
            letter-spacing: -0.01em;
            overflow-wrap: break-word;
        }

        .article-page__meta {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            margin: 0;
            color: var(--tb-muted);
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.14em;
            text-transform: uppercase;
        }

        .article-page__figure {
            max-width: 1040px;
            margin: 0 auto 2.5rem;
        }

        .article-page__image {
            display: block;
            width: 100%;
            aspect-ratio: 16 / 9;
            object-fit: cover;
        }

        .article-page__body {
            max-width: 780px;
            margin-inline: auto;
            color: #333;
            font-family: "Source Sans 3", sans-serif;
            font-size: 1.075rem;
            line-height: 1.9;
        }

        .article-page__body p {
            margin: 0 0 1.5rem;
        }

        .article-page__body > p:first-of-type::first-letter {
            float: left;
            margin: 0.08em 0.12em 0 0;
            color: var(--tb-accent);
            font-family: "Playfair Display SC", serif;
            font-size: 3.9em;
            font-weight: 700;
            line-height: 0.78;
        }

        .article-page__body h1,
        .article-page__body h2,
        .article-page__body h3,
        .article-page__body h4 {
            margin: 2.5rem 0 1rem;
            color: var(--tb-navy);
            font-family: "Playfair Display SC", serif;
            font-weight: 700;
            line-height: 1.15;
        }

        .article-page__body h1 {
            font-size: clamp(1.6rem, 3vw, 2rem);
        }

        .article-page__body h2 {
            font-size: clamp(1.3rem, 2.5vw, 1.75rem);
        }

        .article-page__body h3,
        .article-page__body h4 {
            font-size: 1.3rem;
        }

        .article-page__body ul,
        .article-page__body ol {
            margin: 0 0 1.5rem;
            padding-left: 1.4rem;
        }

        .article-page__body li {
            margin-bottom: 0.4rem;
        }

        .article-page__body blockquote {
            margin: 2rem 0;
            padding: 1rem 1.5rem;
            border-left: 3px solid var(--tb-navy);
            background: var(--tb-cream);
            color: var(--tb-navy);
            font-size: 1.15rem;
            font-style: italic;
        }

        .article-page__body a {
            color: var(--tb-navy);
            text-underline-offset: 0.18em;
        }

        .article-page__body img {
            max-width: 100%;
            height: auto;
            margin: 1.5rem 0;
        }

        .article-page__body hr {
            margin: 2rem 0;
            border: 0;
            border-top: 1px solid var(--tb-line);
        }

        .article-page__back {
            max-width: 780px;
            margin: 2.5rem auto 0;
        }

        .article-page__back a {
            color: var(--tb-navy);
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-decoration: none;
            text-transform: uppercase;
        }

        .article-page__back a:hover {
            color: var(--tb-violet);
        }
        @endverbatim
    </style>
@endpush
