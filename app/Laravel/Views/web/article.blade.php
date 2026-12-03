@extends('web._layouts.main')

@section('content')
    <article class="article-page">
        <div class="site-container">
            <header class="article-page__head">
                <h1 class="article-page__title">{{ $article['title'] }}</h1>

                @if (!empty($article['author']) || $article['date'] !== null)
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
                    </p>
                @endif
            </header>

            @if ($article['image_url'] !== null)
                <figure class="article-page__figure">
                    <img class="article-page__image" src="{{ $article['image_url'] }}" alt="{{ $article['image_alt'] ?? '' }}">
                </figure>
            @endif

            @if ($article['description'] !== null)
                <div class="site-prose article-page__body">{!! nl2br(e($article['description'])) !!}</div>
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
            font-family: Georgia, "Times New Roman", serif;
            font-size: 1.075rem;
            line-height: 1.9;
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
