@extends('backoffice._layouts.main')

@section('portal-content')
    <div class="cms-page">
        <header class="cms-head">
            <div>
                <p class="portal-eyebrow">Inbox</p>
                <h1 class="cms-title">Contact messages</h1>
                <p class="cms-lead">Messages sent from the contact form on the public site. Open a message to read it
                    in full, then mark it as read.</p>
            </div>
        </header>

        <section class="cms-panel" aria-labelledby="messages-title">
            <h2 class="cms-panel__title" id="messages-title">All messages</h2>
            <p class="cms-panel__lead">Newest messages appear first.</p>

            @if ($messages->isEmpty())
                <div class="cms-empty">
                    <p class="mb-0">No messages yet.</p>
                </div>
            @else
                <div class="cms-table-wrap">
                    <table class="cms-table">
                        <thead>
                            <tr>
                                <th scope="col">From</th>
                                <th scope="col">Email</th>
                                <th scope="col">Phone</th>
                                <th scope="col">Received</th>
                                <th scope="col">Status</th>
                                <th scope="col" class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($messages as $message)
                                <tr>
                                    <td>{{ $message->name }}</td>
                                    <td>{{ $message->email }}</td>
                                    <td>{{ $message->phone ?: '—' }}</td>
                                    <td>{{ $message->created_at?->format('M j, Y g:i A') ?? '—' }}</td>
                                    <td>
                                        @if ($message->is_read)
                                            <span class="cms-badge">Read</span>
                                        @else
                                            <span class="cms-badge cms-badge--draft">New</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="cms-table__actions">
                                            <button class="cms-btn cms-btn--small" type="button" data-bs-toggle="modal"
                                                data-bs-target="#messageModal{{ $message->id }}">
                                                <i class="bi bi-envelope-open" aria-hidden="true"></i>
                                                View
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="cms-pagination">
                    {{ $messages->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </section>
    </div>

    @foreach ($messages as $message)
        <div class="modal fade contact-message-modal" id="messageModal{{ $message->id }}" tabindex="-1"
            aria-labelledby="messageModalTitle{{ $message->id }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2 class="modal-title fs-5" id="messageModalTitle{{ $message->id }}">
                            Message from {{ $message->name }}
                        </h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p class="mb-1">
                            <strong>Email:</strong>
                            <a href="mailto:{{ $message->email }}">{{ $message->email }}</a>
                        </p>
                        @if ($message->phone)
                            <p class="mb-1">
                                <strong>Phone:</strong>
                                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $message->phone) }}">{{ $message->phone }}</a>
                            </p>
                        @endif
                        <p class="mb-3">
                            <strong>Received:</strong>
                            {{ $message->created_at?->format('F j, Y g:i A') ?? '—' }}
                        </p>
                        <div class="contact-message__body">{{ $message->message }}</div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="cms-btn" data-bs-dismiss="modal">Close</button>
                        @unless ($message->is_read)
                            <form method="POST" action="{{ route('backoffice.contact-messages.read', $message->id) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="cms-btn cms-btn--primary">
                                    <i class="bi bi-check2" aria-hidden="true"></i>
                                    Mark as read
                                </button>
                            </form>
                        @endunless
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@endsection

@section('portal-styles')
    @include('backoffice._components.cms-styles')

    <style>
        .contact-message-modal .modal-content {
            border: 0;
            border-radius: 2px;
        }

        .contact-message-modal .modal-header,
        .contact-message-modal .modal-footer {
            border-color: var(--portal-line);
        }

        .contact-message-modal .modal-title {
            font-family: "Playfair Display", serif;
        }

        .contact-message__body {
            padding-top: 0.9rem;
            border-top: 1px solid var(--portal-line);
            overflow-wrap: anywhere;
            white-space: pre-line;
        }
    </style>
@endsection
