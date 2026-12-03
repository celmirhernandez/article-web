@php
    $editing = isset($article);
@endphp

<form method="POST"
    action="{{ $editing ? route('portal.articles.update', $article->id) : route('portal.articles.store') }}"
    enctype="multipart/form-data" class="portal-articles__form">
    @csrf
    @if ($editing)
        @method('PUT')
    @endif

    <div class="portal-articles__form-grid">
        <div class="portal-articles__field">
            <label class="portal-label" for="name">Article title</label>
            <input class="form-control @error('name') is-invalid @enderror" id="name" name="name" type="text"
                value="{{ old('name', $editing ? $article->name : '') }}" maxlength="30" required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="portal-articles__field">
            <label class="portal-label" for="description">Description</label>
            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description"
                rows="8" required>{{ old('description', $editing ? $article->description : '') }}</textarea>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="portal-articles__field">
            <label class="portal-label" for="image">Article image</label>

            @if ($editing && $article->image_url)
                <div class="portal-articles__current-image">
                    <p class="portal-articles__meta">Current image</p>
                    <img src="{{ $article->image_url }}" alt="{{ $article->name }}">
                </div>
            @endif

            <input class="form-control @error('image') is-invalid @enderror" id="image" name="image" type="file"
                accept="image/jpeg,image/png" @if (! $editing) required @endif>
            @error('image')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

            <p class="portal-hint">
                {{ $editing ? 'Leave empty to keep the current image.' : 'JPG or PNG, up to 5 MB.' }}
            </p>
        </div>

        <div class="portal-articles__form-actions">
            <button class="portal-articles__save" type="submit">
                {{ $editing ? 'Save changes' : 'Publish article' }}
            </button>
            <a class="portal-articles__cancel"
                href="{{ $editing ? route('portal.articles.show', $article->id) : route('portal.articles.index') }}">Cancel</a>
        </div>
    </div>
</form>
