@php
    $pageTitle = trim((string) (($page['seo_title'] ?? null) ?: ($page['title'] ?? null) ?: ($site['seo_title'] ?? null) ?: ($site['name'] ?? null)));
    $pageDescription = trim((string) (($page['seo_description'] ?? null) ?: ($page['description'] ?? null) ?: ($site['seo_description'] ?? null) ?: ($site['description'] ?? null)));
    $favicon = trim((string) ($site['favicon_url'] ?? '')) ?: null;
@endphp
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
@if ($pageTitle !== '')
    <title>{{ $pageTitle }}</title>
@endif
@if ($pageDescription !== '')
    <meta name="description" content="{{ $pageDescription }}">
@endif
@if ($favicon !== null)
    <link rel="icon" href="{{ $favicon }}">
@endif
