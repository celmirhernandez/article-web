@php
    $content = $section->content ?? [];
    $limit = max(1, min(24, (int) ($content['limit'] ?? 6)));
    $articles = \App\Laravel\Models\Article::ownedBy($site_user_id ?? null)->latest()->limit($limit)->get();
    $title = $content['title'] ?? 'Latest Articles';
    $ctaLabel = $content['cta_label'] ?? null;
    $ctaUrl = $content['url'] ?? site_route($site_username ?? null, 'articles');
    $titleId = 'article-list-title-'.$section->id;
@endphp

<section class="home-section home-latest" aria-labelledby="{{ $titleId }}">
    <div class="container">
        <header class="home-section__head">
            <div class="home-section__titles">
                <p class="home-kicker">The Latest</p>
                <h2 class="home-section__title" id="{{ $titleId }}">{{ $title }}</h2>
            </div>

            @if ($ctaLabel)
                <a class="home-text-link home-section__aside" href="{{ $ctaUrl }}">
                    {{ $ctaLabel }}
                    <span aria-hidden="true">&rarr;</span>
                </a>
            @endif
        </header>

        @if ($articles->isEmpty())
            <p class="text-muted mb-0">No articles yet.</p>
        @else
            <div class="row g-4 g-lg-5">
                @foreach ($articles as $article)
                    @php
                        $articleUrl = $site_username && $article->slug
                            ? route('web.user.article', ['username' => $site_username, 'slug' => $article->slug])
                            : route('web.article');
                    @endphp

                    <div class="col-12 col-sm-6 col-lg-4">
                        <article class="latest-card">
                            @if ($article->image_path)
                                <a class="home-card-media latest-card__media" href="{{ $articleUrl }}" tabindex="-1"
                                    aria-hidden="true">
                                    <img src="{{ asset($article->image_path) }}" alt="" loading="lazy">
                                </a>
                            @endif
                            <p class="home-meta">
                                <a class="home-meta__cat"
                                    href="{{ site_route($site_username ?? null, 'articles') }}">{{ $article->category ?? 'Article' }}</a>
                                <span>
                                    <time datetime="{{ $article->created_at?->toDateString() }}">{{ $article->created_at?->format('F d, Y') }}</time>
                                </span>
                            </p>
                            <h3 class="latest-card__title">
                                <a href="{{ $articleUrl }}">{{ $article->title }}</a>
                            </h3>
                            <p class="latest-card__excerpt">{{ $article->excerpts }}</p>
                        </article>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
