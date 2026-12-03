@extends('backoffice._layouts.main')

@php
    $editing = isset($article);
    $isArchived = $editing && $article->trashed();
@endphp

@section('portal-content')
    <div class="cms-page">
        <header class="cms-head">
            <div>
                <p class="portal-eyebrow">{{ $editing ? 'Article' : 'Portal' }}</p>
                <h1 class="cms-title">{{ $editing ? ($article->name ?: 'Untitled article') : 'Create article' }}</h1>
                @if ($editing)
                    <p class="cms-lead">
                        {{ $article->user?->name ?: 'Unknown author' }}
                        &middot; published {{ $article->created_at?->format('F j, Y') ?? '—' }}
                    </p>
                @else
                    <p class="cms-lead">Publish a new story under a member's name.</p>
                @endif
            </div>

            <div class="cms-actions">
                <a class="cms-btn" href="{{ route('backoffice.articles.index') }}">
                    <i class="bi bi-arrow-left" aria-hidden="true"></i>
                    Back to articles
                </a>
                @if ($editing && !$isArchived)
                    <a class="cms-btn" href="{{ route('web.article', $article->id) }}" target="_blank" rel="noopener">
                        <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
                        View public
                    </a>
                @endif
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
                        <span class="cms-label">Category</span>
                        <p class="mb-0">{{ $article->category ?: '—' }}</p>
                    </div>
                    <div class="cms-field cms-form-grid--full">
                        <span class="cms-label">Summary</span>
                        <div class="mb-0">{!! $article->description ?: '-' !!}</div>
                    </div>
                    <div class="cms-field cms-form-grid--full">
                        <span class="cms-label">Article body</span>
                        <div class="mb-0">{!! $article->content ?: '-' !!}</div>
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
                <p class="cms-panel__lead">
                    {{ $editing ? 'Update the title, author, summary, body, metadata, or image for this article.' : 'Choose the member who wrote the article. The author is required.' }}
                </p>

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
                                    <img class="cms-image-preview" src="{{ $article->image_url }}"
                                        alt="{{ $article->name }}">
                                </div>
                            @endif
                            <input type="file" class="form-control @error('image') is-invalid @enderror"
                                id="articleImage" name="image" accept="image/jpeg,image/png"
                                @if (!$editing) required @endif>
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

            @if ($editing)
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
        @endif
    </div>
@endsection

@section('portal-scripts')
    @unless ($isArchived)
        <script src="{{ asset('assets/libs/ckeditor5/build/ckeditor.js') }}"></script>
        <script>
            document.querySelectorAll('.editor').forEach((element) => {
                ClassicEditor.create(element, {
                    toolbar: [
                        'heading', '|',
                        'bold', 'italic', 'underline', '|',
                        'bulletedList', 'numberedList', 'link', '|',
                        'fontColor', 'fontBackgroundColor', '|',
                        'undo', 'redo'
                    ],
                    heading: {
                        options: [{
                                model: 'paragraph',
                                title: 'Paragraph',
                                class: 'ck-heading_paragraph'
                            },
                            {
                                model: 'heading1',
                                view: 'h1',
                                title: 'Heading 1',
                                class: 'ck-heading_heading1'
                            },
                            {
                                model: 'heading2',
                                view: 'h2',
                                title: 'Heading 2',
                                class: 'ck-heading_heading2'
                            },
                            {
                                model: 'heading3',
                                view: 'h3',
                                title: 'Heading 3',
                                class: 'ck-heading_heading3'
                            }
                        ]
                    }
                }).catch((error) => console.error(error));
            });
        </script>
    @endunless
@endsection
