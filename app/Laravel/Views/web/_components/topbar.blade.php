@php
    $siteName = trim((string) ($site['name'] ?? ''));
    $logoUrl = trim((string) ($site['logo_url'] ?? '')) ?: null;
    $logoAlt = trim((string) ($site['logo_alt'] ?? ''));
    $logoAlt = $logoAlt !== '' ? $logoAlt : $siteName;
    $navigation = [];
    foreach (is_array($site['navigation'] ?? null) ? $site['navigation'] : [] as $item) {
        $label = is_array($item) ? trim((string) ($item['label'] ?? '')) : '';
        $url = is_array($item) ? trim((string) ($item['url'] ?? '')) : '';

        if ($label !== '' && $url !== '') {
            $navigation[] = ['label' => $label, 'url' => $url];
        }
    }
    $admin = auth('admin')->user();
    $reader = auth('web')->user();
    $account = $admin ?: $reader;
    $isAdmin = $admin !== null;
    $accountName = $account ? trim((string) ($account->name ?: $account->email)) : '';
    $nameParts = preg_split('/\s+/', $accountName) ?: [];
    $initials = mb_strtoupper(mb_substr($nameParts[0] ?? '', 0, 1) . mb_substr($nameParts[1] ?? '', 0, 1));
    if ($initials === '') {
        $initials = mb_strtoupper(mb_substr((string) ($account->email ?? ''), 0, 1));
    }
@endphp
<header class="site-header">
    <div class="site-container site-header__inner">
        @if ($logoUrl !== null || $siteName !== '')
            <a class="site-brand" href="{{ route('web.home') }}" @if ($logoAlt === '') aria-label="Home" @endif>
                @if ($logoUrl !== null)
                    <img class="site-brand__logo" src="{{ $logoUrl }}" alt="{{ $logoAlt }}">
                @else
                    <span>{{ $siteName }}</span>
                @endif
            </a>
        @endif

        @if ($navigation !== [])
            <nav class="site-nav" aria-label="Primary navigation">
                @foreach ($navigation as $item)
                    @php($active = url()->current() === url($item['url']))
                    <a class="site-nav__link {{ $active ? 'is-active' : '' }}" href="{{ $item['url'] }}" @if ($active) aria-current="page" @endif>{{ $item['label'] }}</a>
                @endforeach
            </nav>
        @endif

        <div class="site-account">
            @if ($account)
                <details class="site-account__dropdown">
                    <summary class="site-account__toggle">
                        @if ($account->avatar_url)
                            <img class="site-account__avatar" src="{{ $account->avatar_url }}" alt="{{ $accountName }}">
                        @else
                            <span class="site-account__avatar" aria-hidden="true">{{ $initials }}</span>
                        @endif
                        <span class="site-account__identity-text">
                            <span class="site-account__name">{{ $account->name ?: $account->email }}</span>
                            <span class="site-account__email">{{ $account->email }}</span>
                        </span>
                    </summary>
                    <div class="site-account__menu" role="menu">
                        @if ($isAdmin && is_array($page ?? null) && ! empty($page['slug']))
                            <a class="site-account__menu-link" href="{{ route('backoffice.cms.pages.edit', $page['slug']) }}" role="menuitem">Edit page</a>
                        @endif
                        <a class="site-account__menu-link" href="{{ $isAdmin ? route('backoffice.index') : route('portal.index') }}" role="menuitem">Portal</a>
                        <a class="site-account__menu-link" href="{{ $isAdmin ? route('backoffice.profile.index') : route('portal.profile.index') }}" role="menuitem">Profile</a>
                        <form class="site-account__menu-form" method="POST" action="{{ $isAdmin ? route('backoffice.logout') : route('portal.logout') }}">
                            @csrf
                            <button class="site-account__menu-button" type="submit" role="menuitem">Sign out</button>
                        </form>
                    </div>
                </details>
            @else
                <a class="site-account__link" href="{{ route('portal.auth.login') }}">Sign in</a>
            @endif
        </div>
    </div>
</header>

<script>
    document.addEventListener('click', function (event) {
        document.querySelectorAll('details.site-account__dropdown[open]').forEach(function (dropdown) {
            if (!dropdown.contains(event.target)) {
                dropdown.removeAttribute('open');
            }
        });
    });
</script>
