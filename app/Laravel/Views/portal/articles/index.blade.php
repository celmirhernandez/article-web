@extends('portal._layouts.main')

@php
    $page_title = 'Articles';
    $showingTrashed = (bool) ($trashed ?? request()->boolean('trashed'));
@endphp

@section('portal-content')
    <div class="portal-articles">
        <header class="portal-articles__head">
            <div class="portal-articles__intro">
                <p class="portal-eyebrow">Member Portal</p>
                <div class="portal-articles__title-row">
                    <h1 class="portal-articles__title">Articles</h1>
                    @if ($showingTrashed)
                        <span class="portal-articles__mode">
                            <i class="bi bi-trash3" aria-hidden="true"></i>
                            Deleted
                        </span>
                    @endif
                </div>
                <p class="portal-articles__lead">
                    @if ($showingTrashed)
                        Review articles that were moved to the trash and restore them when needed.
                    @else
                        Create, review, and manage the stories across The Blogs.
                    @endif
                </p>
            </div>

            <div class="portal-articles__head-actions">
                @if ($showingTrashed)
                    <a href="{{ route('portal.articles.index') }}"
                        class="portal-articles__button portal-articles__button--ghost">
                        <i class="bi bi-arrow-left" aria-hidden="true"></i>
                        Back to active
                    </a>
                @else
                    <a href="{{ route('portal.articles.create') }}"
                        class="portal-articles__button portal-articles__button--primary">
                        <i class="bi bi-plus-lg" aria-hidden="true"></i>
                        New article
                    </a>
                    <a href="{{ route('portal.articles.index', ['trashed' => 1]) }}"
                        class="portal-articles__button portal-articles__button--ghost">
                        <i class="bi bi-trash3" aria-hidden="true"></i>
                        View deleted
                    </a>
                @endif
            </div>
        </header>

        @if ($showingTrashed)
            <div class="portal-articles__notice" role="status">
                <i class="bi bi-info-circle" aria-hidden="true"></i>
                <p>Only deleted articles are shown here. Restoring an article returns it to the active list.</p>
            </div>
        @endif

        <section class="portal-articles__panel" aria-label="{{ $showingTrashed ? 'Deleted articles' : 'Articles' }}">
            <div class="portal-articles__list">
                @forelse ($articles as $article)
                    @php
                        $title = $article->title ?: 'Untitled article';
                        $excerpt = $article->excerpts ?: 'No excerpt provided.';
                        $author = $article->user?->name ?? 'Unknown author';
                        $views = number_format((int) ($article->views ?? 0));
                        $timestamp = $showingTrashed ? $article->deleted_at : $article->updated_at;
                        $date = $timestamp?->format('M j, Y') ?? '—';
                        $image = $article->image_path ?? null;
                        $imageUrl = $image ? (filter_var($image, FILTER_VALIDATE_URL) ? $image : asset($image)) : null;
                    @endphp

                    <article class="portal-articles__row">
                        <div class="portal-articles__thumb">
                            @if ($imageUrl)
                                <img src="{{ $imageUrl }}" alt="Cover image for {{ $title }}" loading="lazy">
                            @else
                                <span class="portal-articles__thumb-placeholder" aria-hidden="true">
                                    <i class="bi bi-image"></i>
                                </span>
                            @endif
                        </div>

                        <div class="portal-articles__body">
                            <div class="portal-articles__heading">
                                <h2 class="portal-articles__name">
                                    @if ($showingTrashed)
                                        {{ $title }}
                                    @else
                                        <a href="{{ route('portal.articles.info', $article->id) }}">{{ $title }}</a>
                                    @endif
                                </h2>
                                <span
                                    class="portal-articles__status {{ $showingTrashed ? 'portal-articles__status--trashed' : 'portal-articles__status--active' }}">
                                    <i class="bi {{ $showingTrashed ? 'bi-trash3' : 'bi-check2-circle' }}"
                                        aria-hidden="true"></i>
                                    {{ $showingTrashed ? 'In trash' : 'Active' }}
                                </span>
                            </div>

                            <p class="portal-articles__excerpt">{{ $excerpt }}</p>

                            <p class="portal-articles__meta">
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
                                    {{ $showingTrashed ? 'Deleted' : 'Updated' }} {{ $date }}
                                </span>
                            </p>
                        </div>

                        <div class="portal-articles__actions">
                            @if ($showingTrashed)
                                <form method="POST" action="{{ route('portal.articles.restore', $article->id) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="portal-articles__action portal-articles__action--restore"
                                        aria-label="Restore {{ $title }}">
                                        <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>
                                        Restore
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('portal.articles.info', $article->id) }}"
                                    class="portal-articles__action" aria-label="View {{ $title }}">
                                    <i class="bi bi-eye" aria-hidden="true"></i>
                                    View
                                </a>
                                <a href="{{ route('portal.articles.edit', $article->id) }}" class="portal-articles__action"
                                    aria-label="Edit {{ $title }}">
                                    <i class="bi bi-pencil" aria-hidden="true"></i>
                                    Edit
                                </a>
                                <button type="button" class="portal-articles__action portal-articles__action--danger"
                                    data-bs-toggle="modal" data-bs-target="#articleDeleteModal"
                                    data-delete-action="{{ route('portal.articles.delete', $article->id) }}"
                                    data-delete-title="{{ $title }}" aria-haspopup="dialog"
                                    aria-controls="articleDeleteModal" aria-label="Delete {{ $title }}">
                                    <i class="bi bi-trash3" aria-hidden="true"></i>
                                    Delete
                                </button>
                            @endif
                        </div>
                    </article>
                @empty
                    <div class="portal-articles__empty">
                        <span class="portal-articles__empty-icon" aria-hidden="true">
                            <i class="bi {{ $showingTrashed ? 'bi-trash3' : 'bi-journal-text' }}"></i>
                        </span>
                        <h2 class="portal-articles__empty-title">
                            {{ $showingTrashed ? 'No deleted articles.' : 'No articles yet.' }}
                        </h2>
                        <p class="portal-articles__empty-copy">
                            {{ $showingTrashed
                                ? 'Articles you move to trash will appear here.'
                                : 'Create your first article to start building the library.' }}
                        </p>
                        @if ($showingTrashed)
                            <a href="{{ route('portal.articles.index') }}"
                                class="portal-articles__button portal-articles__button--ghost">
                                <i class="bi bi-arrow-left" aria-hidden="true"></i>
                                Back to active articles
                            </a>
                        @else
                            <a href="{{ route('portal.articles.create') }}"
                                class="portal-articles__button portal-articles__button--primary">
                                <i class="bi bi-plus-lg" aria-hidden="true"></i>
                                New article
                            </a>
                        @endif
                    </div>
                @endforelse
            </div>
        </section>

        @if ($articles->total() > 0)
            <footer class="portal-articles__footer">
                <p class="portal-articles__count">
                    Showing {{ $articles->firstItem() }}–{{ $articles->lastItem() }} of {{ $articles->total() }}
                    articles
                </p>
                <div class="portal-articles__pagination">
                    {!! $articles->withQueryString()->onEachSide(1)->links('pagination::bootstrap-5') !!}
                </div>
            </footer>
        @endif
    </div>

    @include('portal.articles.delete')
