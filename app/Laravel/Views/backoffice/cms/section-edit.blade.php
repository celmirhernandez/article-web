@extends('backoffice._layouts.main')

@section('portal-content')
    @php
        $sitePages = $site_pages ?? \App\Laravel\Models\Page::SITE_PAGES;
        $definition = $definition ?? \App\Laravel\Models\PageSection::definition($section->type);
    @endphp

    <div class="cms-page">
        <header class="cms-head">
            <div>
                <p class="portal-eyebrow">Public pages / {{ $sitePages[$page->slug] ?? $page->slug }}</p>
                <h1 class="cms-title">Edit {{ $definition['label'] }} section</h1>
                <p class="cms-lead">Update this section, then save to apply it on <strong>{{ $public_url }}</strong>.</p>
            </div>

            <div class="cms-actions">
                <a class="cms-btn" href="{{ route('backoffice.cms.pages.edit', $page->slug) }}">
                    <i class="bi bi-arrow-left" aria-hidden="true"></i>
                    Back to page
                </a>
                <a class="cms-btn" href="{{ $public_url }}" target="_blank" rel="noopener">
                    <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
                    View page
                </a>
            </div>
        </header>

        <section class="cms-panel" aria-labelledby="section-edit-title">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                <h2 class="cms-panel__title mb-0" id="section-edit-title">{{ $definition['label'] }}</h2>
                <span class="cms-badge cms-badge--{{ $section->is_visible ? 'published' : 'draft' }}">
                    {{ $section->is_visible ? 'Visible' : 'Hidden' }}
                </span>
            </div>
            <p class="cms-panel__lead">Changes go live immediately when you save.</p>

            @include(\App\Laravel\Models\PageSection::form_view($section->type), [
                'section' => $section,
                'formAction' => route('backoffice.cms.sections.update', $section->id),
                'formMethod' => 'PATCH',
            ])
        </section>
    </div>
@endsection

@section('portal-styles')
    @include('backoffice._components.cms-styles')
@endsection
