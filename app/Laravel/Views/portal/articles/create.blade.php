@extends('portal._layouts.main')

@php
    $page_title = 'New article';
@endphp

@section('portal-content')
    <div class="portal-article-form">
        <header class="portal-article-form__head">
            <div>
                <p class="portal-eyebrow">Articles Management</p>
                <h1 class="portal-article-form__title">New article</h1>
                <p class="portal-article-form__lead">
                    Write the story, add a short excerpt, and choose a cover image for The Blogs.
                </p>
            </div>
            <a href="{{ route('portal.articles.index') }}" class="portal-article-form__back">
                <i class="bi bi-arrow-left" aria-hidden="true"></i>
                Back to articles
            </a>
        </header>

        <section class="portal-article-form__panel" aria-labelledby="article-form-title">
            <h2 class="portal-article-form__panel-title" id="article-form-title">Article details</h2>
            <p class="portal-article-form__panel-lead">
                The title is required. Everything else is optional.
            </p>

            <form method="POST" action="" enctype="multipart/form-data">
                @csrf

                <div class="portal-article-form__fields">
                    <div class="portal-article-form__field">
                        <label class="portal-label" for="article-title">Title</label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" id="article-title"
                            name="title" value="{{ old('title') }}" maxlength="255" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="portal-article-form__field">
                        <label class="portal-label" for="article-excerpt">Excerpt</label>
                        <textarea class="form-control @error('excerpts') is-invalid @enderror" id="article-excerpt" name="excerpts"
                            rows="3" maxlength="255">{{ old('excerpts') }}</textarea>
                        @error('excerpts')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <p class="portal-hint">A short summary shown in article listings. Up to 255 characters.</p>
                    </div>

                    <div class="portal-article-form__field">
                        <label class="portal-label" for="article-description">Content</label>
                        <textarea class="form-control editor @error('description') is-invalid @enderror" id="article-description"
                            name="description">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="portal-article-form__field">
                        <label class="portal-label" for="article-image">Cover image</label>
                        <input type="file" class="form-control @error('image') is-invalid @enderror" id="article-image"
                            name="image" accept="image/*" aria-describedby="article-image-hint">
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <p class="portal-hint" id="article-image-hint">JPG, PNG, or WebP up to 5 MB. Optional.</p>
                    </div>
                </div>

                <div class="portal-article-form__actions">
                    <button type="submit" class="portal-article-form__save">Save article</button>
                    <a href="{{ route('portal.articles.index') }}" class="portal-article-form__cancel">Cancel</a>
                </div>
            </form>
        </section>
    </div>
@endsection