@endsection

@section('portal-styles')
    <style>
        .portal-articles {
            max-width: 76rem;
            margin: 0 auto;
        }

        .portal-articles__head {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            justify-content: space-between;
            gap: 1.25rem 2rem;
            padding-bottom: clamp(1.5rem, 3vw, 2.25rem);
            margin-bottom: clamp(1.75rem, 3.5vw, 2.25rem);
            border-bottom: 1px solid var(--portal-line);
        }

        .portal-articles__intro {
            min-width: 0;
        }

        .portal-articles__title-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.65rem 0.9rem;
            margin-bottom: 0.7rem;
        }

        .portal-articles__title {
            margin: 0;
            color: var(--portal-ink);
            font-family: "Playfair Display SC", serif;
            font-size: clamp(1.9rem, 4vw, 3rem);
            font-weight: 700;
            line-height: 1.1;
            letter-spacing: -0.01em;
        }

        .portal-articles__mode {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.3rem 0.55rem;
            border: 1px solid #E7C3C3;
            border-radius: 2px;
            background-color: #FBECEC;
            color: #8A2B2B;
            font-size: 0.6rem;
            font-weight: 700;
            letter-spacing: 0.14em;
            line-height: 1.2;
            text-transform: uppercase;
        }

        .portal-articles__lead {
            max-width: 40rem;
            margin: 0;
            color: var(--portal-muted);
            font-size: 0.94rem;
            line-height: 1.6;
        }

        .portal-articles__head-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.6rem;
        }

        .portal-articles__button {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.65rem 1.05rem;
            border: 1px solid var(--portal-navy);
            border-radius: 2px;
            cursor: pointer;
            font-family: inherit;
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.14em;
            line-height: 1.2;
            text-align: center;
            text-decoration: none;
            text-transform: uppercase;
            transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease;
        }

        .portal-articles__head-actions form,
        .portal-articles__empty form {
            margin: 0;
        }

        .portal-articles__button--primary {
            background-color: var(--portal-navy);
            color: #FFFFFF;
        }

        .portal-articles__button--primary:hover {
            border-color: var(--portal-violet);
            background-color: var(--portal-violet);
            color: #FFFFFF;
        }

        .portal-articles__button--ghost {
            background-color: transparent;
            color: var(--portal-navy);
        }

        .portal-articles__button--ghost:hover {
            background-color: var(--portal-navy);
            color: #FFFFFF;
        }

        .portal-articles__button:focus-visible {
            outline: 2px solid var(--portal-violet);
            outline-offset: 3px;
        }

        .portal-articles__notice {
            display: flex;
            align-items: flex-start;
            gap: 0.65rem;
            margin-bottom: 1.25rem;
            padding: 0.85rem 1rem;
            border: 1px solid #E7DCC4;
            border-left: 3px solid var(--portal-gold);
            border-radius: 2px;
            background-color: var(--portal-cream);
            color: #5C4A30;
            font-size: 0.86rem;
            line-height: 1.55;
        }

        .portal-articles__notice i {
            margin-top: 0.1rem;
            color: var(--portal-gold);
            font-size: 1rem;
            flex-shrink: 0;
        }

        .portal-articles__notice p {
            margin: 0;
        }

        .portal-articles__panel {
            overflow: hidden;
            border: 1px solid var(--portal-line);
            border-top: 3px solid var(--portal-gold);
            border-radius: 2px;
            background-color: var(--portal-paper);
            box-shadow: 0 1px 2px rgba(34, 34, 34, 0.04), 0 12px 32px rgba(34, 34, 34, 0.05);
        }

        .portal-articles__row {
            display: grid;
            grid-template-columns: 5rem minmax(0, 1fr) auto;
            align-items: center;
            gap: 1rem 1.35rem;
            padding: 1.15rem clamp(1rem, 2.4vw, 1.5rem);
            transition: background-color 0.2s ease;
        }

        .portal-articles__row+.portal-articles__row {
            border-top: 1px solid var(--portal-line);
        }

        .portal-articles__row:hover {
            background-color: #FDFCF8;
        }

        .portal-articles__thumb {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 5rem;
            height: 5rem;
            overflow: hidden;
            border: 1px solid var(--portal-line);
            border-radius: 2px;
            background-color: var(--portal-sand);
        }

        .portal-articles__thumb img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .portal-articles__thumb-placeholder {
            color: var(--portal-gold);
            font-size: 1.35rem;
        }

        .portal-articles__body {
            min-width: 0;
        }

        .portal-articles__heading {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.4rem 0.7rem;
            margin-bottom: 0.25rem;
        }

        .portal-articles__name {
            margin: 0;
            color: var(--portal-ink);
            font-family: "Playfair Display", serif;
            font-size: 1.12rem;
            font-weight: 600;
            line-height: 1.3;
        }

        .portal-articles__name a {
            color: var(--portal-ink);
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .portal-articles__name a:hover {
            color: var(--portal-navy);
            text-decoration: underline;
            text-decoration-color: var(--portal-gold);
            text-underline-offset: 3px;
        }

        .portal-articles__name a:focus-visible {
            outline: 2px solid var(--portal-violet);
            outline-offset: 3px;
        }

        .portal-articles__status {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            padding: 0.22rem 0.45rem;
            border: 1px solid transparent;
            border-radius: 2px;
            font-size: 0.58rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            line-height: 1.2;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .portal-articles__status--active {
            border-color: #E3D9C3;
            background-color: var(--portal-cream);
            color: #6B5A3C;
        }

        .portal-articles__status--active i {
            color: var(--portal-gold);
        }

        .portal-articles__status--trashed {
            border-color: #E7C3C3;
            background-color: #FBECEC;
            color: #8A2B2B;
        }

        .portal-articles__excerpt {
            display: -webkit-box;
            overflow: hidden;
            margin: 0 0 0.45rem;
            color: var(--portal-muted);
            font-size: 0.86rem;
            line-height: 1.55;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
            line-clamp: 2;
        }

        .portal-articles__meta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.3rem 0.9rem;
            margin: 0;
            color: var(--portal-muted);
            font-size: 0.72rem;
        }

        .portal-articles__meta span {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
        }

        .portal-articles__meta i {
            color: var(--portal-gold);
            font-size: 0.8rem;
        }

        .portal-articles__actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: flex-end;
            gap: 0.45rem;
        }

        .portal-articles__actions form {
            display: flex;
            flex: 1 1 auto;
            margin: 0;
        }

        .portal-articles__action {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.45rem 0.65rem;
            border: 1px solid var(--portal-line);
            border-radius: 2px;
            background-color: transparent;
            color: var(--portal-navy);
            font-size: 0.62rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            line-height: 1.2;
            text-decoration: none;
            text-transform: uppercase;
            transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease;
        }

        .portal-articles__action:hover {
            border-color: var(--portal-navy);
            background-color: var(--portal-cream);
            color: var(--portal-navy);
        }

        .portal-articles__action--danger {
            border-color: #E7C3C3;
            color: #8A2B2B;
        }

        .portal-articles__action--danger:hover {
            border-color: #C0392B;
            background-color: #FBECEC;
            color: #8A2B2B;
        }

        .portal-articles__action--restore {
            border-color: var(--portal-gold);
            color: var(--portal-navy);
        }

        .portal-articles__action--restore:hover {
            border-color: var(--portal-navy);
            background-color: var(--portal-navy);
            color: #FFFFFF;
        }

        .portal-articles__action:focus-visible {
            outline: 2px solid var(--portal-violet);
            outline-offset: 2px;
        }

        .portal-articles__empty {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: clamp(2.5rem, 7vw, 4rem) 1.5rem;
            text-align: center;
        }

        .portal-articles__empty-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 3.5rem;
            height: 3.5rem;
            margin-bottom: 1rem;
            border: 1px solid #E3D9C3;
            border-radius: 50%;
            background-color: var(--portal-cream);
            color: var(--portal-gold);
            font-size: 1.35rem;
        }

        .portal-articles__empty-title {
            margin: 0 0 0.4rem;
            color: var(--portal-ink);
            font-family: "Playfair Display", serif;
            font-size: 1.35rem;
            font-weight: 600;
            line-height: 1.25;
        }

        .portal-articles__empty-copy {
            max-width: 26rem;
            margin: 0 0 1.35rem;
            color: var(--portal-muted);
            font-size: 0.9rem;
            line-height: 1.6;
        }

        .portal-articles__footer {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.85rem 1.5rem;
            margin-top: 1.25rem;
        }

        .portal-articles__count {
            margin: 0;
            color: var(--portal-muted);
            font-size: 0.74rem;
        }

        .portal-articles__pagination .pagination {
            flex-wrap: wrap;
            gap: 0.3rem;
            margin: 0;
        }

        .portal-articles__pagination nav>div.d-none.d-sm-flex {
            justify-content: flex-end !important;
        }

        .portal-articles__pagination nav>div.d-none.d-sm-flex>div:first-child {
            display: none;
        }

        .portal-articles__pagination .page-link {
            min-width: 2.1rem;
            padding: 0.42rem 0.6rem;
            border: 1px solid var(--portal-line);
            border-radius: 2px !important;
            background-color: var(--portal-paper);
            color: var(--portal-navy);
            font-size: 0.76rem;
            font-weight: 600;
            line-height: 1.2;
            text-align: center;
            transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease;
        }

        .portal-articles__pagination .page-item:not(:first-child) .page-link {
            margin-left: 0;
        }

        .portal-articles__pagination .page-item.active .page-link {
            border-color: var(--portal-navy);
            background-color: var(--portal-navy);
            color: #FFFFFF;
        }

        .portal-articles__pagination .page-item.disabled .page-link {
            border-color: var(--portal-line);
            background-color: var(--portal-sand);
            color: #B3AC9C;
        }

        .portal-articles__pagination .page-link:hover {
            border-color: var(--portal-lavender);
            background-color: var(--portal-cream);
            color: var(--portal-navy);
        }

        .portal-articles__pagination .page-item.active .page-link:hover {
            border-color: var(--portal-navy);
            background-color: var(--portal-navy);
            color: #FFFFFF;
        }

        .portal-articles__pagination .page-item.disabled .page-link:hover {
            border-color: var(--portal-line);
            background-color: var(--portal-sand);
            color: #B3AC9C;
        }

        .portal-articles__pagination .page-link:focus {
            box-shadow: none;
        }

        .portal-articles__pagination .page-link:focus-visible {
            outline: 2px solid var(--portal-violet);
            outline-offset: 2px;
        }

        @media (max-width: 991.98px) {
            .portal-articles__row {
                grid-template-columns: 4.5rem minmax(0, 1fr) auto;
            }

            .portal-articles__thumb {
                width: 4.5rem;
                height: 4.5rem;
            }
        }

        @media (max-width: 767.98px) {
            .portal-articles__head {
                align-items: flex-start;
            }

            .portal-articles__head-actions {
                width: 100%;
            }

            .portal-articles__row {
                grid-template-areas:
                    "thumb body"
                    "actions actions";
                grid-template-columns: 3.5rem minmax(0, 1fr);
                align-items: start;
                gap: 0.85rem 1rem;
            }

            .portal-articles__thumb {
                grid-area: thumb;
                width: 3.5rem;
                height: 3.5rem;
            }

            .portal-articles__body {
                grid-area: body;
            }

            .portal-articles__actions {
                grid-area: actions;
                justify-content: flex-start;
                padding-top: 0.1rem;
            }

            .portal-articles__name {
                font-size: 1.05rem;
            }
        }

        @media (max-width: 575.98px) {
            .portal-articles__head-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .portal-articles__button {
                justify-content: center;
            }

            .portal-articles__row {
                padding: 1rem;
            }

            .portal-articles__action {
                flex: 1 1 auto;
                justify-content: center;
            }

            .portal-articles__footer {
                flex-direction: column;
                align-items: flex-start;
            }

            .portal-articles__pagination {
                width: 100%;
            }
        }
    </style>
@endsection

@section('portal-scripts')
    <script>
        document.addEventListener('show.bs.modal', function(event) {
            var modal = event.target;
            if (!modal || modal.id !== 'articleDeleteModal') {
                return;
            }

            var trigger = event.relatedTarget;
            var form = document.getElementById('articleDeleteForm');
            var title = modal.querySelector('[data-article-delete-title]');

            if (form && trigger && trigger.dataset.deleteAction) {
                form.setAttribute('action', trigger.dataset.deleteAction);
            }

            if (title && trigger) {
                title.textContent = trigger.dataset.deleteTitle || 'this article';
            }
        });
    </script>
@endsection
