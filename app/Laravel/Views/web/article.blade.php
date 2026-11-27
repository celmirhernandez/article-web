@extends('web._layouts.main')

@section('page-style')
    <style>
        .article-title {
            margin: 0;
            color: #00105B;
            font-family: "Playfair Display SC", serif;
            font-size: clamp(1.6rem, 3vw, 2.5rem);
            font-weight: 700;
            line-height: 1.15;
        }

        .article-head {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 1rem;
            margin-top: 1.75rem;
            margin-bottom: 1.75rem;
            padding-bottom: 1.25rem;
            border-bottom: 1px solid #00105B;
        }

        .article-meta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: .75rem;
            color: #777;
            font-size: .8rem;
            letter-spacing: .04em;
            text-transform: uppercase;
        }

        .article-meta span+span::before {
            content: "•";
            margin-right: .75rem;
            color: #00105B;
        }

        .article-featured-image {
            width: 100%;
            aspect-ratio: 16 / 9;
            object-fit: cover;
            display: block;
            border-radius: 4px;
        }

        .article-image-caption {
            margin-top: .65rem;
            color: #888;
            font-size: .8rem;
            font-style: italic;
        }

        .article-content {
            max-width: 780px;
            margin: 2rem auto 0;
            color: #333;
            font-family: Georgia, serif;
            font-size: 1.075rem;
            line-height: 1.9;
        }

        .article-content p {
            margin-bottom: 1.5rem;
        }

        .article-content h2 {
            margin-top: 2.5rem;
            margin-bottom: 1rem;
            color: #00105B;
            font-family: "Playfair Display SC", serif;
            font-size: clamp(1.3rem, 2.5vw, 1.75rem);
            font-weight: 700;
        }

        .article-content h3 {
            margin-top: 2rem;
            margin-bottom: .75rem;
            color: #00105B;
            font-family: "Playfair Display SC", serif;
            font-size: 1.3rem;
        }

        .article-content blockquote {
            margin: 2rem 0;
            padding: 1rem 1.5rem;
            border-left: 4px solid #00105B;
            background: #f5f6fa;
            color: #00105B;
            font-size: 1.2rem;
            font-style: italic;
        }

        .article-content img {
            max-width: 100%;
            height: auto;
            margin: 1.5rem 0;
        }

        .article-content a {
            color: #00105B;
            text-decoration: underline;
        }

        .article-section {
            margin top: 1.5rem;
        }

        .article-masthead-meta {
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

        @media (max-width: 576px) {
            .article-head {
                margin-bottom: 1.25rem;
            }

            .article-content {
                font-size: 1rem;
                line-height: 1.8;
            }

            .article-content p {
                margin-bottom: 1.25rem;
            }
        }
    </style>
@endsection

@section('content')
    @php
        $articleImage = $article['image'] ?? null;
        $articleImageUrl = $articleImage
            ? (filter_var($articleImage, FILTER_VALIDATE_URL) ? $articleImage : asset($articleImage))
            : null;
    @endphp

    <section class="articles-masthead">
        <div class="container">
            <div class="article-masthead-meta">
                <span>{{ $website_name }}</span>
            </div>
        </div>
    </section>

    <section class="container article-section">
        <div class="row g-4">
            <div class="col-lg-8">
                <header class="article-head">
                    <h1 class="article-title">
                        {{ $article['title'] }}
                    </h1>
                    <div class="article-meta">
                        <span>{{ $article['category'] }}</span>
                        <span>{{ $article['date'] }}</span>
                    </div>
                    <p class="mb-0 text-secondary">
                        {{ $article['excerpt'] ?? 'An in-depth look at the stories, ideas, and developments shaping our world today.' }}
                    </p>
                </header>
                @if ($articleImageUrl)
                    <figure class="mb-0">
                        <img src="{{ $articleImageUrl }}"
                            class="article-featured-image" alt="{{ $article['title'] }}">
                    </figure>
                @endif

                <article class="article-content">
                    @if (filled($article['description'] ?? null))
                        {!! $article['description'] !!}
                    @elseif ($site_username)
                        <p>{{ $article['excerpt'] ?? 'An in-depth look at the stories, ideas, and developments shaping our world today.' }}</p>
                    @else
                        @for ($i = 0; $i < 7; $i++)
                            <p>{{ fake()->paragraph(rand(5, 9), true) }}</p>
                        @endfor
                    @endif
                </article>
            </div>

            <aside class="col-lg-4">
                @include('web._components.sidebar-articles')
            </aside>

        </div>
    </section>
@endsection
