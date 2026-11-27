@extends('web._layouts.main')



@section('content')
    @if ($site_username)
        @if ($sections->isNotEmpty())
            <div class="home-page">
                @foreach ($sections as $section)
                    @include(\App\Laravel\Models\PageSection::publicView($section->type), [
                        'section' => $section,
                        'article' => $section_articles[$section->content['article_id'] ?? null] ?? null,
                        'site_username' => $site_username,
                        'site_user_id' => $site_user_id,
                    ])
                @endforeach
            </div>
        @endif
    @else
    {{-- HERO --}}
    <section class="about-hero position-relative overflow-hidden">
        <img src="{{ asset('assets/images/about-us-image-1.jpg') }}" alt="About us" class="about-hero-image">
        <div class="about-hero-overlay d-flex flex-column align-items-center justify-content-center text-center text-white">
            <span class="about-hero-eyebrow heading-regular-italic d-inline-block mb-2">About Us</span>
            <h1 class="about-hero-title heading-bold">Who We Are</h1>
            <p class="about-hero-text font-body">
                Lorem ipsum dolor sit amet consectetur adipiscing elit. Quisque faucibus ex
                sapien vitae pellentesque sem placerat. In id cursus mi pretium tellus duis convallis.
                Tempus leo eu aenean sed diam urna tempor.
            </p>
        </div>
    </section>

    {{-- MISSION & VISION --}}
    <section class="py-5">
        <div class="container">
            <div class="row g-4 justify-content-center">
                <div class="col-12 col-md-6 col-lg-5">
                    <div class="card about-card border-0 shadow-sm hover-lift h-100">
                        <div class="card-body d-flex flex-column">
                            <h2 class="about-section-title heading-regular-italic mb-3 text-center">Mission</h2>
                            <div class="about-divider mb-3"></div>
                            <p class="about-body-text font-body text-center">
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut
                                labore et
                                dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi
                                ut aliquip
                                ex ea commodo consequat.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-5">
                    <div class="card about-card border-0 shadow-sm hover-lift h-100">
                        <div class="card-body d-flex flex-column">
                            <h2 class="about-section-title heading-regular-italic mb-3 text-center">Vision</h2>
                            <div class="about-divider mb-3"></div>
                            <p class="about-body-text font-body text-center">
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut
                                labore et
                                dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi
                                ut aliquip
                                ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse
                                cillum dolore eu
                                fugiat nulla pariatur.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- OUR TEAM --}}
    <section class="py-4">
        <div class="container">
            <div class="text-center mb-4">
                <h2 class="about-section-title heading-regular-italic mb-2">Our Team</h2>
                <div class="about-divider about-divider--center mb-0"></div>
            </div>
            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
                @foreach ($employees as $emp)
                    @php
                        $nameParts = explode(' ', $emp['name']);
                        $initials = strtoupper(
                            substr($nameParts[0], 0, 1) . (isset($nameParts[1]) ? substr($nameParts[1], 0, 1) : ''),
                        );
                    @endphp
                    <div class="col d-flex flex-column align-items-center text-center about-team-member">
                        <div class="about-team-avatar mb-2">{{ $initials }}</div>
                        <div class="about-team-name">{{ $emp['name'] }}</div>
                        <div class="about-team-title">{{ $emp['job_title'] }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif
@endsection

@section('page-style')
    <style>
        .about-hero-image {
            width: 100%;
            height: 75vh;
            object-fit: cover;
            object-position: center;
            display: block;
        }

        .about-hero-overlay {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            background: linear-gradient(180deg, rgba(0, 16, 91, 0.7) 0%, rgba(0, 16, 91, 0.85) 100%);
            color: #fff;
            padding: 0 1.5rem;
        }

        .about-hero-eyebrow {
            font-size: 0.95rem;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: #C9B5E0;
        }

        .about-hero-title {
            font-size: clamp(2rem, 7vw, 3rem);
            line-height: 1.2;
            margin-bottom: 1rem;
        }

        .about-hero-text {
            font-size: clamp(1rem, 2vw, 1.15rem);
            line-height: 1.7;
            max-width: 640px;
            margin: 0 auto;
            opacity: 0.95;
        }

        .about-card {
            background: #fff;
        }

        .about-divider {
            width: 48px;
            height: 4px;
            background-color: #6061B6;
            border-radius: 2px;
            margin: 0 auto;
        }

        .about-divider--center {
            margin-left: auto;
            margin-right: auto;
        }

        .about-section-title {
            font-size: clamp(1.5rem, 4vw, 2rem);
            color: #00105B;
        }

        .about-body-text {
            color: #374151;
            line-height: 1.75;
        }

        .about-team-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #6061B6;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            font-weight: 700;
            line-height: 1;
        }

        .about-team-member {
            min-height: 120px;
        }

        .about-team-name {
            font-family: "Playfair Display SC", serif;
            font-weight: 600;
            font-size: 1rem;
            color: #00105B;
            line-height: 1.2;
        }

        .about-team-title {
            font-size: 0.85rem;
            color: #6b7280;
            line-height: 1.4;
        }

        @media (max-width: 768px) {
            .about-hero-image {
                height: 42vh;
            }

            .about-hero-title {
                font-size: clamp(1.75rem, 8vw, 2.5rem);
            }

            .about-hero-text {
                font-size: clamp(0.95rem, 4vw, 1rem);
            }
        }
    </style>
@endsection
