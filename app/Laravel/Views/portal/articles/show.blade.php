@extends('portal._layouts.main')

@php
    $title = $article->title ?: 'Untitled article';
    $page_title = $title;
    $image = $article->image_path;
    $imageUrl = $image ? (filter_var($image, FILTER_VALIDATE_URL) ? $image : asset($image)) : null;
    $author = $article->user?->name ?? 'Unknown author';
    $views = number_format((int) ($article->views ?? 0));
    $created = $article->created_at?->format('M j, Y') ?? '—';
    $updated = $article->updated_at?->format('M j, Y') ?? '—';
@endphp

@section('portal-content')
    <div class="portal-article-view">
        <header class="portal-article-view__head">
            <div class="portal-article-view__intro">
                <p class="portal-eyebrow">Articles Management</p>
                <h1 class="portal-article-view__title">{{ $title }}</h1>
                @if ($article->excerpts)
                    <p class="portal-article-view__lead">{{ $article->excerpts }}</p>
                @endif
                <p class="portal-article-view__meta">
                    <span>
                        <i class="bi bi-person" aria-hidden="true"></i>
                        {{ $author }}
                    </span>
                    <span>
                        <i class="bi bi-eye" aria-hidden="true"></i>
                        {{ $views }} views
                    </span>
                    <span>
                        <i class="bi bi-calendar3" aria-hidden="true"></i>
                        Updated {{ $updated }}
                    </span>
                </p>
            </div>

            <div class="portal-article-view__actions">
                <a href="{{ route('portal.articles.edit', $article->id) }}"
                    class="portal-article-view__button portal-article-view__button--primary">
                    <i class="bi bi-pencil" aria-hidden="true"></i>
                    Edit article
                </a>
                <a href="{{ route('portal.articles.index') }}"
                    class="portal-article-view__button portal-article-view__button--ghost">
                    <i class="bi bi-arrow-left" aria-hidden="true"></i>
                    Back to articles
                </a>
            </div>
        </header>

        <div class="row g-4">
            <div class="col-lg-8">
                <article class="portal-article-view__panel">
                    @if ($imageUrl)
                        <figure class="portal-article-view__cover">
                            <img src="{{ $imageUrl }}" alt="Cover image for {{ $title }}">
                        </figure>
                    @endif

                    @if (filled($article->description))
                        <div class="portal-article-view__content">
                            {!! $article->description !!}
                        </div>
                    @else
                        <p class="portal-article-view__empty">
                            <i class="bi bi-file-earmark-text" aria-hidden="true"></i>
                            No content has been added to this article yet.
                        </p>
                    @endif
                </article>
            </div>

            <div class="col-lg-4">
                <aside class="portal-article-view__side">
                    <section class="portal-article-view__panel portal-article-view__panel--meta"
                        aria-labelledby="article-info-title">
                        <h2 class="portal-article-view__panel-title" id="article-info-title">Article info</h2>
                        <p class="portal-article-view__panel-lead">Read-only details from the article record.</p>

                        <dl class="portal-article-view__meta-list">
                            <div class="portal-article-view__meta-row">
                                <dt>Author</dt>
                                <dd>{{ $author }}</dd>
                            </div>
                            <div class="portal-article-view__meta-row">
                                <dt>Views</dt>
                                <dd>{{ $views }}</dd>
                            </div>
                            <div class="portal-article-view__meta-row">
                                <dt>Created</dt>
                                <dd>{{ $created }}</dd>
                            </div>
                            <div class="portal-article-view__meta-row">
                                <dt>Last updated</dt>
                                <dd>{{ $updated }}</dd>
                            </div>
                            <div class="portal-article-view__meta-row">
                                <dt>Status</dt>
                                <dd>
                                    <span class="portal-article-view__status">
                                        <i class="bi bi-check2-circle" aria-hidden="true"></i>
                                        Active
                                    </span>
                                </dd>
                            </div>
                        </dl>
                    </section>
                </aside>
            </div>
        </div>
    </div>
