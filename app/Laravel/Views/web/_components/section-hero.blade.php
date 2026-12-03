@php
    $content = $section->content ?? [];
    $variants = \App\Laravel\Models\PageSection::variants('hero');
    $variant = array_key_exists($content['variant'] ?? '', $variants) ? $content['variant'] : 'standard';
    $actions = is_array($content['actions'] ?? null) ? $content['actions'] : [];
    $buttonStyles = ['primary', 'outline', 'link'];

    $featured = null;

    if ($variant === 'featured' && ! empty($content['article_id'])) {
        $featured = \App\Laravel\Models\Article::query()
            ->whereKey($content['article_id'])
            ->first();
    }

    $sectionImage = $section->image_url;
    $imageUrl = $sectionImage ?: $featured?->image_url;
    $imageAlt = $sectionImage ? ($section->image_alt ?? '') : ($featured?->name ?? '');
    $headline = $featured?->name ?: ($content['headline'] ?? '');
    $subheadline = trim((string) ($content['subheadline'] ?? '')) !== ''
        ? $content['subheadline']
        : ($featured?->description ?? '');

    if ($featured && $actions === []) {
        $actions = [[
            'label' => 'Read the article',
            'url' => route('web.article', $featured->id),
            'style' => 'primary',
        ]];
    }
@endphp
<section class="site-hero site-hero--{{ $variant }}">
    @if ($imageUrl)
        <img class="site-hero__media" src="{{ $imageUrl }}" alt="{{ $imageAlt }}" loading="eager" fetchpriority="high">
        <div class="site-hero__scrim" aria-hidden="true"></div>
    @endif

    <div class="site-container site-hero__inner">
        <div class="site-hero__content">
            @if (trim((string) ($content['eyebrow'] ?? '')) !== '')
                <p class="site-hero__eyebrow">{{ $content['eyebrow'] }}</p>
            @endif

            <h1 class="site-hero__title">{{ $headline }}</h1>

            @if (trim((string) $subheadline) !== '')
                <p class="site-hero__deck">{{ $subheadline }}</p>
            @endif

            @if (trim((string) ($content['meta'] ?? '')) !== '')
                <p class="site-hero__meta">{{ $content['meta'] }}</p>
            @endif

            @if ($actions !== [])
                <div class="site-hero__actions">
                    @foreach ($actions as $action)
                        @php
                            $label = trim((string) ($action['label'] ?? ''));
                            $url = trim((string) ($action['url'] ?? ''));
                            $style = in_array($action['style'] ?? '', $buttonStyles, true) ? $action['style'] : 'outline';
                        @endphp
                        @if ($label !== '' && $url !== '')
                            <a class="site-button site-button--{{ $style }}" href="{{ $url }}">{{ $label }}</a>
                        @endif
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</section>
