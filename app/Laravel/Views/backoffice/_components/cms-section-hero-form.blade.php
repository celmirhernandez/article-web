@php
    $variants = \App\Laravel\Models\PageSection::variants('hero');
    $articles = \App\Laravel\Models\Article::query()
        ->whereNotNull('name')
        ->whereRaw("TRIM(name) <> ''")
        ->orderBy('name')
        ->get(['id', 'name']);
    $actionsText = old('actions_text', collect($section->field('actions', []))
        ->map(fn ($action) => trim(($action['label'] ?? '').' | '.($action['url'] ?? '').' | '.($action['style'] ?? '')))
        ->implode("\n"));
@endphp

<form method="POST" action="{{ $formAction }}" enctype="multipart/form-data">
    @csrf
    @method($formMethod)
    <input type="hidden" name="type" value="hero">

    <div class="cms-form-grid">
        <div class="cms-field">
            <label for="heroVariant{{ $section->id }}">Layout</label>
            <select class="form-select" id="heroVariant{{ $section->id }}" name="content[variant]">
                @foreach ($variants as $value => $label)
                    <option value="{{ $value }}" @selected(old('content.variant', $section->field('variant', 'standard')) === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('content.variant')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="cms-field">
            <label for="heroArticle{{ $section->id }}">Featured article</label>
            <select class="form-select" id="heroArticle{{ $section->id }}" name="content[article_id]">
                <option value="">— None —</option>
                @foreach ($articles as $article)
                    <option value="{{ $article->id }}" @selected((string) old('content.article_id', $section->field('article_id')) === (string) $article->id)>{{ $article->name }}</option>
                @endforeach
            </select>
            <p class="cms-hint">Used by the Featured layout. Its title, description, and image fill the hero; an uploaded image overrides the article image.</p>
        </div>

        <div class="cms-field">
            <label for="heroEyebrow{{ $section->id }}">Eyebrow</label>
            <input type="text" class="form-control" id="heroEyebrow{{ $section->id }}"
                name="content[eyebrow]" value="{{ old('content.eyebrow', $section->field('eyebrow')) }}">
        </div>

        <div class="cms-field cms-form-grid--full">
            <label for="heroHeadline{{ $section->id }}">Headline</label>
            <input type="text" class="form-control @error('content.headline') is-invalid @enderror"
                id="heroHeadline{{ $section->id }}" name="content[headline]"
                value="{{ old('content.headline', $section->field('headline')) }}" required>
            @error('content.headline')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="cms-field cms-form-grid--full">
            <label for="heroSubheadline{{ $section->id }}">Supporting line</label>
            <textarea class="form-control" id="heroSubheadline{{ $section->id }}" name="content[subheadline]"
                rows="2">{{ old('content.subheadline', $section->field('subheadline')) }}</textarea>
        </div>

        <div class="cms-field">
            <label for="heroMeta{{ $section->id }}">Meta line</label>
            <input type="text" class="form-control" id="heroMeta{{ $section->id }}"
                name="content[meta]" value="{{ old('content.meta', $section->field('meta')) }}">
            <p class="cms-hint">Small uppercase line below the supporting text.</p>
        </div>

        <div class="cms-field">
            <label for="heroImageAlt{{ $section->id }}">Image alt text</label>
            <input type="text" class="form-control" id="heroImageAlt{{ $section->id }}" name="image_alt"
                value="{{ old('image_alt', $section->image_alt) }}">
            <p class="cms-hint">Describe the image for screen readers.</p>
        </div>

        <div class="cms-field cms-form-grid--full">
            <label for="heroActions{{ $section->id }}">Buttons</label>
            <textarea class="form-control" id="heroActions{{ $section->id }}" name="actions_text" rows="3"
                placeholder="Read the journal | /articles | primary">{{ $actionsText }}</textarea>
            <p class="cms-hint">One button per line: label | URL | style. Styles: primary, outline, link.</p>
        </div>

        <div class="cms-field cms-form-grid--full">
            <label for="heroImage{{ $section->id }}">Background image</label>
            <input type="file" class="form-control" id="heroImage{{ $section->id }}" name="image"
                accept="image/*">
            <p class="cms-hint">Optional. JPG, PNG, or WebP up to 4 MB.</p>

            @if ($section->image_path)
                <img class="cms-image-preview" src="{{ $section->image_url }}" alt="{{ $section->image_alt ?? '' }}">
                <div class="cms-check">
                    <input type="checkbox" id="heroRemoveImage{{ $section->id }}" name="remove_image" value="1">
                    <label for="heroRemoveImage{{ $section->id }}">Remove the current image</label>
                </div>
            @endif
        </div>

        <div class="cms-field cms-form-grid--full">
            <div class="cms-check">
                <input type="checkbox" id="heroVisible{{ $section->id }}" name="is_visible" value="1"
                    @checked(old('is_visible', $section->is_visible ?? true))>
                <label for="heroVisible{{ $section->id }}">Show this section on the public page</label>
            </div>
        </div>
    </div>

    <div class="cms-form-footer">
        <button type="submit" class="cms-btn cms-btn--primary">
            <i class="bi bi-check2" aria-hidden="true"></i>
            Save section
        </button>
    </div>
</form>
