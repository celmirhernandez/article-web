@php
    $content = $section->content ?? [];
    $variant = $content['variant'] ?? 'home';
    $article = $article ?? null;
    $site_username = $site_username ?? null;

    $title = $content['title'] ?? $article?->title;
    $category = $content['category'] ?? $article?->category;
    $deck = $content['deck'] ?? $article?->excerpts;
    $image = $section->image_path ?: ($content['image_path'] ?? $article?->image_path);
    $imageAlt = $section->image_alt ?: ($content['image_alt'] ?? $title);
    $author = $content['author'] ?? $article?->user?->name;
    $publishedAt = $article?->created_at;
    $date = $content['date'] ?? $publishedAt?->format('F d, Y');
    $dateTime = $content['date_time'] ?? $publishedAt?->toDateString();
    $readTime = $content['read_time'] ?? null;

    if (! $readTime && $article?->description) {
        $readTime = max(1, (int) ceil(str_word_count(strip_tags($article->description)) / 200)).' min read';
    }

    $titleId = 'hero-title-'.($section->id ?? 'preview');
@endphp

@switch($variant)
    @case('articles')
        @php
            $defaultCtaLabel = 'Browse Articles';
            $defaultCtaUrl = site_route($site_username, 'articles');
        @endphp
        @break
    @case('about')
        @php
            $defaultCtaLabel = 'About Us';
            $defaultCtaUrl = site_route($site_username, 'about');
        @endphp
        @break
    @case('contact')
        @php
            $defaultCtaLabel = 'Contact Us';
            $defaultCtaUrl = site_route($site_username, 'contact');
        @endphp
        @break
    @default
        @php
            $defaultCtaLabel = 'Read Story';
            $defaultCtaUrl = $site_username && $article?->slug
                ? route('web.user.article', ['username' => $site_username, 'slug' => $article->slug])
                : route('web.article');
        @endphp
@endswitch

@php
    $ctaLabel = $content['cta_label'] ?? $defaultCtaLabel;
    $ctaUrl = $content['url'] ?? $defaultCtaUrl;
@endphp

<section class="home-hero home-hero--{{ $variant }}" aria-labelledby="{{ $titleId }}">
    @if ($image)
        <img src="{{ asset($image) }}" class="home-hero__media" alt="{{ $imageAlt }}" width="3840"
            height="2160" fetchpriority="high">
    @endif

    <div class="home-hero__scrim" aria-hidden="true"></div>

    <div class="container home-hero__inner">
        <div class="home-hero__content">
            @if ($category)
                <p class="home-hero__category">{{ $category }}</p>
            @endif

            @if ($title)
                <h1 class="home-hero__title" id="{{ $titleId }}">{{ $title }}</h1>
            @endif

            @if ($deck)
                <p class="home-hero__deck">{{ $deck }}</p>
            @endif

            @if ($author || $date || $readTime)
                <div class="home-hero__meta">
                    @if ($author)
                        <span>By {{ $author }}</span>
                    @endif
                    @if ($date)
                        <span>
                            <time datetime="{{ $dateTime }}">{{ $date }}</time>
                        </span>
                    @endif
                    @if ($readTime)
                        <span>{{ $readTime }}</span>
                    @endif
                </div>
            @endif

            @if ($ctaLabel)
                <a class="home-hero__cta" href="{{ $ctaUrl }}">
                    {{ $ctaLabel }}
                    <span aria-hidden="true">&rarr;</span>
                </a>
            @endif
        </div>
    </div>
</section>
