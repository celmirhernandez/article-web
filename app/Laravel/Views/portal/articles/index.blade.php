@extends('portal._layouts.main')

@section('portal-content')
    <div class="portal-articles">
        <header class="portal-articles__head">
            <p class="portal-eyebrow">Member Portal</p>
            <h1 class="portal-articles__title">My Articles</h1>
            <p class="portal-articles__lead">Stories you've published in the journal.</p>
        </header>

        @if ($articles->isEmpty())
            <div class="portal-articles__empty">
                <i class="bi bi-journal-text" aria-hidden="true"></i>
                <p class="portal-articles__empty-title">No articles yet</p>
                <p class="portal-articles__empty-text">Once you publish a story, it will appear here.</p>
                <a class="portal-articles__empty-link" href="{{ route('web.articles') }}">Browse the journal</a>
            </div>
        @else
            <ul class="portal-articles__list">
                @foreach ($articles as $article)
                    <li class="portal-articles__item">
                        @if (!empty($article['date']))
                            <p class="portal-articles__meta">
                                @if (!empty($article['date_time']))
                                    <time datetime="{{ $article['date_time'] }}">{{ $article['date'] }}</time>
                                @else
                                    {{ $article['date'] }}
                                @endif
                            </p>
                        @endif

                        <h2 class="portal-articles__item-title">
                            <a href="{{ $article['url'] }}">{{ $article['title'] }}</a>
                        </h2>

                        @if (!empty($article['description']))
                            <p class="portal-articles__item-description">{{ $article['description'] }}</p>
                        @endif
                    </li>
                @endforeach
            </ul>

            @if ($articles->hasPages())
                <div class="portal-articles__pagination">
                    {{ $articles->links('pagination::bootstrap-5') }}
                </div>
            @endif
        @endif
    </div>
@endsection

@section('portal-styles')
    <style>
        .portal-articles {
            max-width: 60rem;
            margin: 0 auto;
        }

        .portal-articles__head {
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

        .portal-articles__list {
            display: grid;
            gap: 1rem;
            padding: 0;
            margin: 0;
            list-style: none;
        }

        .portal-articles__item {
            padding: clamp(1.4rem, 3vw, 2rem);
            border: 1px solid var(--portal-line);
            border-top: 3px solid var(--portal-gold);
            border-radius: 2px;
            background-color: var(--portal-paper);
            box-shadow: 0 1px 2px rgba(34, 34, 34, 0.04), 0 12px 32px rgba(34, 34, 34, 0.05);
        }

        .portal-articles__meta {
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
            margin: 0 0 1.2rem;
            color: var(--portal-muted);
            font-size: 0.9rem;
        }

        .portal-articles__empty-link {
            display: inline-flex;
            padding: 0.7rem 1.2rem;
            border: 1px solid var(--portal-navy);
            border-radius: 2px;
            background-color: var(--portal-navy);
            color: #FFFFFF;
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-decoration: none;
            text-transform: uppercase;
            transition: background-color 0.2s ease, border-color 0.2s ease;
        }

        .portal-articles__empty-link:hover {
            border-color: var(--portal-violet);
            background-color: var(--portal-violet);
        }

        .portal-articles__pagination {
            margin-top: 2rem;
        }

        .portal-articles__item-title a:focus-visible,
        .portal-articles__empty-link:focus-visible {
            outline: 2px solid var(--portal-violet);
            outline-offset: 3px;
        }
    </style>
@endsection
