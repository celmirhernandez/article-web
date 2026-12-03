@extends('portal._layouts.main')

@section('portal-content')
    <div class="portal-articles">
        <nav class="portal-articles__breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('portal.articles.index') }}">My Articles</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Edit article</span>
        </nav>

        <header class="portal-articles__head">
            <div>
                <p class="portal-eyebrow">Member Portal</p>
                <h1 class="portal-articles__title">Edit Article</h1>
                <p class="portal-articles__lead">{{ $article->name }}</p>
            </div>

            <div class="portal-articles__head-actions">
                <a class="portal-articles__button portal-articles__button--ghost"
                    href="{{ route('web.article', $article->id) }}" target="_blank" rel="noopener">
                    <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
                    View public
                </a>
            </div>
        </header>

        <form method="POST" action="{{ route('portal.articles.update', $article->id) }}"
            enctype="multipart/form-data" class="portal-articles__editor">
            @csrf
            @method('PUT')

            <div class="portal-articles__panel portal-articles__main">
                <div class="portal-articles__form-grid">
                    <div class="portal-articles__field">
                        <label class="portal-label" for="name">Article title</label>
                        <input class="form-control @error('name') is-invalid @enderror" id="name" name="name"
                            type="text" value="{{ old('name', $article->name) }}" maxlength="80" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="portal-articles__field">
                        <label class="portal-label" for="description">Summary</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description"
                            rows="3" required>{{ old('description', $article->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="portal-articles__field">
                        <label class="portal-label" for="content">Article body</label>
                        <textarea class="form-control editor @error('content') is-invalid @enderror" id="content" name="content"
                            rows="12">{{ old('content', $article->content) }}</textarea>
                        @error('content')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <aside class="portal-articles__side">
                <div class="portal-articles__panel">
                    <p class="portal-articles__side-title">Cover image</p>

                    @if ($article->image_url)
                        <div class="portal-articles__current-image">
                            <img src="{{ $article->image_url }}" alt="{{ $article->name }}">
                        </div>
                    @endif

                    <div class="portal-articles__field">
                        <label class="portal-label" for="image">{{ $article->image_url ? 'Replace image' : 'Article image' }}</label>
                        <input class="form-control @error('image') is-invalid @enderror" id="image" name="image"
                            type="file" accept="image/jpeg,image/png">
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <p class="portal-hint">
                            @if ($article->image_url)
                                Leave empty to keep the current image.
                            @endif
                            JPG or PNG, up to 5 MB.
                        </p>
                    </div>
                </div>

                <div class="portal-articles__panel">
                    <p class="portal-articles__side-title">Details</p>

                    <div class="portal-articles__field">
                        <label class="portal-label" for="category">Category</label>
                        <input class="form-control @error('category') is-invalid @enderror" id="category" name="category"
                            type="text" value="{{ old('category', $article->category) }}" maxlength="255">
                        @error('category')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="portal-articles__field">
                        <label class="portal-label" for="excerpt">Excerpt</label>
                        <textarea class="form-control @error('excerpt') is-invalid @enderror" id="excerpt" name="excerpt"
                            rows="3" maxlength="255">{{ old('excerpt', $article->excerpt) }}</textarea>
                        @error('excerpt')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="portal-articles__panel">
                    <p class="portal-articles__side-title">SEO</p>

                    <div class="portal-articles__field">
                        <label class="portal-label" for="seo_title">SEO title</label>
                        <input class="form-control @error('seo_title') is-invalid @enderror" id="seo_title"
                            name="seo_title" type="text" value="{{ old('seo_title', $article->seo_title) }}"
                            maxlength="255">
                        @error('seo_title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="portal-articles__field">
                        <label class="portal-label" for="seo_description">SEO description</label>
                        <textarea class="form-control @error('seo_description') is-invalid @enderror" id="seo_description"
                            name="seo_description" rows="3" maxlength="255">{{ old('seo_description', $article->seo_description) }}</textarea>
                        @error('seo_description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="portal-articles__panel portal-articles__side-actions">
                    <button class="portal-articles__save" type="submit">Save changes</button>
                    <a class="portal-articles__cancel"
                        href="{{ route('portal.articles.show', $article->id) }}">Cancel</a>
                </div>
            </aside>
        </form>
    </div>
@endsection
