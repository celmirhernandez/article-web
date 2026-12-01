@php
    $hasImage = !empty($article['image_url']);
@endphp
<article class="site-article-card {{ $hasImage ? '' : 'site-article-card--text' }}">
    @if ($hasImage)
        <div class="site-article-card__media">
            <img src="{{ $article['image_url'] }}" alt="{{ $article['image_alt'] ?? '' }}" loading="lazy">
        </div>
    @endif

    <div class="site-article-card__body">
        @if (!empty($article['date']))
            <p class="site-article-card__meta">
                @if (!empty($article['date_time']))
                    <time datetime="{{ $article['date_time'] }}">{{ $article['date'] }}</time>
                @else
                    {{ $article['date'] }}
                @endif
            </p>
        @endif

        <h3 class="site-article-card__title">
            <a href="{{ $article['url'] }}">{{ $article['title'] }}</a>
        </h3>

        @if (!empty($article['description']))
            <p class="site-article-card__description">{{ $article['description'] }}</p>
        @endif
    </div>
</article>
