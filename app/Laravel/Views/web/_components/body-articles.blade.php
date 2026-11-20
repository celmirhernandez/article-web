<style>
    .latest-section {
        padding-top: clamp(1.75rem, 4vw, 3rem);
        padding-bottom: clamp(2.5rem, 5vw, 4rem);
        scroll-margin-top: 96px;
    }

    .latest-card {
        height: 100%;
        border: 1px solid #e6e1d1;
        border-radius: 2px;
        overflow: hidden;
        background: #fff;
        transition: transform 0.25s ease, border-color 0.25s ease;
    }

    .latest-card:hover {
        transform: translateY(-2px);
        border-color: #C9B5E0;
    }

    .latest-image-wrapper {
        overflow: hidden;
        position: relative;
    }

    .latest-image {
        width: 100%;
        height: 230px;
        object-fit: cover;
        display: block;
        transition: transform 0.4s ease;
    }

    .latest-card:hover .latest-image {
        transform: scale(1.05);
    }

    .latest-card-body {
        padding: 1.25rem;
        display: flex;
        flex-direction: column;
        flex-grow: 1;
    }

    .latest-category {
        color: #6061B6;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.7px;
    }

    .latest-title {
        font-size: 1.15rem;
        font-weight: 700;
        font-family: "Playfair Display SC", serif;
        color: #00105B;
        line-height: 1.4;
        margin: 0.6rem 0;
    }

    .latest-description {
        color: #6c757d;
        font-size: 0.9rem;
        line-height: 1.6;

        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .latest-read-more {
        color: #6061B6;
        font-weight: 600;
        font-size: 0.9rem;
        text-decoration: none;
        margin-top: auto;
        padding-top: 0.75rem;
    }

    .latest-read-more:hover {
        color: #00105B;
        text-decoration: underline;
    }

    /* Responsive */

    @media (max-width: 991.98px) {
        .latest-image {
            height: 200px;
        }
    }

    @media (max-width: 575.98px) {
        .latest-section {
            padding-top: 2.5rem;
            padding-bottom: 3rem;
        }

        .latest-image {
            height: 220px;
        }

        .latest-card-body {
            padding: 1rem;
        }

        .latest-title {
            font-size: 1.05rem;
        }
    }
</style>

<section class="container latest-section" id="latest-articles">
    <div class="row g-4">
        <div class="col-lg-8">
            {{-- Section Header --}}
            <div class="chapter-head">
                <span class="chapter-index" aria-hidden="true">02</span>
                <div>
                    <span class="chapter-kicker">Latest Dispatches</span>
                    <h2 class="chapter-title">Latest Articles</h2>
                </div>
                <span class="chapter-meta">Recently published</span>
            </div>

            <div class="row g-4">
                @forelse ($body_articles as $article)
                    <div class="col-12 col-sm-6">
                        <article class="latest-card d-flex flex-column">
                            {{-- Article Image --}}
                            <div class="latest-image-wrapper">
                                <img src="{{ asset($article['image']) }}" alt="{{ $article['title'] }}"
                                    class="latest-image" loading="lazy">
                            </div>
                            <div class="latest-card-body">
                                <span class="latest-category">
                                    Latest Article
                                </span>
                                <h3 class="latest-title">
                                    {{ $article['title'] }}
                                </h3>
                                <p class="latest-description mb-0">
                                    {{ $article['excerpt'] }}
                                </p>
                                <a href="{{ route('web.article') }}" class="latest-read-more">
                                    Read Article →
                                </a>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <p class="text-muted mb-0">
                            No latest articles available.
                        </p>
                    </div>
                @endforelse
            </div>
        </div>

        <div class="col-lg-4">
            @include('web._components.sidebar-articles')
        </div>
    </div>
</section>
