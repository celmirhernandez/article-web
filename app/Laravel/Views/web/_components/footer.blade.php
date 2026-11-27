@php
    $footer_links = [
        'home' => 'Home',
        'articles' => 'Articles',
        'about' => 'About Us',
        'contact' => 'Contact',
    ];

    $social_links = [
        'Instagram' => '#',
        'X' => '#',
        'LinkedIn' => '#',
    ];
@endphp

<style>
    .editorial-footer {
        background-color: #FFFFFF;
        border-top: 1px solid #EAEAEA;
        font-family: "Source Sans 3", sans-serif;
        color: #222222;
    }

    .editorial-footer__inner {
        padding: clamp(3rem, 6vw, 5rem) calc(var(--bs-gutter-x, 1.5rem) * 0.5) 1.75rem;
    }

    .editorial-footer__brand {
        display: inline-block;
        font-family: "Playfair Display", serif;
        font-size: 1.9rem;
        font-style: italic;
        font-weight: 600;
        line-height: 1;
        color: #222222;
        text-decoration: none;
        transition: color 0.2s ease;
    }

    .editorial-footer__brand:hover {
        color: #A68A64;
    }

    .editorial-footer__description {
        max-width: 36ch;
        margin: 1.1rem 0 0;
        color: #777777;
        font-size: 0.94rem;
        line-height: 1.7;
    }

    .editorial-footer__heading {
        margin: 0 0 1.1rem;
        font-family: "Source Sans 3", sans-serif;
        font-size: 0.68rem;
        font-weight: 700;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        color: #222222;
    }

    .editorial-footer__links {
        list-style: none;
        margin: 0;
        padding: 0;
        display: grid;
        gap: 0.6rem;
    }

    .editorial-footer__links a {
        color: #777777;
        font-size: 0.9rem;
        text-decoration: none;
        transition: color 0.2s ease;
    }

    .editorial-footer__links a:hover {
        color: #A68A64;
    }

    .editorial-footer__rule {
        margin: clamp(2.5rem, 5vw, 4rem) 0 1.4rem;
        border: 0;
        border-top: 1px solid #EAEAEA;
        opacity: 1;
    }

    .editorial-footer__bottom {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        gap: 0.5rem 1.5rem;
        color: #777777;
        font-size: 0.7rem;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }

    .editorial-footer__bottom p {
        margin: 0;
    }
</style>

<footer class="editorial-footer">
    <div class="container editorial-footer__inner">
        <div class="row g-4 g-lg-5">
            <div class="col-lg-6">
                <a class="editorial-footer__brand" href="{{ site_route($site_username ?? null, 'home') }}">
                    {{ $website_name }}
                </a>
                <p class="editorial-footer__description">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Quisque faucibus ex sapien vitae
                    pellentesque sem placerat. In id cursus mi pretium tellus duis convallis.
                </p>
            </div>

            <div class="col-6 col-md-3 col-lg-2">
                <h2 class="editorial-footer__heading">Explore</h2>
                <ul class="editorial-footer__links">
                    @foreach ($footer_links as $page => $label)
                        <li>
                            <a href="{{ site_route($site_username ?? null, $page) }}">{{ $label }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="col-6 col-md-3 col-lg-2">
                <h2 class="editorial-footer__heading">Follow</h2>
                <ul class="editorial-footer__links">
                    @foreach ($social_links as $label => $href)
                        <li>
                            <a href="{{ $href }}">{{ $label }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <hr class="editorial-footer__rule">

        <div class="editorial-footer__bottom">
            <p>&copy; 2026 {{ $website_name }}. All rights reserved.</p>
            <p>DIGIPEP, OPC.</p>
        </div>
    </div>
</footer>
