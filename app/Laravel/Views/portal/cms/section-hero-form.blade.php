@extends('portal._layouts.main')

@php
    $content = $section->content ?? [];
@endphp

@section('portal-content')
    <div style="max-width: 60rem; margin: 0 auto;">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
            <div>
                <p class="portal-eyebrow mb-2">Content Management System</p>
                <h1 class="h3 mb-1">Edit hero</h1>
                <p class="text-muted mb-0">{{ $page->title }} · /{{ $page->slug }}</p>
            </div>
            <a href="{{ route('portal.cms.'.$page->slug) }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left" aria-hidden="true"></i>
                Back to {{ $page->title }}
            </a>
        </div>

        <div class="card">
            <div class="card-body">
                <form method="POST"
                    action="{{ route('portal.cms.sections.update', ['page' => $page->slug, 'section' => $section->id]) }}"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="hero-variant">Variant</label>
                            <select class="form-select @error('variant') is-invalid @enderror" id="hero-variant"
                                name="variant" required>
                                @foreach (\App\Laravel\Models\PageSection::variants('hero') as $value => $label)
                                    <option value="{{ $value }}" @selected(old('variant', $content['variant'] ?? $page->slug) === $value)>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            @error('variant')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="hero-article">Article</label>
                            <select class="form-select @error('article_id') is-invalid @enderror" id="hero-article"
                                name="article_id">
                                <option value="">No article</option>
                                @foreach ($articles as $article)
                                    <option value="{{ $article->id }}" @selected((string) old('article_id', $content['article_id'] ?? '') === (string) $article->id)>
                                        {{ $article->title }}
                                    </option>
                                @endforeach
                            </select>
                            @error('article_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            @if ($articles->isEmpty())
                                <p class="portal-hint">Create an article first if you want the hero to pull its image and text.</p>
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="hero-title">Title override</label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" id="hero-title"
                                name="title" maxlength="255"
                                value="{{ old('title', $content['title'] ?? '') }}">
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <p class="portal-hint">Leave blank to use the article title.</p>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="hero-category">Category override</label>
                            <input type="text" class="form-control @error('category') is-invalid @enderror"
                                id="hero-category" name="category" maxlength="255"
                                value="{{ old('category', $content['category'] ?? '') }}">
                            @error('category')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label" for="hero-deck">Deck override</label>
                            <textarea class="form-control @error('deck') is-invalid @enderror" id="hero-deck" name="deck"
                                rows="3" maxlength="500">{{ old('deck', $content['deck'] ?? '') }}</textarea>
                            @error('deck')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <p class="portal-hint">Leave blank to use the article excerpt.</p>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="hero-image">Hero image</label>
                            <input type="file" class="form-control @error('image') is-invalid @enderror" id="hero-image"
                                name="image" accept="image/*">
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <p class="portal-hint">JPG, PNG, or WebP up to 5 MB. Optional; falls back to the article image.</p>

                            @php
                                $currentImage = $section->image_path ?? $content['image_path'] ?? null;
                            @endphp

                            @if ($currentImage)
                                <div class="mt-3">
                                    <img src="{{ asset($currentImage) }}" alt="{{ $section->image_alt ?? 'Current hero image' }}"
                                        style="max-width: 100%; height: auto; border: 1px solid #EAEAEA;">
                                </div>
                                <div class="form-check mt-2">
                                    <input class="form-check-input" type="checkbox" value="1" id="hero-remove-image"
                                        name="remove_image" @checked(old('remove_image'))>
                                    <label class="form-check-label" for="hero-remove-image">Remove current image</label>
                                </div>
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="hero-image-alt">Image alt text</label>
                            <input type="text" class="form-control @error('image_alt') is-invalid @enderror"
                                id="hero-image-alt" name="image_alt" maxlength="255"
                                value="{{ old('image_alt', $section->image_alt ?? '') }}">
                            @error('image_alt')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <p class="portal-hint">Describe the image for screen readers. Falls back to the title.</p>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="hero-cta-label">CTA label</label>
                            <input type="text" class="form-control @error('cta_label') is-invalid @enderror"
                                id="hero-cta-label" name="cta_label" maxlength="100"
                                value="{{ old('cta_label', $content['cta_label'] ?? '') }}">
                            @error('cta_label')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <p class="portal-hint">Leave blank to use the variant default.</p>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="hero-url">CTA URL</label>
                            <input type="url" class="form-control @error('url') is-invalid @enderror" id="hero-url"
                                name="url" maxlength="255" value="{{ old('url', $content['url'] ?? '') }}">
                            @error('url')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <p class="portal-hint">Leave blank to use the variant default.</p>
                        </div>

                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="1" id="hero-visible"
                                    name="is_visible" @checked(old('is_visible', $section->is_visible))>
                                <label class="form-check-label" for="hero-visible">Visible on the public page</label>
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
