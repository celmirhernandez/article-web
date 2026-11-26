@extends('backoffice._layouts.main')

@section('admin-content')
    <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4">
        <div>
            <p class="bo-eyebrow mb-1">Administration</p>
            <h2 class="h4 font-header fw-semibold mb-1">{{ $show_deleted ? 'Deleted administrators' : 'Administrators' }}</h2>
            <p class="text-muted small mb-0">
                {{ $show_deleted ? 'Restore administrator accounts that were removed.' : 'Manage the accounts that can access the backoffice.' }}
            </p>
        </div>
        <div class="btn-group btn-group-sm" role="group" aria-label="Administrator account filter">
            <a href="{{ route('backoffice.admins.index') }}"
                class="btn {{ $show_deleted ? 'btn-outline-secondary' : 'btn-secondary' }}">Active</a>
            <a href="{{ route('backoffice.admins.index', ['trashed' => 1]) }}"
                class="btn {{ $show_deleted ? 'btn-secondary' : 'btn-outline-secondary' }}">Deleted</a>
        </div>
    </div>

    @php
        $currentAdminId = auth('admin')->id();
        $admins = $records->getCollection()->reject(fn($record) => (int) $record->id === (int) $currentAdminId);
    @endphp

    <div class="card border shadow-sm overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col" class="text-uppercase small text-muted fw-semibold">Name</th>
                        <th scope="col" class="text-uppercase small text-muted fw-semibold">Username</th>
                        <th scope="col" class="text-uppercase small text-muted fw-semibold">Email</th>
                        <th scope="col" class="text-uppercase small text-muted fw-semibold">{{ $show_deleted ? 'Deleted' : 'Created' }}</th>
                        <th scope="col" class="text-uppercase small text-muted fw-semibold text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($admins as $record)
                        @php
                            $date = $show_deleted ? $record->deleted_at : $record->created_at;
                        @endphp
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="bo-avatar" aria-hidden="true">
                                        {{ mb_strtoupper(mb_substr($record->name ?: $record->username, 0, 1)) }}
                                    </span>
                                    <span class="fw-semibold">{{ $record->name ?: '—' }}</span>
                                </div>
                            </td>
                            <td class="text-muted">{{ $record->username }}</td>
                            <td class="text-muted">{{ $record->email }}</td>
                            <td>
                                @if ($date)
                                    <span class="d-block">{{ $date->format('M j, Y') }}</span>
                                    <span class="d-block small text-muted">{{ $date->format('g:i A') }}</span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td class="text-end text-nowrap">
                                <div class="d-inline-flex align-items-center gap-1">
                                    @if ($show_deleted)
                                        <form method="POST" action="{{ route('backoffice.admins.restore', $record->id) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                class="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-2">
                                                <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>
                                                <span>Restore</span>
                                            </button>
                                        </form>
                                    @else
                                        <a href="{{ route('backoffice.admins.show', $record->id) }}"
                                            class="btn btn-sm btn-outline-secondary"
                                            aria-label="View {{ $record->name ?: $record->username }}">
                                            <i class="bi bi-eye" aria-hidden="true"></i>
                                        </a>
                                        <a href="{{ route('backoffice.admins.edit', $record->id) }}"
                                            class="btn btn-sm btn-outline-primary"
                                            aria-label="Edit {{ $record->name ?: $record->username }}">
                                            <i class="bi bi-pencil" aria-hidden="true"></i>
                                        </a>
                                        <form method="POST" action="{{ route('backoffice.admins.delete', $record->id) }}"
                                            onsubmit="return confirm('Delete this administrator? They will no longer be able to access the backoffice.');">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-danger"
                                                aria-label="Delete {{ $record->name ?: $record->username }}">
                                                <i class="bi bi-trash" aria-hidden="true"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-5 text-center">
                                @if ($show_deleted)
                                    <i class="bi bi-archive fs-2 text-secondary d-block mb-2" aria-hidden="true"></i>
                                    <p class="fw-semibold mb-1">No deleted administrators.</p>
                                    <p class="small text-muted mb-0">Deleted administrator accounts will appear here.</p>
                                @else
                                    <i class="bi bi-person-lock fs-2 text-secondary d-block mb-2" aria-hidden="true"></i>
                                    <p class="fw-semibold mb-1">No other administrators yet.</p>
                                    <p class="small text-muted mb-0">New accounts will appear here once they are created.</p>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white d-flex flex-wrap align-items-center justify-content-between gap-2 px-3 py-3">
            <p class="small text-muted mb-0">
                Showing {{ $records->firstItem() ?? 0 }}–{{ $records->lastItem() ?? 0 }} of {{ $records->total() }}
            </p>
            {{ $records->links('backoffice._components.pagination') }}
        </div>
    </div>
@endsection
