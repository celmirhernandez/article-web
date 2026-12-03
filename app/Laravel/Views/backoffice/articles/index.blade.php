@extends('backoffice._layouts.main')

@section('portal-content')
    @php
        $showingArchived = $show_deleted ?? false;
    @endphp

    <div class="cms-page">
        <header class="cms-head">
            <div>
                <p class="portal-eyebrow">Portal</p>
                <h1 class="cms-title">Articles</h1>
                <p class="cms-lead">Every article on the site, including the author and whether it is live or
                    archived.</p>
            </div>

            <div class="cms-actions">
                <a class="cms-btn cms-btn--primary" href="{{ route('backoffice.articles.create') }}">
                    <i class="bi bi-journal-plus" aria-hidden="true"></i>
                    Create article
                </a>
            </div>
        </header>

        <nav class="cms-tabs" aria-label="Article filters">
            <a class="cms-tab {{ $showingArchived ? '' : 'is-active' }}"
                href="{{ route('backoffice.articles.index') }}"
                @if (! $showingArchived) aria-current="page" @endif>
                Active
            </a>
            <a class="cms-tab {{ $showingArchived ? 'is-active' : '' }}"
                href="{{ route('backoffice.articles.index', ['trashed' => 1]) }}"
                @if ($showingArchived) aria-current="page" @endif>
                Archived
            </a>
        </nav>

        <section class="cms-panel" aria-labelledby="articles-title">
            <h2 class="cms-panel__title" id="articles-title">
                {{ $showingArchived ? 'Archived articles' : 'All articles' }}
            </h2>
            <p class="cms-panel__lead">
                {{ $showingArchived ? 'Archived articles are hidden from the public site until they are restored.' : 'Articles written by every member of the site.' }}
            </p>

            @if ($articles->isEmpty())
                <div class="cms-empty">
                    <p class="mb-0">{{ $showingArchived ? 'No archived articles.' : 'No articles yet.' }}</p>
                    @unless ($showingArchived)
                        <a class="cms-btn cms-btn--primary mt-3" href="{{ route('backoffice.articles.create') }}">
                            <i class="bi bi-journal-plus" aria-hidden="true"></i>
                            Create the first article
                        </a>
                    @endunless
                </div>
            @else
                <div class="cms-table-wrap">
                    <table class="cms-table">
                        <thead>
                            <tr>
                                <th scope="col">Title</th>
                                <th scope="col">Author</th>
                                <th scope="col">Published</th>
                                <th scope="col">Status</th>
                                <th scope="col" class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($articles as $article)
                                <tr>
                                    <td>
                                        <a class="cms-table__title"
                                            href="{{ route('backoffice.articles.show', $article->id) }}">
                                            {{ $article->name ?: 'Untitled article' }}
                                        </a>
                                    </td>
                                    <td>{{ $article->user?->name ?: '—' }}</td>
                                    <td>{{ $article->created_at?->format('M j, Y') ?? '—' }}</td>
                                    <td>
                                        <span class="cms-badge cms-badge--{{ $article->trashed() ? 'draft' : 'published' }}">
                                            {{ $article->trashed() ? 'Archived' : 'Active' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="cms-table__actions">
                                            <a class="cms-btn cms-btn--small"
                                                href="{{ route('backoffice.articles.show', $article->id) }}">
                                                <i class="bi bi-pencil" aria-hidden="true"></i>
                                                {{ $article->trashed() ? 'View' : 'Edit' }}
                                            </a>

                                            @if ($article->trashed())
                                                <form method="POST"
                                                    action="{{ route('backoffice.articles.restore', $article->id) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button class="cms-btn cms-btn--small" type="submit">
                                                        <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>
                                                        Restore
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="cms-pagination">
                    {{ $articles->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </section>
    </div>
@endsection

@section('portal-styles')
    @include('backoffice._components.cms-styles')
@endsection
