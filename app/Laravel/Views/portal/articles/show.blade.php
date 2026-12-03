@extends('portal._layouts.main')

@section('portal-content')
    @php
        $authorName = $article->user?->name ?: 'Unknown author';
        $authorAvatar = $article->user?->avatar_url;
    @endphp

    <article class="portal-articles portal-articles--show">
        <nav class="portal-articles__breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('portal.articles.index') }}">My Articles</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">{{ $article->name }}</span>
        </nav>

        <header class="portal-articles__head">
            <div class="portal-articles__head-main">
                <h1 class="portal-articles__title">{{ $article->name }}</h1>

                <div class="portal-articles__byline">
                    @if ($authorAvatar)
                        <img class="portal-articles__avatar" src="{{ $authorAvatar }}" alt="">
                    @else
                        <span class="portal-articles__avatar" aria-hidden="true">
                            <i class="bi bi-person"></i>
                        </span>
                    @endif

                    <div>
                        <p class="portal-articles__byline-name">{{ $authorName }}</p>
                        <p class="portal-articles__meta">
                            <time
                                datetime="{{ $article->created_at?->toIso8601String() }}">{{ $article->created_at?->format('M j, Y') }}</time>
                            <span aria-hidden="true">&middot;</span>
                            <span>{{ number_format($article->views_count ?? 0) }} views</span>
                            @if ($article->category)
                                <span aria-hidden="true">&middot;</span>
                                <span>{{ $article->category }}</span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            <div class="portal-articles__head-actions">
                <a class="portal-articles__button" href="{{ route('portal.articles.edit', $article->id) }}">
                    <i class="bi bi-pencil-square" aria-hidden="true"></i>
                    Edit article
                </a>
                <a class="portal-articles__button portal-articles__button--ghost"
                    href="{{ route('web.article', $article->id) }}" target="_blank" rel="noopener">
                    <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
                    View public
                </a>
            </div>
        </header>

        @if ($article->image_url)
            <figure class="portal-articles__figure">
                <img class="portal-articles__image" src="{{ $article->image_url }}" alt="{{ $article->name }}">
            </figure>
        @endif

        @if ($article->content || $article->description)
            <div class="portal-articles__body-copy">{!! $article->content ?: $article->description !!}</div>
        @endif

        <footer class="portal-articles__footer">
            <a class="portal-articles__back" href="{{ route('portal.articles.index') }}">
                <i class="bi bi-arrow-left" aria-hidden="true"></i>
                Back to my articles
            </a>
        </footer>

        <section class="portal-articles__danger" aria-labelledby="portalDangerTitle">
            <div>
                <h2 class="portal-articles__danger-title" id="portalDangerTitle">Danger zone</h2>
                <p class="portal-articles__danger-text">Archiving this article hides it from the journal. It can be
                    restored later by the editorial team.</p>
            </div>

            <button class="portal-articles__button portal-articles__button--danger" type="button"
                data-bs-toggle="modal" data-bs-target="#portalDeleteModal"
                data-delete-action="{{ route('portal.articles.destroy', $article->id) }}"
                data-delete-title="{{ $article->name }}">
                <i class="bi bi-archive" aria-hidden="true"></i>
                Archive article
            </button>
        </section>
    </article>

    @include('portal._components.delete-modal')
@endsection
