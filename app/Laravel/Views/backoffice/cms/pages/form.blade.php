@extends('backoffice._layouts.main')

@section('portal-content')
    @php
        $sitePages = $site_pages ?? \App\Laravel\Models\Page::SITE_PAGES;
        $formAction = route('backoffice.cms.pages.update', $page->slug);
        $publicUrl = $public_url ?? route('web.' . $page->slug);
    @endphp

    <div class="cms-page">
        <header class="cms-head">
            <div>
                <p class="portal-eyebrow">Public pages</p>
                <h1 class="cms-title">Edit {{ $sitePages[$page->slug] }}</h1>
                <p class="cms-lead">Changes go live immediately on <strong>{{ $publicUrl }}</strong>.</p>
            </div>

            <div class="cms-actions">
                <a class="cms-btn" href="{{ route('backoffice.cms.settings.edit') }}">
                    <i class="bi bi-sliders" aria-hidden="true"></i>
                    Site settings
                </a>
                <a class="cms-btn" href="{{ $publicUrl }}" target="_blank" rel="noopener">
                    <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
                    View page
                </a>
            </div>
        </header>

        <nav class="cms-tabs" aria-label="Public pages">
            @foreach ($sitePages as $slug => $label)
                <a class="cms-tab {{ $page->slug === $slug ? 'is-active' : '' }}"
                    href="{{ route('backoffice.cms.pages.edit', $slug) }}"
                    @if ($page->slug === $slug) aria-current="page" @endif>
                    {{ $label }}
                </a>
            @endforeach
        </nav>

        <section class="cms-panel" aria-labelledby="page-details-title">
            <h2 class="cms-panel__title" id="page-details-title">Page details</h2>
            <p class="cms-panel__lead">The title and search details for this public route.</p>

            <form method="POST" action="{{ $formAction }}">
                @csrf
                @method('PATCH')

                <div class="cms-form-grid">
                    <div class="cms-field cms-form-grid--full">
                        <label for="pageTitle">Title</label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" id="pageTitle"
                            name="title" value="{{ old('title', $page->title) }}" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="cms-field cms-form-grid--full">
                        <label for="pageSeoTitle">SEO title</label>
                        <input type="text" class="form-control @error('seo_title') is-invalid @enderror"
                            id="pageSeoTitle" name="seo_title" value="{{ old('seo_title', $page->seo_title) }}">
                        @error('seo_title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="cms-field cms-form-grid--full">
                        <label for="pageSeoDescription">SEO description</label>
                        <textarea class="form-control @error('seo_description') is-invalid @enderror" id="pageSeoDescription"
                            name="seo_description" rows="3">{{ old('seo_description', $page->seo_description) }}</textarea>
                        @error('seo_description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="cms-form-footer">
                    <button type="submit" class="cms-btn cms-btn--primary">
                        <i class="bi bi-check2" aria-hidden="true"></i>
                        Save page
                    </button>
                </div>
            </form>
        </section>

        <section class="cms-panel" aria-labelledby="page-sections-title">
            <div class="cms-head" style="margin-bottom: 1.25rem; padding-bottom: 1.25rem;">
                <div>
                    <h2 class="cms-panel__title" id="page-sections-title">Sections</h2>
                    <p class="cms-panel__lead mb-0">Drag the handle to reorder. Hidden sections stay out of the public
                        page.</p>
                </div>
                <button class="cms-btn cms-btn--primary" type="button" data-bs-toggle="modal"
                    data-bs-target="#addSectionModal">
                    <i class="bi bi-plus-lg" aria-hidden="true"></i>
                    Add section
                </button>
            </div>

            @if ($sections->isEmpty())
                <div class="cms-empty">
                    <p class="mb-2">This page has no sections yet.</p>
                    <button class="cms-btn cms-btn--primary" type="button" data-bs-toggle="modal"
                        data-bs-target="#addSectionModal">Add the first section</button>
                </div>
            @else
                <div class="cms-section-list" id="sectionList">
                    @foreach ($sections as $section)
                        @php
                            $definition = \App\Laravel\Models\PageSection::definition($section->type);
                            $variant = $definition['variants'][$section->field('variant')] ?? '';
                            $open = (int) request('section') === (int) $section->id || $errors->any();
                        @endphp
                        <article class="cms-section-card" data-section-id="{{ $section->id }}">
                            <div class="cms-section-card__head">
                                <span class="cms-drag" title="Drag to reorder" aria-hidden="true">
                                    <i class="bi bi-grip-vertical"></i>
                                </span>

                                <div class="cms-section-card__identity">
                                    <span class="cms-section-card__type">{{ $definition['label'] }}</span>
                                    <span class="cms-section-card__meta">
                                        {{ $variant ?: 'No variant' }} &middot; position {{ $loop->iteration }}
                                    </span>
                                </div>

                                <span class="cms-badge cms-badge--{{ $section->is_visible ? 'published' : 'draft' }}">
                                    {{ $section->is_visible ? 'Visible' : 'Hidden' }}
                                </span>

                                <button class="cms-btn cms-btn--small" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#sectionBody{{ $section->id }}"
                                    aria-expanded="{{ $open ? 'true' : 'false' }}"
                                    aria-controls="sectionBody{{ $section->id }}">
                                    <i class="bi bi-pencil" aria-hidden="true"></i>
                                    Edit
                                </button>

                                <form method="POST" action="{{ route('backoffice.cms.sections.destroy', $section->id) }}"
                                    onsubmit="return confirm('Remove this section from the page?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="cms-btn cms-btn--small cms-btn--danger" type="submit"
                                        aria-label="Remove {{ $definition['label'] }} section">
                                        <i class="bi bi-trash3" aria-hidden="true"></i>
                                    </button>
                                </form>
                            </div>

                            <div class="collapse {{ $open ? 'show' : '' }}" id="sectionBody{{ $section->id }}">
                                <div class="cms-section-card__body">
                                    @include(\App\Laravel\Models\PageSection::form_view($section->type), [
                                        'section' => $section,
                                        'formAction' => route('backoffice.cms.sections.update', $section->id),
                                        'formMethod' => 'PATCH',
                                    ])
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>

        <div class="modal fade portal-modal" id="addSectionModal" tabindex="-1" aria-labelledby="addSectionTitle"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <form method="POST" action="{{ route('backoffice.cms.sections.store', $page->slug) }}">
                        @csrf

                        <div class="modal-header">
                            <h2 class="modal-title" id="addSectionTitle">Add a section</h2>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>

                        <div class="modal-body">
                            <p class="mb-3">Choose a section type. It is added with placeholder content that you can
                                edit right away.</p>

                            <div class="cms-add-grid">
                                @foreach ($section_types as $type => $label)
                                    @php $definition = \App\Laravel\Models\PageSection::definition($type); @endphp
                                    <button class="cms-add-card" type="submit" name="type"
                                        value="{{ $type }}">
                                        <strong>{{ $label }}</strong>
                                        <span>{{ $definition['description'] }}</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="cms-btn" data-bs-dismiss="modal">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('portal-styles')
    @include('backoffice.cms._styles')
@endsection

@section('portal-scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const list = document.getElementById('sectionList');

            if (list && typeof Sortable !== 'undefined') {
                Sortable.create(list, {
                    handle: '.cms-drag',
                    animation: 150,
                    onEnd: () => {
                        const positions = [...list.querySelectorAll('[data-section-id]')]
                            .map((element) => Number(element.dataset.sectionId));

                        fetch('{{ route('backoffice.cms.sections.reorder', $page->slug) }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json'
                                },
                                body: JSON.stringify({
                                    positions
                                })
                            })
                            .then((response) => {
                                if (!response.ok) throw new Error();
                            })
                            .catch(() => window.location.reload());
                    }
                });
            }
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>
@endsection
