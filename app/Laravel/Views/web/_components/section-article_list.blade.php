@php
    $content = $section->content ?? [];
    $variants = \App\Laravel\Models\PageSection::variants('article_list');
    $variant = array_key_exists($content['variant'] ?? '', $variants) ? $content['variant'] : 'grid';
    $limit = max(1, min(12, (int) ($content['limit'] ?? 6)));
    $sort = $content['sort'] ?? 'newest';
    $query = \App\Laravel\Models\Article::query()
        ->with('user')
        ->whereNotNull('name')
        ->whereRaw("TRIM(name) <> ''");

    $query = match ($sort) {
        'oldest' => $query->oldest(),
        'most_viewed' => $query->orderByDesc('views_count')->latest(),
        default => $query->latest(),
    };

    $articles = $query->limit($limit)->get()->map(fn ($article) => $article->to_public_array());
@endphp
<section class="site-article-list">
    <div class="site-container">
        @if (trim((string) ($content['eyebrow'] ?? '')) !== '' || trim((string) ($content['heading'] ?? '')) !== '')
            <header class="site-article-list__head">
                @if (trim((string) ($content['eyebrow'] ?? '')) !== '')
                    <p class="site-eyebrow">{{ $content['eyebrow'] }}</p>
                @endif

                @if (trim((string) ($content['heading'] ?? '')) !== '')
                    <h2 class="site-heading site-heading--section">{{ $content['heading'] }}</h2>
                @endif
            </header>
        @endif

        @if ($articles->isNotEmpty())
            <div class="site-article-list__grid site-article-list__grid--{{ $variant }}">
                @foreach ($articles as $article)
                    @include('web._components.article-card', ['article' => $article])
                @endforeach
            </div>
        @endif
    </div>
</section>
