@php
    $contact = is_array($site['contact'] ?? null) ? $site['contact'] : [];
    $email = trim((string) ($contact['email'] ?? ''));
    $phone = trim((string) ($contact['phone'] ?? ''));
    $address = trim((string) ($contact['address'] ?? ''));
    $hours = trim((string) ($contact['hours'] ?? ''));
    $hasContact = $email !== '' || $phone !== '' || $address !== '' || $hours !== '';
    $phoneHref = preg_replace('/[^0-9+]/', '', $phone);
@endphp
@if ($hasContact)
    <section class="site-contact site-section">
        <div class="site-container">
            <dl class="site-contact__details">
                @if ($email !== '')
                    <div class="site-contact__item">
                        <dt>Email</dt>
                        <dd>
                            @if (filter_var($email, FILTER_VALIDATE_EMAIL))
                                <a href="mailto:{{ $email }}">{{ $email }}</a>
                            @else
                                {{ $email }}
                            @endif
                        </dd>
                    </div>
                @endif

                @if ($phone !== '')
                    <div class="site-contact__item">
                        <dt>Phone</dt>
                        <dd>
                            @if ($phoneHref !== '')
                                <a href="tel:{{ $phoneHref }}">{{ $phone }}</a>
                            @else
                                {{ $phone }}
                            @endif
                        </dd>
                    </div>
                @endif

                @if ($address !== '')
                    <div class="site-contact__item">
                        <dt>Address</dt>
                        <dd>{!! nl2br(e($address)) !!}</dd>
                    </div>
                @endif

                @if ($hours !== '')
                    <div class="site-contact__item">
                        <dt>Hours</dt>
                        <dd>{{ $hours }}</dd>
                    </div>
                @endif
            </dl>
        </div>
    </section>
@endif
