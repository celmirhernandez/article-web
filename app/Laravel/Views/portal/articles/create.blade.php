@extends('portal._layouts.main')

@section('portal-content')
    <div class="portal-articles">
        <header class="portal-articles__head">
            <div>
                <p class="portal-eyebrow">Member Portal</p>
                <h1 class="portal-articles__title">New Article</h1>
                <p class="portal-articles__lead">Share a new story with the journal.</p>
            </div>
        </header>

        <div class="portal-articles__panel">
            @include('portal.articles._form')
        </div>
    </div>
@endsection

@section('portal-styles')
    @include('portal.articles._styles')
@endsection
