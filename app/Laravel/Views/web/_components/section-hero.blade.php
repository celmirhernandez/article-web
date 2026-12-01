@php
    $content = $section->content ?? [];
    $variants = \App\Laravel\Models\PageSection::variants('hero');
    $variant = array_key_exists($content['variant'] ?? '', $variants) ? $content['variant'] : 'standard';
    $actions = is_array($content['actions'] ?? null) ? $content['actions'] : [];
    $buttonStyles = ['primary', 'outline', 'link'];
@endphp
<section class="site-hero site-hero--{{ $variant }}">
    @if ($section->image_path)
        <img class="site-hero__media" src="{{ $section->image_path }}" alt="{{ $section->image_alt ?? '' }}" loading="eager" fetchpriority="high">
        <div class="site-hero__scrim" aria-hidden="true"></div>
    @endif

    <div class="site-container site-hero__inner">
        <div class="site-hero__content">
            @if (trim((string) ($content['eyebrow'] ?? '')) !== '')
                <p class="site-hero__eyebrow">{{ $content['eyebrow'] }}</p>
            @endif

            <h1 class="site-hero__title">{{ $content['headline'] ?? '' }}</h1>

            @if (trim((string) ($content['subheadline'] ?? '')) !== '')
                <p class="site-hero__deck">{{ $content['subheadline'] }}</p>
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
