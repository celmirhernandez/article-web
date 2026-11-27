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
    <section class="contact-masthead">
        <div class="container">
            <div class="masthead-meta">
                <span>{{ $website_name }}</span>
                <span class="masthead-meta-sep" aria-hidden="true"></span>
                <span>Contact &middot; Correspondence</span>
                <span class="masthead-meta-right">Reader letters</span>
            </div>
            <div class="row g-4 g-lg-5 align-items-center masthead-body">
                <div class="col-lg-7">
                    <span class="masthead-kicker">Reader Correspondence</span>
                    <h1 class="masthead-title">
                        Contact <em>Us</em>
                    </h1>
                    <p class="masthead-deck">
                        Have questions, suggestions, or something you'd like to share?
                        We'd love to hear from you &mdash; a thoughtful note always finds
                        its way to the right desk.
                    </p>
                    <div class="masthead-actions">
                        <a href="#contact-form" class="masthead-cta">
                            Write your message
                            <span class="masthead-cta-arrow" aria-hidden="true">&darr;</span>
                        </a>
                        <span class="masthead-note">
                            Or email <a href="mailto:info@example.com">info@example.com</a>
                        </span>
                    </div>
                </div>
                <div class="col-lg-5">
                    <aside class="masthead-postcard" aria-label="Correspondence note">
                        <div class="masthead-postcard-frame">
                            <div class="masthead-postcard-head">
                                <span>{{ $website_name }}</span>
                                <span>Open Letter</span>
                            </div>
                            <div class="masthead-postcard-body">
                                <p class="masthead-postcard-title">
                                    Say <em>hello</em>.
                                </p>
                                <p class="masthead-postcard-text">
                                    Questions, story tips, and kind corrections &mdash;
                                    all of it lands on this desk.
                                </p>
                            </div>
                            <div class="masthead-postcard-foot">
                                <div>
                                    <span class="masthead-postcard-label">Write to</span>
                                    <a href="mailto:info@example.com" class="masthead-postcard-link">
                                        info@example.com
                                    </a>
                                </div>
                                <span class="masthead-postcard-seal" aria-hidden="true">
                                    <i class="bi bi-envelope"></i>
                                </span>
                            </div>
                        </div>
                    </aside>
                </div>
            </div>
        </div>
    </section>

    <section class="contact-body" id="contact-form">
        <div class="container">
            <div class="chapter-head">
                <span class="chapter-index" aria-hidden="true">01</span>
                <div>
                    <span class="chapter-kicker">Correspondence</span>
                    <h2 class="chapter-title">The Correspondence Desk</h2>
                </div>
                <span class="chapter-meta d-none d-sm-inline">Email &middot; Phone &middot; Visit</span>
            </div>
            <div class="row g-4 g-lg-5">
                {{-- Contact Details --}}
                <div class="col-lg-5">
                    <div class="contact-panel">
                        <span class="contact-panel-kicker">The Details</span>
                        <h2 class="contact-panel-title">Get in Touch</h2>
                        <p class="contact-panel-text">
                            Whether you have a question about our articles,
                            want to collaborate, or simply want to say hello,
                            feel free to reach out.
                        </p>
                        <ul class="contact-list">
                            {{-- Email --}}
                            <li class="contact-item">
                                <span class="contact-icon" aria-hidden="true">
                                    <i class="bi bi-envelope"></i>
                                </span>
                                <span class="contact-item-label">Email Address</span>
                                <span class="contact-item-value">
                                    <a href="mailto:info@example.com">info@example.com</a>
                                </span>
                            </li>
                            {{-- Phone --}}
                            <li class="contact-item">
                                <span class="contact-icon" aria-hidden="true">
                                    <i class="bi bi-telephone"></i>
                                </span>
                                <span class="contact-item-label">Phone Number</span>
                                <span class="contact-item-value">
                                    <a href="tel:+630000000000">+63 000 000 0000</a>
                                </span>
                            </li>
                            {{-- Location --}}
                            <li class="contact-item">
                                <span class="contact-icon" aria-hidden="true">
                                    <i class="bi bi-geo-alt"></i>
                                </span>
                                <span class="contact-item-label">Our Location</span>
                                <span class="contact-item-value">Your City, Philippines</span>
                            </li>
                            {{-- Business Hours --}}
                            <li class="contact-item">
                                <span class="contact-icon" aria-hidden="true">
                                    <i class="bi bi-clock"></i>
                                </span>
                                <span class="contact-item-label">Operating Hours</span>
                                <span class="contact-item-value">
                                    Monday &ndash; Friday<br>
                                    8:00 AM &ndash; 5:00 PM
                                </span>
                            </li>
                        </ul>
                        <p class="contact-panel-note">
                            We appreciate your interest and look forward
                            to connecting with you.
                        </p>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="contact-form-card">
                        <span class="contact-form-kicker">Enquiry Form</span>
                        <h2 class="contact-form-title">Send Us a Message</h2>
                        <p class="contact-form-deck">
                            Fill out the form below and tell us how we can help.
                        </p>
                        <form action="#" method="POST">
                            <div class="row g-3 g-md-4">
                                {{-- Name --}}
                                <div class="col-12 col-md-6">
                                    <label for="first_name" class="form-label">First Name</label>
                                    <input type="text" class="form-control @error('first_name') is-invalid @enderror"
                                        id="first_name" name="first_name" placeholder="Enter your first name" required>
                                    @error('first_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-12 col-md-6">
                                    <label for="last_name" class="form-label">Last Name</label>
                                    <input type="text" class="form-control @error('last_name') is-invalid @enderror"
                                        id="last_name" name="last_name" placeholder="Enter your last name" required>
                                    @error('last_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                {{-- Email --}}
                                <div class="col-12">
                                    <label for="email" class="form-label">Email Address</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                                        id="email" name="email" placeholder="example@email.com" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                {{-- Subject --}}
                                <div class="col-12">
                                    <label for="subject" class="form-label">Subject</label>
                                    <input type="text" class="form-control @error('subject') is-invalid @enderror"
                                        id="subject" name="subject" placeholder="What is your message about?" required>
                                    @error('subject')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                {{-- Message --}}
                                <div class="col-12">
                                    <label for="message" class="form-label">Message</label>
                                    <textarea class="form-control @error('message') is-invalid @enderror" id="message" name="message"
                                        rows="6" placeholder="Write your message here..." required></textarea>
                                    @error('message')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                {{-- Submit --}}
                                <div class="col-12">
                                    <div class="contact-form-actions">
                                        <p class="contact-form-hint">All fields are required</p>
                                        <button type="submit" class="contact-submit">
                                            Send Message
                                            <i class="bi bi-arrow-right" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="contact-note">
        <div class="container">
            <div class="contact-note-inner">
                <span class="contact-note-label">From the editors</span>
                <p class="contact-note-text">
                    A thoughtful note deserves a thoughtful reply.
                </p>
            </div>
        </div>
    </section>
    @endif
@endsection

@section('page-style')
    <style>
        .contact-masthead {
            padding-bottom: 4.5rem;
            background-color: #FCF9EC;
        }

        .masthead-meta {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.65rem 1rem;
            padding: 0.9rem 0;
            border-top: 2px solid #00105B;
            border-bottom: 1px solid rgba(0, 16, 91, 0.22);
            color: #6061B6;
            font-size: 0.68rem;
            font-weight: 600;
            letter-spacing: 0.14em;
            text-transform: uppercase;
        }

        .masthead-meta-sep {
            width: 26px;
            height: 1px;
            background-color: #C9B5E0;
        }

        .masthead-meta-right {
            margin-left: auto;
            color: #6c757d;
        }

        .masthead-body {
            padding-top: clamp(2.5rem, 6vw, 4.5rem);
        }

        .masthead-kicker {
            display: inline-flex;
            align-items: center;
            gap: 0.65rem;
            margin-bottom: 1.1rem;
            color: #6061B6;
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.18em;
            text-transform: uppercase;
        }

        .masthead-kicker::before {
            content: "";
            width: 34px;
            height: 1px;
            background-color: #6061B6;
        }

        .masthead-title {
            margin: 0 0 1.5rem;
            color: #00105B;
            font-family: "Playfair Display SC", serif;
            font-size: clamp(2.6rem, 6vw, 4.8rem);
            font-weight: 700;
            line-height: 1.02;
            letter-spacing: -0.015em;
        }

        .masthead-title em {
            color: #6061B6;
            font-style: italic;
        }

        .masthead-deck {
            max-width: 520px;
            margin: 0 0 2rem;
            color: #4b5563;
            font-size: clamp(1rem, 1.4vw, 1.1rem);
            line-height: 1.75;
        }

        .masthead-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem 1.5rem;
        }

        .masthead-cta {
            display: inline-flex;
            align-items: center;
            gap: 0.7rem;
            padding-bottom: 0.35rem;
            border-bottom: 1px solid #00105B;
            color: #00105B;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-decoration: none;
            text-transform: uppercase;
            transition: color 0.2s ease, border-color 0.2s ease;
        }

        .masthead-cta-arrow {
            transition: transform 0.2s ease;
        }

        .masthead-cta:hover {
            border-color: #6061B6;
            color: #6061B6;
        }

        .masthead-cta:hover .masthead-cta-arrow {
            transform: translateY(3px);
        }

        .masthead-note {
            color: #6c757d;
            font-size: 0.78rem;
            letter-spacing: 0.03em;
        }

        .masthead-note a {
            color: #00105B;
            text-decoration: none;
            border-bottom: 1px solid #C9B5E0;
            transition: color 0.2s ease, border-color 0.2s ease;
        }

        .masthead-note a:hover {
            color: #6061B6;
            border-color: #6061B6;
        }

        /* Postcard panel (stands in for the cover image) */

        .masthead-postcard {
            position: relative;
            max-width: 440px;
            margin: 0 0 0 auto;
            padding: 0 14px 14px 0;
        }

        .masthead-postcard::before {
            content: "";
            position: absolute;
            inset: 14px 0 0 14px;
            border: 1px solid #C9B5E0;
            z-index: 0;
        }

        .masthead-postcard-frame {
            position: relative;
            z-index: 1;
            display: flex;
            flex-direction: column;
            height: 100%;
            padding: clamp(1.6rem, 3.5vw, 2.4rem);
            background-color: #00105B;
            color: #FCF9EC;
        }

        .masthead-postcard-head {
            display: flex;
            justify-content: space-between;
            gap: 1rem;
            padding-bottom: 0.9rem;
            border-bottom: 1px solid rgba(201, 181, 224, 0.4);
            color: #C9B5E0;
            font-size: 0.62rem;
            font-weight: 600;
            letter-spacing: 0.16em;
            text-transform: uppercase;
        }

        .masthead-postcard-body {
            padding: 2rem 0;
        }

        .masthead-postcard-title {
            margin: 0 0 0.85rem;
            font-family: "Playfair Display SC", serif;
            font-size: clamp(1.6rem, 2.6vw, 2.1rem);
            font-weight: 700;
            line-height: 1.15;
        }

        .masthead-postcard-title em {
            color: #C9B5E0;
            font-style: italic;
        }

        .masthead-postcard-text {
            margin: 0;
            max-width: 30ch;
            color: rgba(252, 249, 236, 0.78);
            font-size: 0.92rem;
            line-height: 1.65;
        }

        .masthead-postcard-foot {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 1rem;
            margin-top: auto;
            padding-top: 1rem;
            border-top: 1px solid rgba(201, 181, 224, 0.4);
        }

        .masthead-postcard-label {
            display: block;
            margin-bottom: 0.3rem;
            color: #C9B5E0;
            font-size: 0.6rem;
            font-weight: 600;
            letter-spacing: 0.16em;
            text-transform: uppercase;
        }

        .masthead-postcard-link {
            color: #FCF9EC;
            font-size: 0.9rem;
            text-decoration: none;
            border-bottom: 1px solid rgba(201, 181, 224, 0.5);
            overflow-wrap: anywhere;
            transition: color 0.2s ease, border-color 0.2s ease;
        }

        .masthead-postcard-link:hover {
            color: #C9B5E0;
            border-color: #C9B5E0;
        }

        .masthead-postcard-seal {
            display: grid;
            place-items: center;
            width: 54px;
            height: 54px;
            flex: 0 0 54px;
            border: 1px solid rgba(201, 181, 224, 0.55);
            color: #C9B5E0;
            font-size: 1.35rem;
            transform: rotate(-2deg);
        }

        .chapter-head {
            display: flex;
            align-items: flex-end;
            gap: 1.25rem;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #00105B;
        }

        .chapter-index {
            color: #C9B5E0;
            font-family: "Playfair Display SC", serif;
            font-size: clamp(2rem, 3.5vw, 2.8rem);
            font-weight: 700;
            line-height: 0.9;
        }

        .chapter-kicker {
            display: block;
            margin-bottom: 0.25rem;
            color: #6061B6;
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.18em;
            text-transform: uppercase;
        }

        .chapter-title {
            margin: 0;
            color: #00105B;
            font-family: "Playfair Display SC", serif;
            font-size: clamp(1.4rem, 2.4vw, 2rem);
            font-weight: 700;
            line-height: 1.1;
        }

        .chapter-meta {
            margin-left: auto;
            padding-bottom: 0.25rem;
            color: #6c757d;
            font-size: 0.72rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        /* =====================================
                                                                                   CONTACT BODY
                                                                                ===================================== */

        .contact-body {
            padding: 3.5rem 0;
            scroll-margin-top: 6rem;
        }

        /* Details panel */

        .contact-panel {
            display: flex;
            flex-direction: column;
            height: 100%;
            padding: clamp(1.6rem, 3.5vw, 2.4rem);
            background-color: #00105B;
            color: #FCF9EC;
        }

        .contact-panel-kicker {
            display: block;
            margin-bottom: 0.7rem;
            color: #C9B5E0;
            font-size: 0.66rem;
            font-weight: 700;
            letter-spacing: 0.18em;
            text-transform: uppercase;
        }

        .contact-panel-title {
            margin: 0 0 0.9rem;
            color: #FCF9EC;
            font-family: "Playfair Display SC", serif;
            font-size: clamp(1.5rem, 2.6vw, 2rem);
            font-weight: 700;
            line-height: 1.15;
        }

        .contact-panel-text {
            margin: 0;
            color: rgba(252, 249, 236, 0.75);
            font-size: 0.95rem;
            line-height: 1.7;
        }

        .contact-list {
            margin: 2rem 0 0;
            padding: 0;
            list-style: none;
        }

        .contact-item {
            display: grid;
            grid-template-columns: 42px minmax(0, 1fr);
            align-items: start;
            gap: 0.2rem 1rem;
            padding: 1.15rem 0;
            border-top: 1px solid rgba(201, 181, 224, 0.28);
        }

        .contact-item:last-child {
            border-bottom: 1px solid rgba(201, 181, 224, 0.28);
        }

        .contact-icon {
            grid-row: span 2;
            display: grid;
            place-items: center;
            width: 42px;
            height: 42px;
            border: 1px solid rgba(201, 181, 224, 0.45);
            color: #C9B5E0;
            font-size: 1rem;
        }

        .contact-item-label {
            color: #C9B5E0;
            font-size: 0.62rem;
            font-weight: 700;
            letter-spacing: 0.16em;
            text-transform: uppercase;
        }

        .contact-item-value {
            color: #FCF9EC;
            font-size: 0.98rem;
            line-height: 1.55;
            overflow-wrap: anywhere;
        }

        .contact-item-value a {
            color: #FCF9EC;
            text-decoration: none;
            border-bottom: 1px solid rgba(201, 181, 224, 0.5);
            transition: color 0.2s ease, border-color 0.2s ease;
        }

        .contact-item-value a:hover {
            color: #C9B5E0;
            border-color: #C9B5E0;
        }

        .contact-panel-note {
            margin: 1.5rem 0 0;
            padding-top: 1.25rem;
            border-top: 1px solid rgba(201, 181, 224, 0.28);
            color: rgba(252, 249, 236, 0.65);
            font-size: 0.82rem;
            line-height: 1.6;
        }

        /* Form card */

        .contact-form-card {
            height: 100%;
            padding: clamp(1.6rem, 3.5vw, 2.6rem);
            background-color: #fff;
            border: 1px solid #e5e1d4;
            border-radius: 2px;
        }

        .contact-form-kicker {
            display: block;
            margin-bottom: 0.6rem;
            color: #6061B6;
            font-size: 0.66rem;
            font-weight: 700;
            letter-spacing: 0.18em;
            text-transform: uppercase;
        }

        .contact-form-title {
            margin: 0 0 0.7rem;
            color: #00105B;
            font-family: "Playfair Display SC", serif;
            font-size: clamp(1.5rem, 2.6vw, 2rem);
            font-weight: 700;
            line-height: 1.15;
        }

        .contact-form-deck {
            margin: 0 0 2rem;
            color: #4b5563;
            font-size: 0.94rem;
            line-height: 1.65;
        }

        .contact-form-card .form-label {
            margin-bottom: 0.45rem;
            color: #00105B;
            font-size: 0.64rem;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
        }

        .contact-form-card .form-control {
            padding: 0.75rem 0.9rem;
            border: 1px solid #ded9c9;
            border-radius: 2px;
            background-color: #fff;
            color: #1f2937;
            font-size: 0.95rem;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .contact-form-card .form-control::placeholder {
            color: #9a9585;
            opacity: 1;
        }

        .contact-form-card .form-control:hover {
            border-color: #C9B5E0;
        }

        .contact-form-card .form-control:focus {
            border-color: #6061B6;
            box-shadow: 0 0 0 3px rgba(96, 97, 182, 0.15);
            outline: none;
        }

        .contact-form-card textarea.form-control {
            min-height: 150px;
            resize: vertical;
        }

        .contact-form-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1rem;
            margin-top: 1.75rem;
            padding-top: 1.5rem;
            border-top: 1px solid #e5e1d4;
        }

        .contact-form-hint {
            margin: 0;
            color: #6c757d;
            font-size: 0.7rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .contact-submit {
            display: inline-flex;
            align-items: center;
            gap: 0.65rem;
            padding: 0.95rem 1.6rem;
            border: 1px solid #00105B;
            border-radius: 2px;
            background-color: #00105B;
            color: #fff;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            transition: background-color 0.2s ease, border-color 0.2s ease;
        }

        .contact-submit i {
            font-size: 0.9rem;
            transition: transform 0.2s ease;
        }

        .contact-submit:hover {
            border-color: #6061B6;
            background-color: #6061B6;
            color: #fff;
        }

        .contact-submit:hover i {
            transform: translateX(4px);
        }

        .contact-submit:active {
            transform: translateY(1px);
        }

        /* Editorial note strip */

        .contact-note {
            padding-bottom: 3.5rem;
        }

        .contact-note-inner {
            display: flex;
            align-items: baseline;
            justify-content: center;
            gap: 1.5rem;
            padding: 2rem 1rem;
            border-top: 1px solid #e5e1d4;
            border-bottom: 1px solid #e5e1d4;
            text-align: center;
        }

        .contact-note-label {
            color: #6061B6;
            font-size: 0.66rem;
            font-weight: 700;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .contact-note-text {
            margin: 0;
            color: #00105B;
            font-family: "Playfair Display SC", serif;
            font-size: clamp(1.1rem, 2vw, 1.45rem);
            line-height: 1.4;
        }

        .masthead-cta:focus-visible,
        .masthead-note a:focus-visible {
            outline: 2px solid #6061B6;
            outline-offset: 3px;
        }

        .masthead-postcard-link:focus-visible,
        .contact-item-value a:focus-visible {
            outline: 2px solid #C9B5E0;
            outline-offset: 3px;
        }

        .contact-submit:focus-visible {
            outline: 2px solid #6061B6;
            outline-offset: 3px;
        }

        @media (max-width: 991.98px) {
            .masthead-postcard {
                max-width: 100%;
                margin: 2.5rem auto 0;
            }

            .contact-body {
                padding: 2.75rem 0;
            }
        }

        @media (max-width: 767.98px) {
            .chapter-head {
                align-items: flex-start;
                flex-wrap: wrap;
                gap: 0.75rem 1rem;
            }

            .chapter-index {
                font-size: 1.9rem;
            }

            .chapter-meta {
                width: 100%;
                margin-left: 0;
                padding-bottom: 0;
            }

            .masthead-meta-right {
                width: 100%;
                margin-left: 0;
            }

            .contact-note-inner {
                flex-direction: column;
                gap: 0.65rem;
            }
        }

        @media (max-width: 575.98px) {
            .contact-masthead {
                padding-bottom: 3rem;
            }

            .masthead-meta {
                gap: 0.4rem 0.75rem;
                font-size: 0.62rem;
            }

            .masthead-meta-sep {
                display: none;
            }

            .masthead-title {
                font-size: clamp(2.35rem, 12vw, 3.2rem);
            }

            .masthead-postcard {
                margin-top: 2rem;
                padding: 0 10px 10px 0;
            }

            .masthead-postcard::before {
                inset: 10px 0 0 10px;
            }

            .contact-panel,
            .contact-form-card {
                padding: 1.4rem;
            }

            .contact-form-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .contact-submit {
                justify-content: center;
                width: 100%;
            }

            .contact-note {
                padding-bottom: 2.5rem;
            }
        }
    </style>
@endsection
