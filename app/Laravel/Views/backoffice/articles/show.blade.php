@extends('backoffice._layouts.main')

@section('portal-content')
    @php
        $isArchived = $article->trashed();
    @endphp

    <div class="cms-page">
        <header class="cms-head">
            <div>
                <p class="portal-eyebrow">Article</p>
                <h1 class="cms-title">{{ $article->name ?: 'Untitled article' }}</h1>
                <p class="cms-lead">
                    {{ $article->user?->name ?: 'Unknown author' }}
                    &middot; published {{ $article->created_at?->format('F j, Y') ?? '—' }}
                </p>
            </div>

            <div class="cms-actions">
                <a class="cms-btn" href="{{ route('backoffice.articles.index') }}">
                    <i class="bi bi-arrow-left" aria-hidden="true"></i>
                    Back to articles
                </a>
                @unless ($isArchived)
                    <a class="cms-btn" href="{{ route('web.article', $article->id) }}" target="_blank" rel="noopener">
                        <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
                        View public
                    </a>
                @endunless
            </div>
        </header>

        @if ($isArchived)
            <section class="cms-panel" aria-labelledby="article-archived-title">
                <h2 class="cms-panel__title" id="article-archived-title">Archived article</h2>
                <p class="cms-panel__lead">This article was archived on
                    {{ $article->deleted_at?->format('F j, Y') ?? 'an unknown date' }} and is hidden from the public
                    site. Restore it to make it live again.</p>

                <div class="cms-form-grid">
                    <div class="cms-field">
                        <span class="cms-label">Author</span>
                        <p class="mb-0">{{ $article->user?->name ?: '—' }}</p>
                    </div>
                    <div class="cms-field">
                        <span class="cms-label">Description</span>
                        <p class="mb-0">{{ $article->description ?: '—' }}</p>
                    </div>
                    @if ($article->image_url)
                        <div class="cms-field cms-form-grid--full">
                            <span class="cms-label">Article image</span>
                            <img class="cms-image-preview" src="{{ $article->image_url }}" alt="{{ $article->name }}">
                        </div>
                    @endif
                </div>

                <div class="cms-form-footer">
                    <form method="POST" action="{{ route('backoffice.articles.restore', $article->id) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="cms-btn cms-btn--primary">
                            <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>
                            Restore article
                        </button>
                    </form>
                </div>
            </section>
        @else
            <section class="cms-panel" aria-labelledby="article-details-title">
                <h2 class="cms-panel__title" id="article-details-title">Article details</h2>
                <p class="cms-panel__lead">Update the title, author, description, or image for this article.</p>

                <form method="POST" action="{{ route('backoffice.articles.update', $article->id) }}"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')

                    <div class="cms-form-grid">
                        <div class="cms-field">
                            <label for="articleName">Article title</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="articleName"
                                name="name" value="{{ old('name', $article->name) }}" maxlength="30" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="cms-field">
                            <label for="articleAuthor">Author</label>
                            <select class="form-select @error('user_id') is-invalid @enderror" id="articleAuthor"
                                name="user_id" required>
                                <option value="">Select an author</option>
                                @foreach ($users as $author)
                                    <option value="{{ $author->id }}"
                                        @selected(old('user_id', $article->user_id) == $author->id)>
                                        {{ $author->name ?: $author->email }}
                                    </option>
                                @endforeach
                            </select>
                            @error('user_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="cms-field cms-form-grid--full">
                            <label for="articleDescription">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="articleDescription"
                                name="description" rows="8" required>{{ old('description', $article->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="cms-field cms-form-grid--full">
                            <label for="articleImage">Article image</label>
                            @if ($article->image_url)
                                <div class="mb-2">
                                    <span class="cms-label">Current image</span>
                                    <img class="cms-image-preview" src="{{ $article->image_url }}"
                                        alt="{{ $article->name }}">
                                </div>
                            @endif
                            <input type="file" class="form-control @error('image') is-invalid @enderror" id="articleImage"
                                name="image" accept="image/jpeg,image/png">
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <p class="cms-hint">JPG or PNG. Leave blank to keep the current image.</p>
                        </div>
                    </div>

                    <div class="cms-form-footer">
                        <button type="submit" class="cms-btn cms-btn--primary">
                            <i class="bi bi-check2" aria-hidden="true"></i>
                            Save changes
                        </button>
                        <a class="cms-btn" href="{{ route('backoffice.articles.index') }}">Cancel</a>
                    </div>
                </form>
            </section>

            <section class="cms-panel" aria-labelledby="article-status-title">
                <h2 class="cms-panel__title" id="article-status-title">Article status</h2>
                <p class="cms-panel__lead">Archiving hides the article from the public site. It stays here and can be
                    restored later.</p>

                <div class="d-flex flex-wrap align-items-center gap-3">
                    <span class="cms-badge cms-badge--published">Active</span>

                    <form method="POST" action="{{ route('backoffice.articles.destroy', $article->id) }}"
                        onsubmit="return confirm('Archive this article? It will be hidden from the public site.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="cms-btn cms-btn--danger">
                            <i class="bi bi-archive" aria-hidden="true"></i>
                            Archive article
                        </button>
                    </form>
                </div>
            </section>
        @endif
    </div>
@endsection

@section('portal-styles')
    @include('backoffice._components.cms-styles')
@endsection
