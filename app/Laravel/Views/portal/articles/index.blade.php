@extends('portal._layouts.main')

@section('portal-content')
    <div class="portal-articles">
        <header class="portal-articles__head">
            <div>
                <p class="portal-eyebrow">Member Portal</p>
                <h1 class="portal-articles__title">My Articles</h1>
                <p class="portal-articles__lead">
                    @if ($articles->total())
                        {{ number_format($articles->total()) }} {{ $articles->total() === 1 ? 'story' : 'stories' }} in
                        your journal.
                    @else
                        Stories you publish will appear here.
                    @endif
                </p>
            </div>

            <div class="portal-articles__head-actions">
                <a class="portal-articles__button" href="{{ route('portal.articles.create') }}">
                    <i class="bi bi-plus-lg" aria-hidden="true"></i>
                    New Article
                </a>
            </div>
        </header>

        @if ($articles->isEmpty())
            <div class="portal-articles__empty">
                <i class="bi bi-journal-text" aria-hidden="true"></i>
                <p class="portal-articles__empty-title">No articles yet</p>
                <p class="portal-articles__empty-text">Once you publish a story, it will appear here.</p>
                <div class="portal-articles__empty-actions">
                    <a class="portal-articles__button" href="{{ route('portal.articles.create') }}">Create an article</a>
                    <a class="portal-articles__button portal-articles__button--ghost"
                        href="{{ route('web.articles') }}">Browse the journal</a>
                </div>
            </div>
        @else
            <ul class="portal-articles__list">
                @foreach ($articles as $article)
                    <li
                        class="portal-articles__item {{ empty($article['image_url']) ? 'portal-articles__item--text' : '' }}">
                        @if (!empty($article['image_url']))
                            <a class="portal-articles__thumb" href="{{ $article['show_url'] }}" tabindex="-1"
                                aria-hidden="true">
                                <img src="{{ $article['image_url'] }}" alt="{{ $article['image_alt'] ?? '' }}"
                                    loading="lazy">
                            </a>
                        @endif

                        <div class="portal-articles__body">
                            <p class="portal-articles__meta">
                                @if (!empty($article['date']))
                                    <time datetime="{{ $article['date_time'] }}">{{ $article['date'] }}</time>
                                    <span aria-hidden="true">&middot;</span>
                                @endif
                                <span>{{ number_format($article['views_count'] ?? 0) }} views</span>
                                @if (!empty($article['category']))
                                    <span aria-hidden="true">&middot;</span>
                                    <span>{{ $article['category'] }}</span>
                                @endif
                            </p>

                            <h2 class="portal-articles__item-title">
                                <a href="{{ $article['show_url'] }}">{{ $article['title'] }}</a>
                            </h2>

                            @php
                                $teaser = $article['excerpt'] ?: strip_tags($article['description'] ?? '');
                            @endphp
                            @if ($teaser !== '')
                                <p class="portal-articles__item-description">
                                    {{ \Illuminate\Support\Str::of($teaser)->squish()->limit(180) }}
                                </p>
                            @endif

                            <div class="portal-articles__actions">
                                <a class="portal-articles__action" href="{{ $article['show_url'] }}">
                                    <i class="bi bi-eye" aria-hidden="true"></i>
                                    View
                                </a>
                                <a class="portal-articles__action" href="{{ $article['edit_url'] }}">
                                    <i class="bi bi-pencil" aria-hidden="true"></i>
                                    Edit
                                </a>
                                <button class="portal-articles__action portal-articles__action--danger" type="button"
                                    data-bs-toggle="modal" data-bs-target="#portalDeleteModal"
                                    aria-label="Archive {{ $article['title'] }}"
                                    data-delete-action="{{ route('portal.articles.destroy', $article['id']) }}"
                                    data-delete-title="{{ $article['title'] }}">
                                    <i class="bi bi-archive" aria-hidden="true"></i>
                                    Archive
                                </button>
                            </div>
                        </div>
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

    @include('portal._components.delete-modal')
@endsection
