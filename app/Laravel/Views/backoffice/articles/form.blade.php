@extends('backoffice._layouts.main')

@section('portal-content')
    <div class="cms-page">
        <header class="cms-head">
            <div>
                <p class="portal-eyebrow">Portal</p>
                <h1 class="cms-title">Create article</h1>
                <p class="cms-lead">Publish a new story under a member's name.</p>
            </div>

            <div class="cms-actions">
                <a class="cms-btn" href="{{ route('backoffice.articles.index') }}">
                    <i class="bi bi-arrow-left" aria-hidden="true"></i>
                    Back to articles
                </a>
            </div>
        </header>

        <section class="cms-panel" aria-labelledby="article-details-title">
            <h2 class="cms-panel__title" id="article-details-title">Article details</h2>
            <p class="cms-panel__lead">Choose the member who wrote the article. The author is required.</p>

            @php
                $editing = isset($article);
            @endphp

            <form method="POST"
                action="{{ $editing ? route('backoffice.articles.update', $article->id) : route('backoffice.articles.store') }}"
                enctype="multipart/form-data">
                @csrf
                @if ($editing)
                    @method('PATCH')
                @endif

                <div class="cms-form-grid">
                    <div class="cms-field">
                        <label for="articleName">Article title</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="articleName"
                            name="name" value="{{ old('name', $editing ? $article->name : '') }}" maxlength="80"
                            required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="cms-field">
                        <label for="articleAuthor">Author</label>
                        <select class="form-select @error('user_id') is-invalid @enderror" id="articleAuthor" name="user_id"
                            required>
                            <option value="">Select an author</option>
                            @foreach ($users as $author)
                                <option value="{{ $author->id }}" @selected(old('user_id', $editing ? $article->user_id : '') == $author->id)>
                                    {{ $author->name ?: $author->email }}
                                </option>
                            @endforeach
                        </select>
                        @error('user_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="cms-field cms-form-grid--full">
                        <label for="articleDescription">Summary</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" id="articleDescription"
                            name="description" rows="3" required>{{ old('description', $editing ? $article->description : '') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="cms-field cms-form-grid--full">
                        <label for="articleContent">Article body</label>
                        <textarea class="form-control editor @error('content') is-invalid @enderror" id="articleContent"
                            name="content" rows="12">{{ old('content', $editing ? $article->content : '') }}</textarea>
                        @error('content')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="cms-field">
                        <label for="articleCategory">Category</label>
                        <input type="text" class="form-control @error('category') is-invalid @enderror"
                            id="articleCategory" name="category"
                            value="{{ old('category', $editing ? $article->category : '') }}" maxlength="255">
                        @error('category')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="cms-field">
                        <label for="articleExcerpt">Excerpt</label>
                        <textarea class="form-control @error('excerpt') is-invalid @enderror" id="articleExcerpt"
                            name="excerpt" rows="3" maxlength="255">{{ old('excerpt', $editing ? $article->excerpt : '') }}</textarea>
                        @error('excerpt')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="cms-field">
                        <label for="articleSeoTitle">SEO title</label>
                        <input type="text" class="form-control @error('seo_title') is-invalid @enderror"
                            id="articleSeoTitle" name="seo_title"
                            value="{{ old('seo_title', $editing ? $article->seo_title : '') }}" maxlength="255">
                        @error('seo_title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="cms-field">
                        <label for="articleSeoDescription">SEO description</label>
                        <textarea class="form-control @error('seo_description') is-invalid @enderror"
                            id="articleSeoDescription" name="seo_description" rows="3"
                            maxlength="255">{{ old('seo_description', $editing ? $article->seo_description : '') }}</textarea>
                        @error('seo_description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="cms-field cms-form-grid--full">
                        <label for="articleImage">Article image</label>
                        @if ($editing && $article->image_url)
                            <div class="mb-2">
                                <span class="cms-label">Current image</span>
                                <img class="cms-image-preview" src="{{ $article->image_url }}" alt="{{ $article->name }}">
                            </div>
                        @endif
                        <input type="file" class="form-control @error('image') is-invalid @enderror" id="articleImage"
                            name="image" accept="image/jpeg,image/png" @if (!$editing) required @endif>
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <p class="cms-hint">
                            {{ $editing ? 'JPG or PNG, up to 5 MB. Leave blank to keep the current image.' : 'JPG or PNG, up to 5 MB.' }}
                        </p>
                    </div>
                </div>

                <div class="cms-form-footer">
                    <button type="submit" class="cms-btn cms-btn--primary">
                        <i class="bi bi-check2" aria-hidden="true"></i>
                        {{ $editing ? 'Save changes' : 'Publish article' }}
                    </button>
                    <a class="cms-btn" href="{{ route('backoffice.articles.index') }}">Cancel</a>
                </div>
            </form>

        </section>
    </div>
@endsection
