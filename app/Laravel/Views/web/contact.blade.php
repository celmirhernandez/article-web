@extends('web._layouts.main')

@section('content')
    <div class="contact-page">
        @foreach ($sections as $section)
            @include(\App\Laravel\Models\PageSection::public_view($section->type), ['section' => $section])
        @endforeach

        @include('web._components.contact-details')

        @include('web._components.contact-form')
    </div>
@endsection

@push('page-style')
    <style>
        @verbatim
        .contact-page {
            background: var(--tb-cream);
        }
        @endverbatim
    </style>
@endpush
