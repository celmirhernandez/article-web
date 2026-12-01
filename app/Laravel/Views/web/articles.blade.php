@extends('web._layouts.main')

@section('content')
    <div class="articles-page">
        @foreach ($sections as $section)
            @include(\App\Laravel\Models\PageSection::public_view($section->type), ['section' => $section])
        @endforeach

        @if ($articles->count() > 0)
            <section class="site-article-list">
                <div class="site-container">
                    <div class="site-article-list__grid site-article-list__grid--grid">
                        @foreach ($articles as $article)
                            @include('web._components.article-card', ['article' => $article])
                        @endforeach
                    </div>

                    @if ($articles->hasPages())
                        <div class="site-pagination">
                            {{ $articles->links('pagination::bootstrap-5') }}
                        </div>
                    @endif
                </div>
            </section>
        @endif
    </div>
@endsection

@push('page-style')
    <style>
        @verbatim
        .articles-page {
            background: var(--tb-paper);
        }
        @endverbatim
    </style>
@endpush