@endsection

@section('portal-styles')
    <style>
        .portal-article-view {
            max-width: 60rem;
            margin: 0 auto;
        }

        .portal-article-view__head {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            justify-content: space-between;
            gap: 1rem 2rem;
            padding-bottom: clamp(1.5rem, 3vw, 2.25rem);
            margin-bottom: clamp(2rem, 4vw, 2.5rem);
            border-bottom: 1px solid var(--portal-line);
        }

        .portal-article-view__intro {
            min-width: 0;
            max-width: 44rem;
        }

        .portal-article-view__title {
            margin: 0 0 0.55rem;
            color: var(--portal-ink);
            font-family: "Playfair Display SC", serif;
            font-size: clamp(1.9rem, 4vw, 3rem);
            font-weight: 700;
            line-height: 1.1;
            letter-spacing: -0.01em;
            overflow-wrap: anywhere;
        }

        .portal-article-view__lead {
            max-width: 38rem;
            margin: 0 0 0.9rem;
            color: var(--portal-muted);
            font-size: 0.94rem;
            line-height: 1.6;
        }

        .portal-article-view__meta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.45rem 1.15rem;
            margin: 0;
            color: var(--portal-muted);
            font-size: 0.66rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        .portal-article-view__meta span {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
        }

        .portal-article-view__meta i {
            color: var(--portal-gold);
            font-size: 0.85rem;
        }

        .portal-article-view__actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.65rem;
        }

        .portal-article-view__button {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.72rem 1.1rem;
            border: 1px solid transparent;
            border-radius: 2px;
            font-size: 0.66rem;
            font-weight: 700;
            letter-spacing: 0.13em;
            line-height: 1.2;
            text-decoration: none;
            text-transform: uppercase;
            transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease;
        }

        .portal-article-view__button--primary {
            border-color: var(--portal-navy);
            background-color: var(--portal-navy);
            color: #FFFFFF;
        }

        .portal-article-view__button--primary:hover {
            border-color: var(--portal-violet);
            background-color: var(--portal-violet);
            color: #FFFFFF;
        }

        .portal-article-view__button--ghost {
            border-color: var(--portal-line);
            background-color: transparent;
            color: var(--portal-muted);
        }

        .portal-article-view__button--ghost:hover {
            border-color: var(--portal-navy);
            background-color: var(--portal-sand);
            color: var(--portal-navy);
        }

        .portal-article-view__panel {
            padding: clamp(1.4rem, 3vw, 2rem);
            border: 1px solid var(--portal-line);
            border-top: 3px solid var(--portal-gold);
            border-radius: 2px;
            background-color: var(--portal-paper);
            box-shadow: 0 1px 2px rgba(34, 34, 34, 0.04), 0 12px 32px rgba(34, 34, 34, 0.05);
        }

        .portal-article-view__cover {
            width: 100%;
            aspect-ratio: 16 / 9;
            overflow: hidden;
            margin: 0 0 clamp(1.5rem, 3vw, 2rem);
            border: 1px solid var(--portal-line);
            border-radius: 2px;
            background-color: var(--portal-sand);
        }

        .portal-article-view__cover img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .portal-article-view__content {
            color: var(--portal-ink);
            font-size: 0.98rem;
            line-height: 1.8;
            overflow-wrap: anywhere;
        }

        .portal-article-view__content>*:first-child {
            margin-top: 0;
        }

        .portal-article-view__content>*:last-child {
            margin-bottom: 0;
        }

        .portal-article-view__content p {
            margin: 0 0 1.25rem;
        }

        .portal-article-view__content h1,
        .portal-article-view__content h2,
        .portal-article-view__content h3 {
            margin: 2rem 0 0.75rem;
            color: var(--portal-navy);
            font-family: "Playfair Display SC", serif;
            font-weight: 700;
            line-height: 1.25;
        }

        .portal-article-view__content h1 {
            font-size: 1.65rem;
        }

        .portal-article-view__content h2 {
            font-size: 1.4rem;
        }

        .portal-article-view__content h3 {
            font-size: 1.2rem;
        }

        .portal-article-view__content ul,
        .portal-article-view__content ol {
            margin: 0 0 1.25rem;
            padding-left: 1.4rem;
        }

        .portal-article-view__content li {
            margin-bottom: 0.4rem;
        }

        .portal-article-view__content blockquote {
            margin: 1.75rem 0;
            padding: 1rem 1.25rem;
            border-left: 3px solid var(--portal-gold);
            background-color: var(--portal-sand);
            color: var(--portal-navy);
            font-size: 1.05rem;
            font-style: italic;
        }

        .portal-article-view__content img {
            max-width: 100%;
            height: auto;
            margin: 1.5rem 0;
            border-radius: 2px;
        }

        .portal-article-view__content a {
            color: var(--portal-violet);
            text-decoration: underline;
            text-underline-offset: 2px;
        }

        .portal-article-view__content a:hover {
            color: var(--portal-navy);
        }

        .portal-article-view__empty {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin: 0;
            padding: 1rem;
            border: 1px dashed #ded9c9;
            border-radius: 2px;
            background-color: var(--portal-sand);
            color: var(--portal-muted);
            font-size: 0.86rem;
            line-height: 1.5;
        }

        .portal-article-view__empty i {
            color: var(--portal-gold);
            font-size: 1rem;
        }

        .portal-article-view__side {
            position: sticky;
            top: 5.5rem;
        }

        .portal-article-view__panel-title {
            margin: 0 0 0.4rem;
            color: var(--portal-ink);
            font-family: "Playfair Display", serif;
            font-size: 1.3rem;
            font-weight: 600;
            line-height: 1.2;
        }

        .portal-article-view__panel-lead {
            margin: 0 0 1.5rem;
            color: var(--portal-muted);
            font-size: 0.86rem;
            line-height: 1.6;
        }

        .portal-article-view__meta-list {
            display: grid;
            margin: 1.2rem 0 0;
        }

        .portal-article-view__meta-row {
            padding: 0.9rem 0;
            border-bottom: 1px solid var(--portal-line);
        }

        .portal-article-view__meta-row:last-child {
            padding-bottom: 0;
            border-bottom: 0;
        }

        .portal-article-view__meta-row dt {
            margin: 0 0 0.3rem;
            color: var(--portal-muted);
            font-size: 0.64rem;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
        }

        .portal-article-view__meta-row dd {
            margin: 0;
            color: var(--portal-ink);
            font-size: 0.95rem;
            font-weight: 600;
            word-break: break-word;
        }

        .portal-article-view__status {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            padding: 0.22rem 0.45rem;
            border: 1px solid #E3D9C3;
            border-radius: 2px;
            background-color: var(--portal-cream);
            color: #6B5A3C;
            font-size: 0.58rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            line-height: 1.2;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .portal-article-view__status i {
            color: var(--portal-gold);
        }

        .portal-article-view__button:focus-visible,
        .portal-article-view__content a:focus-visible {
            outline: 2px solid var(--portal-violet);
            outline-offset: 3px;
        }

        @media (max-width: 991.98px) {
            .portal-article-view__side {
                position: static;
            }
        }

        @media (max-width: 767.98px) {
            .portal-article-view__head {
                align-items: flex-start;
            }

            .portal-article-view__panel {
                padding: 1.25rem;
            }

            .portal-article-view__title {
                font-size: clamp(1.6rem, 7vw, 2.25rem);
            }
        }

        @media (max-width: 575.98px) {
            .portal-article-view__actions {
                width: 100%;
                flex-direction: column;
                align-items: stretch;
            }

            .portal-article-view__button {
                justify-content: center;
            }
        }
    </style>
@endsection
