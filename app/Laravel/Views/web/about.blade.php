@extends('web._layouts.main')

@section('content')
    <div class="about-page">
        @foreach ($sections as $section)
            @include(\App\Laravel\Models\PageSection::public_view($section->type), ['section' => $section])
        @endforeach
    </div>
@endsection

@push('page-style')
    <style>
        @verbatim
        .about-page {
            background: var(--tb-paper);
        }
        @endverbatim
    </style>
@endpush
