@extends('portal._layouts.main')

@php
    $content = $section->content ?? [];
@endphp

@section('portal-content')
    <div style="max-width: 60rem; margin: 0 auto;">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
            <div>
                <p class="portal-eyebrow mb-2">Content Management System</p>
                <h1 class="h3 mb-1">Edit article list</h1>
                <p class="text-muted mb-0">{{ $page->title }} &middot; /{{ $page->slug }}</p>
            </div>
            <a href="{{ route('portal.cms.'.$page->slug) }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left" aria-hidden="true"></i>
                Back to {{ $page->title }}
            </a>
        </div>

        <div class="card">
            <div class="card-body">
                <form method="POST"
                    action="{{ route('portal.cms.sections.update', ['page' => $page->slug, 'section' => $section->id]) }}">
                    @csrf
                    @method('PUT')

                    <input type="hidden" name="variant" value="default">

                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label" for="article-list-title">Title</label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror"
                                id="article-list-title" name="title" maxlength="255"
                                value="{{ old('title', $content['title'] ?? '') }}">
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <p class="portal-hint">Leave blank to use &ldquo;Latest Articles&rdquo;.</p>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label" for="article-list-limit">Number of articles</label>
                            <input type="number" class="form-control @error('limit') is-invalid @enderror"
                                id="article-list-limit" name="limit" min="1" max="24"
                                value="{{ old('limit', $content['limit'] ?? 6) }}">
                            @error('limit')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="article-list-cta-label">CTA label</label>
                            <input type="text" class="form-control @error('cta_label') is-invalid @enderror"
                                id="article-list-cta-label" name="cta_label" maxlength="100"
                                value="{{ old('cta_label', $content['cta_label'] ?? '') }}">
                            @error('cta_label')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <p class="portal-hint">Leave blank to hide the link.</p>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="article-list-url">CTA URL</label>
                            <input type="url" class="form-control @error('url') is-invalid @enderror"
                                id="article-list-url" name="url" maxlength="255"
                                value="{{ old('url', $content['url'] ?? '') }}">
                            @error('url')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <p class="portal-hint">Leave blank to link to the articles page.</p>
                        </div>

                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="1" id="article-list-visible"
                                    name="is_visible" @checked(old('is_visible', $section->is_visible))>
                                <label class="form-check-label" for="article-list-visible">Visible on the public page</label>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-2 mt-4">
                        <button type="submit" class="btn btn-dark">Save section</button>
                        <a href="{{ route('portal.cms.'.$page->slug) }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
