@extends('backoffice._layouts.main')

@section('portal-content')
    @php
        $showingArchived = $show_deleted ?? false;
    @endphp

    <div class="cms-page">
        <header class="cms-head">
            <div>
                <p class="portal-eyebrow">People</p>
                <h1 class="cms-title">Users</h1>
                <p class="cms-lead">Manage the reader accounts that can sign in to the public site. Archived accounts
                    cannot sign in until they are restored.</p>
            </div>

            <div class="cms-actions">
                <a class="cms-btn cms-btn--primary" href="{{ route('backoffice.users.create') }}">
                    <i class="bi bi-person-plus" aria-hidden="true"></i>
                    Create user
                </a>
            </div>
        </header>

        <nav class="cms-tabs" aria-label="User filters">
            <a class="cms-tab {{ $showingArchived ? '' : 'is-active' }}"
                href="{{ route('backoffice.users.index') }}"
                @if (! $showingArchived) aria-current="page" @endif>
                Active
            </a>
            <a class="cms-tab {{ $showingArchived ? 'is-active' : '' }}"
                href="{{ route('backoffice.users.index', ['trashed' => 1]) }}"
                @if ($showingArchived) aria-current="page" @endif>
                Archived
            </a>
        </nav>

        <section class="cms-panel" aria-labelledby="users-title">
            <h2 class="cms-panel__title" id="users-title">{{ $showingArchived ? 'Archived users' : 'Active users' }}</h2>
            <p class="cms-panel__lead">
                {{ $showingArchived ? 'These accounts are archived and cannot sign in.' : 'Everyone with a reader account on this site.' }}
            </p>

            @if ($users->isEmpty())
                <div class="cms-empty">
                    <p class="mb-0">{{ $showingArchived ? 'No archived users.' : 'No users yet.' }}</p>
                    @unless ($showingArchived)
                        <a class="cms-btn cms-btn--primary mt-3" href="{{ route('backoffice.users.create') }}">
                            <i class="bi bi-person-plus" aria-hidden="true"></i>
                            Create the first user
                        </a>
                    @endunless
                </div>
            @else
                <div class="cms-table-wrap">
                    <table class="cms-table">
                        <thead>
                            <tr>
                                <th scope="col">Name</th>
                                <th scope="col">Email</th>
                                <th scope="col">Joined</th>
                                <th scope="col">Status</th>
                                <th scope="col" class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $user)
                                <tr>
                                    <td>
                                        <a class="cms-table__title"
                                            href="{{ route('backoffice.users.show', $user->id) }}">
                                            {{ $user->name ?: 'Unnamed user' }}
                                        </a>
                                    </td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->created_at?->format('M j, Y') ?? '—' }}</td>
                                    <td>
                                        <span class="cms-badge cms-badge--{{ $user->trashed() ? 'draft' : 'published' }}">
                                            {{ $user->trashed() ? 'Archived' : 'Active' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="cms-table__actions">
                                            <a class="cms-btn cms-btn--small"
                                                href="{{ route('backoffice.users.show', $user->id) }}">
                                                <i class="bi bi-pencil" aria-hidden="true"></i>
                                                {{ $user->trashed() ? 'View' : 'Edit' }}
                                            </a>

                                            @if ($user->trashed())
                                                <form method="POST"
                                                    action="{{ route('backoffice.users.restore', $user->id) }}">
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
                    {{ $users->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </section>
    </div>
@endsection

@section('portal-styles')
    @include('backoffice._components.cms-styles')
@endsection