@section('portal-styles')
    <style>
        .portal-article-form {
            max-width: 60rem;
            margin: 0 auto;
        }

        .portal-article-form__head {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            justify-content: space-between;
            gap: 1rem 2rem;
            padding-bottom: clamp(1.5rem, 3vw, 2.25rem);
            margin-bottom: clamp(2rem, 4vw, 2.5rem);
            border-bottom: 1px solid var(--portal-line);
        }

        .portal-article-form__title {
            margin: 0 0 0.55rem;
            color: var(--portal-ink);
            font-family: "Playfair Display SC", serif;
            font-size: clamp(1.9rem, 4vw, 3rem);
            font-weight: 700;
            line-height: 1.1;
            letter-spacing: -0.01em;
        }

        .portal-article-form__lead {
            max-width: 38rem;
            margin: 0;
            color: var(--portal-muted);
            font-size: 0.94rem;
            line-height: 1.6;
        }

        .portal-article-form__back {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding-bottom: 0.2rem;
            border-bottom: 1px solid var(--portal-gold);
            color: var(--portal-muted);
            font-size: 0.66rem;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-decoration: none;
            text-transform: uppercase;
            transition: color 0.2s ease, gap 0.2s ease;
        }

        .portal-article-form__back:hover {
            gap: 0.55rem;
            color: var(--portal-navy);
        }

        .portal-article-form__panel {
            padding: clamp(1.4rem, 3vw, 2rem);
            border: 1px solid var(--portal-line);
            border-top: 3px solid var(--portal-gold);
            border-radius: 2px;
            background-color: var(--portal-paper);
            box-shadow: 0 1px 2px rgba(34, 34, 34, 0.04), 0 12px 32px rgba(34, 34, 34, 0.05);
        }

        .portal-article-form__panel-title {
            margin: 0 0 0.4rem;
            color: var(--portal-ink);
            font-family: "Playfair Display", serif;
            font-size: 1.3rem;
            font-weight: 600;
            line-height: 1.2;
        }

        .portal-article-form__panel-lead {
            margin: 0 0 1.5rem;
            color: var(--portal-muted);
            font-size: 0.86rem;
            line-height: 1.6;
        }

        .portal-article-form__fields {
            display: grid;
            gap: 1.35rem;
        }

        .portal-article-form .form-control {
            padding: 0.75rem 0.9rem;
            border: 1px solid #ded9c9;
            border-radius: 2px;
            background-color: #FFFFFF;
            color: #1f2937;
            font-size: 0.95rem;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .portal-article-form .form-control:hover {
            border-color: var(--portal-lavender);
        }

        .portal-article-form .form-control:focus {
            border-color: var(--portal-violet);
            box-shadow: 0 0 0 3px rgba(96, 97, 182, 0.15);
            outline: none;
        }

        .portal-article-form .form-control.is-invalid {
            border-color: #C0392B;
        }

        .portal-article-form .form-control.is-invalid:focus {
            box-shadow: 0 0 0 3px rgba(192, 57, 43, 0.12);
        }

        .portal-article-form textarea.form-control {
            resize: vertical;
        }

        .portal-article-form .form-control[type="file"] {
            padding: 0.55rem 0.65rem;
        }

        .portal-article-form .form-control[type="file"]::file-selector-button {
            margin-right: 0.75rem;
            padding: 0.45rem 0.8rem;
            border: 0;
            border-radius: 2px;
            background-color: var(--portal-sand);
            color: var(--portal-navy);
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        .portal-article-form .form-control[type="file"]::file-selector-button:hover {
            background-color: var(--portal-cream);
            color: var(--portal-navy);
        }

        .portal-article-form .ck.ck-editor__top .ck-sticky-panel .ck-toolbar {
            border: 1px solid #ded9c9;
            border-bottom: 0;
            border-radius: 2px 2px 0 0;
            background-color: var(--portal-sand);
        }

        .portal-article-form .ck.ck-editor__main>.ck-editor__editable {
            min-height: 18rem;
            border: 1px solid #ded9c9;
            border-radius: 0 0 2px 2px;
            background-color: #FFFFFF;
            box-shadow: none;
        }

        .portal-article-form .ck-editor__editable_inline {
            min-height: 18rem;
        }

        .portal-article-form .ck.ck-editor__main>.ck-editor__editable.ck-focused {
            border-color: var(--portal-violet);
            box-shadow: 0 0 0 3px rgba(96, 97, 182, 0.15);
        }

        .portal-article-form .ck.ck-content {
            color: var(--portal-ink);
            font-family: "Source Sans 3", sans-serif;
            font-size: 0.95rem;
            line-height: 1.7;
        }

        .portal-article-form .ck.ck-button:focus-visible {
            outline: 2px solid var(--portal-violet);
            outline-offset: 2px;
        }

        .portal-article-form__actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 1rem;
            margin-top: 1.75rem;
        }

        .portal-article-form__save {
            padding: 0.8rem 1.5rem;
            border: 1px solid var(--portal-navy);
            border-radius: 2px;
            background-color: var(--portal-navy);
            color: #FFFFFF;
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            transition: background-color 0.2s ease, border-color 0.2s ease;
        }

        .portal-article-form__save:hover {
            border-color: var(--portal-violet);
            background-color: var(--portal-violet);
            color: #FFFFFF;
        }

        .portal-article-form__cancel {
            color: var(--portal-muted);
            font-size: 0.82rem;
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .portal-article-form__cancel:hover {
            color: var(--portal-navy);
        }

        .portal-article-form__back:focus-visible,
        .portal-article-form__save:focus-visible,
        .portal-article-form__cancel:focus-visible,
        .portal-article-form .form-control:focus-visible {
            outline: 2px solid var(--portal-violet);
            outline-offset: 3px;
        }

        @media (max-width: 767.98px) {
            .portal-article-form__head {
                align-items: flex-start;
            }

            .portal-article-form__panel {
                padding: 1.25rem;
            }

            .portal-article-form .ck.ck-editor__main>.ck-editor__editable,
            .portal-article-form .ck-editor__editable_inline {
                min-height: 15rem;
            }
        }

        @media (max-width: 575.98px) {
            .portal-article-form__actions {
                align-items: stretch;
            }

            .portal-article-form__save {
                width: 100%;
            }
        }
    </style>
@endsection

@section('portal-scripts')
    <script src="{{ asset('assets/libs/ckeditor5/build/ckeditor.js') }}"></script>
    <script>
        ClassicEditor.create(document.querySelector('.editor'), {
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
        }).catch(error => console.error(error));
    </script>
@endsection
