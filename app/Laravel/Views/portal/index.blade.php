@extends('portal._layouts.main')

@section('portal-content')
    @php
        $reader = auth('web')->user();
        $displayName = trim($reader->name ?? '') ?: 'Reader';
        $firstName = explode(' ', $displayName)[0];
    @endphp

    <div class="portal-dashboard">
        <header class="portal-dashboard__head">
            <p class="portal-eyebrow">Member Portal</p>
            <h1 class="portal-dashboard__title">Welcome back, {{ $firstName }}.</h1>
        </header>
    </div>
@endsection

@section('portal-styles')
    <style>
        .portal-dashboard {
            max-width: 72rem;
            margin: 0 auto;
        }

        .portal-dashboard__head {
            padding-bottom: clamp(1.5rem, 3vw, 2.25rem);
            margin-bottom: clamp(2rem, 4vw, 3rem);
            border-bottom: 1px solid var(--portal-line);
        }

        .portal-eyebrow {
            margin: 0 0 0.55rem;
            color: var(--portal-gold);
            font-size: 0.66rem;
            font-weight: 700;
            letter-spacing: 0.18em;
            text-transform: uppercase;
        }

        .portal-dashboard__title {
            margin: 0 0 0.7rem;
            color: var(--portal-ink);
            font-family: "Playfair Display SC", serif;
            font-size: clamp(1.9rem, 4vw, 3rem);
            font-optical-sizing: auto;
            font-weight: 700;
            line-height: 1.1;
            letter-spacing: -0.01em;
        }
    </style>
@endsection
