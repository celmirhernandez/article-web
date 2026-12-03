@extends('backoffice._layouts.main')

@section('portal-content')
    @php
        $showingArchived = $show_deleted ?? false;
        $currentAdminId = auth('admin')->id();
    @endphp

    <div class="cms-page">
        <header class="cms-head">
            <div>
                <p class="portal-eyebrow">People</p>
                <h1 class="cms-title">Administrators</h1>
                <p class="cms-lead">Manage who can sign in to this admin portal. You cannot archive the account you
                    are signed in with.</p>
            </div>

            <div class="cms-actions">
                <a class="cms-btn cms-btn--primary" href="{{ route('backoffice.admins.create') }}">
                    <i class="bi bi-person-plus" aria-hidden="true"></i>
                    Create administrator
                </a>
            </div>
        </header>

        <nav class="cms-tabs" aria-label="Administrator filters">
            <a class="cms-tab {{ $showingArchived ? '' : 'is-active' }}"
                href="{{ route('backoffice.admins.index') }}"
                @if (! $showingArchived) aria-current="page" @endif>
                Active
            </a>
            <a class="cms-tab {{ $showingArchived ? 'is-active' : '' }}"
                href="{{ route('backoffice.admins.index', ['trashed' => 1]) }}"
                @if ($showingArchived) aria-current="page" @endif>
                Archived
            </a>
        </nav>

        <section class="cms-panel" aria-labelledby="administrators-title">
            <h2 class="cms-panel__title" id="administrators-title">
                {{ $showingArchived ? 'Archived administrators' : 'Active administrators' }}
            </h2>
            <p class="cms-panel__lead">
                {{ $showingArchived ? 'These accounts are archived and cannot sign in.' : 'Everyone who can manage this site.' }}
            </p>

            @if ($admins->isEmpty())
                <div class="cms-empty">
                    <p class="mb-0">{{ $showingArchived ? 'No archived administrators.' : 'No administrators yet.' }}</p>
                    @unless ($showingArchived)
                        <a class="cms-btn cms-btn--primary mt-3"
                            href="{{ route('backoffice.admins.create') }}">
                            <i class="bi bi-person-plus" aria-hidden="true"></i>
                            Create the first administrator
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
                                <th scope="col">Added</th>
                                <th scope="col">Status</th>
                                <th scope="col" class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($admins as $admin)
                                @php
                                    $isSelf = (int) $currentAdminId === (int) $admin->id;
                                @endphp
                                <tr>
                                    <td>
                                        <a class="cms-table__title"
                                            href="{{ route('backoffice.admins.show', $admin->id) }}">
                                            {{ $admin->name ?: 'Unnamed administrator' }}
                                        </a>
                                        @if ($isSelf)
                                            <span class="cms-table__slug ms-2">You</span>
                                        @endif
                                    </td>
                                    <td>{{ $admin->email }}</td>
                                    <td>{{ $admin->created_at?->format('M j, Y') ?? '—' }}</td>
                                    <td>
                                        <span
                                            class="cms-badge cms-badge--{{ $admin->trashed() ? 'draft' : 'published' }}">
                                            {{ $admin->trashed() ? 'Archived' : 'Active' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="cms-table__actions">
                                            <a class="cms-btn cms-btn--small"
                                                href="{{ route('backoffice.admins.show', $admin->id) }}">
                                                <i class="bi bi-pencil" aria-hidden="true"></i>
                                                {{ $admin->trashed() ? 'View' : 'Edit' }}
                                            </a>

                                            @if ($admin->trashed())
                                                <form method="POST"
                                                    action="{{ route('backoffice.admins.restore', $admin->id) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button class="cms-btn cms-btn--small" type="submit">
                                                        <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>
                                                        Restore
                                                    </button>
                                                </form>
                                            @elseif (! $isSelf)
                                                <form method="POST"
                                                    action="{{ route('backoffice.admins.destroy', $admin->id) }}"
                                                    onsubmit="return confirm('Archive this administrator? They will no longer be able to sign in.');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="cms-btn cms-btn--small cms-btn--danger"
                                                        type="submit">
                                                        <i class="bi bi-archive" aria-hidden="true"></i>
                                                        Archive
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
                    {{ $admins->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </section>
    </div>
@endsection

@section('portal-styles')
    @include('backoffice._components.cms-styles')
@endsection
