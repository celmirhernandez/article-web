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

            <form method="POST" action="{{ route('backoffice.articles.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="cms-form-grid">
                    <div class="cms-field">
                        <label for="articleName">Article title</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="articleName"
                            name="name" value="{{ old('name') }}" maxlength="30" required>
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
                                <option value="{{ $author->id }}" @selected(old('user_id') == $author->id)>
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
                            name="description" rows="8" required>{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="cms-field cms-form-grid--full">
                        <label for="articleImage">Article image</label>
                        <input type="file" class="form-control @error('image') is-invalid @enderror" id="articleImage"
                            name="image" accept="image/jpeg,image/png" required>
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <p class="cms-hint">JPG or PNG.</p>
                    </div>
                </div>

                <div class="cms-form-footer">
                    <button type="submit" class="cms-btn cms-btn--primary">
                        <i class="bi bi-check2" aria-hidden="true"></i>
                        Publish article
                    </button>
                    <a class="cms-btn" href="{{ route('backoffice.articles.index') }}">Cancel</a>
                </div>
            </form>
        </section>
    </div>
@endsection

@section('portal-styles')
    @include('backoffice._components.cms-styles')
@endsection
