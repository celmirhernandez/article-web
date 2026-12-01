@php
    $footerText = trim((string) ($site['footer_text'] ?? ''));
    $siteName = trim((string) ($site['name'] ?? ''));
    $copyright = trim((string) ($site['copyright'] ?? ''));
    $footerLinks = [];
    foreach (is_array($site['footer_links'] ?? null) ? $site['footer_links'] : [] as $item) {
        $label = is_array($item) ? trim((string) ($item['label'] ?? '')) : '';
        $url = is_array($item) ? trim((string) ($item['url'] ?? '')) : '';

        if ($label !== '' && $url !== '') {
            $footerLinks[] = ['label' => $label, 'url' => $url];
        }
    }
    $socialLinks = [];
    foreach (is_array($site['social_links'] ?? null) ? $site['social_links'] : [] as $item) {
        $label = is_array($item) ? trim((string) ($item['label'] ?? '')) : '';
        $url = is_array($item) ? trim((string) ($item['url'] ?? '')) : '';

        if ($label !== '' && $url !== '') {
            $socialLinks[] = ['label' => $label, 'url' => $url];
        }
    }
    $hasFooter = $footerText !== '' || $copyright !== '' || $footerLinks !== [] || $socialLinks !== [];
@endphp
@if ($hasFooter)
    <footer class="site-footer">
        <div class="site-container">
            <div class="site-footer__grid">
                @if ($footerText !== '' || $siteName !== '')
                    <div class="site-footer__brand-col">
                        @if ($siteName !== '')
                            <a class="site-footer__brand" href="{{ route('web.home') }}">{{ $siteName }}</a>
                        @endif
                        @if ($footerText !== '')
                            <p class="site-footer__text">{{ $footerText }}</p>
                        @endif
                    </div>
                @endif

                @if ($footerLinks !== [])
                    <div class="site-footer__col">
                        <h2 class="site-footer__heading">Explore</h2>
                        <ul class="site-footer__links">
                            @foreach ($footerLinks as $item)
                                <li><a class="site-footer__link" href="{{ $item['url'] }}">{{ $item['label'] }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if ($socialLinks !== [])
                    <div class="site-footer__col">
                        <h2 class="site-footer__heading">Follow</h2>
                        <ul class="site-footer__links">
                            @foreach ($socialLinks as $item)
                                <li><a class="site-footer__link" href="{{ $item['url'] }}" rel="noopener noreferrer">{{ $item['label'] }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            @if ($copyright !== '')
                <hr class="site-footer__rule">
                <div class="site-footer__bottom">
                    <p>{{ $copyright }}</p>
                </div>
            @endif
        </div>
    </footer>
@endif
