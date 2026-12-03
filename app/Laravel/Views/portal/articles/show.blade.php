@extends('portal._layouts.main')

@section('portal-content')
    <article class="portal-articles">
        <header class="portal-articles__head">
            <div>
                <p class="portal-eyebrow">Article</p>
                <h1 class="portal-articles__title">{{ $article->name }}</h1>
                <p class="portal-articles__meta">
                    <span>By {{ $article->user?->name ?: 'Unknown author' }}</span>
                    <span aria-hidden="true">&middot;</span>
                    <time datetime="{{ $article->created_at?->toIso8601String() }}">{{ $article->created_at?->format('M j, Y') }}</time>
                    <span aria-hidden="true">&middot;</span>
                    <span>{{ number_format($article->views_count ?? 0) }} views</span>
                </p>
            </div>

            <div class="portal-articles__head-actions">
                <a class="portal-articles__button portal-articles__button--ghost"
                    href="{{ route('portal.articles.edit', $article->id) }}">Edit article</a>
                <a class="portal-articles__button portal-articles__button--ghost"
                    href="{{ route('web.article', $article->id) }}" target="_blank" rel="noopener">View public</a>
            </div>
        </header>

        @if ($article->image_url)
            <figure class="portal-articles__figure">
                <img class="portal-articles__image" src="{{ $article->image_url }}" alt="{{ $article->name }}">
            </figure>
        @endif

        @if ($article->description)
            <div class="portal-articles__body-copy">{!! nl2br(e($article->description)) !!}</div>
        @endif

        <footer class="portal-articles__footer">
            <a class="portal-articles__back" href="{{ route('portal.articles.index') }}">Back to my articles</a>

            <form method="POST" action="{{ route('portal.articles.destroy', $article->id) }}"
                onsubmit="return confirm('Delete this article?')">
                @csrf
                @method('DELETE')
                <button class="portal-articles__button portal-articles__button--danger" type="submit">Delete article</button>
            </form>
        </footer>
    </article>
@endsection

@section('portal-styles')
    @include('portal.articles._styles')
@endsection
