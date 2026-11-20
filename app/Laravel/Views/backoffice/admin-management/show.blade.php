@extends('backoffice._layouts.main')

@section('admin-content')
    <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4">
        <div>
            <p class="bo-eyebrow mb-1">Administration</p>
            <h2 class="h4 font-header fw-semibold mb-1">Administrator details</h2>
            <p class="text-muted small mb-0">Account information for {{ $record->name ?: $record->username }}.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('backoffice.admins.edit', $record->id) }}" class="btn btn-primary btn-sm">Edit administrator</a>
            <a href="{{ route('backoffice.admins.index') }}" class="btn btn-outline-secondary btn-sm">Back to list</a>
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-xl-8">
            <div class="card border shadow-sm">
                <dl class="mb-0">
                    <div class="d-flex flex-wrap align-items-start justify-content-between gap-2 px-4 py-3 border-bottom">
                        <dt class="small text-muted fw-normal mb-0">Name</dt>
                        <dd class="mb-0 fw-semibold text-end text-break">{{ $record->name ?: '—' }}</dd>
                    </div>
                    <div class="d-flex flex-wrap align-items-start justify-content-between gap-2 px-4 py-3 border-bottom">
                        <dt class="small text-muted fw-normal mb-0">Username</dt>
                        <dd class="mb-0 fw-semibold text-end text-break">{{ $record->username }}</dd>
                    </div>
                    <div class="d-flex flex-wrap align-items-start justify-content-between gap-2 px-4 py-3 border-bottom">
                        <dt class="small text-muted fw-normal mb-0">Email</dt>
                        <dd class="mb-0 fw-semibold text-end text-break">{{ $record->email }}</dd>
                    </div>
                    <div class="d-flex flex-wrap align-items-start justify-content-between gap-2 px-4 py-3 border-bottom">
                        <dt class="small text-muted fw-normal mb-0">Created</dt>
                        <dd class="mb-0 text-end">
                            {{ $record->created_at?->format('F j, Y \a\t g:i A') ?? '—' }}
                        </dd>
                    </div>
                    <div class="d-flex flex-wrap align-items-start justify-content-between gap-2 px-4 py-3">
                        <dt class="small text-muted fw-normal mb-0">Last updated</dt>
                        <dd class="mb-0 text-end">
                            {{ $record->updated_at?->format('F j, Y \a\t g:i A') ?? '—' }}
                        </dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
@endsection
