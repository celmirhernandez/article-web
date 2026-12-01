@php
    $content = $section->content ?? [];
    $variants = \App\Laravel\Models\PageSection::variants('rich_text');
    $variant = array_key_exists($content['variant'] ?? '', $variants) ? $content['variant'] : 'standard';
@endphp
<section class="site-rich-text site-rich-text--{{ $variant }}">
    <div class="site-container">
        <div class="site-rich-text__inner">
            @if (trim((string) ($content['eyebrow'] ?? '')) !== '')
                <p class="site-eyebrow">{{ $content['eyebrow'] }}</p>
            @endif

            @if (trim((string) ($content['heading'] ?? '')) !== '')
                <h2 class="site-heading site-heading--section site-rich-text__heading">{{ $content['heading'] }}</h2>
            @endif

            <div class="site-prose site-rich-text__body">{!! nl2br(e($content['body'] ?? '')) !!}</div>
        </div>
    </div>
</section>
