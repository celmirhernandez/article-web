@extends('backoffice._layouts.main')

@section('portal-content')
    <div class="cms-page">
        <header class="cms-head">
            <div>
                <p class="portal-eyebrow">Content</p>
                <h1 class="cms-title">Site settings</h1>
                <p class="cms-lead">These details appear across the public site: header, footer, contact page, and search
                    results.</p>
            </div>

            <div class="cms-actions">
                <a class="cms-btn" href="{{ route('backoffice.cms.pages.edit', 'home') }}">
                    <i class="bi bi-arrow-left" aria-hidden="true"></i>
                    Site content
                </a>
                <a class="cms-btn" href="{{ route('web.home') }}" target="_blank" rel="noopener">
                    <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
                    View site
                </a>
            </div>
        </header>

        <form method="POST" action="{{ route('backoffice.cms.settings.update') }}">
            @csrf
            @method('PATCH')

            <section class="cms-panel" aria-labelledby="settings-identity-title">
                <h2 class="cms-panel__title" id="settings-identity-title">Identity</h2>
                <p class="cms-panel__lead">The name and description shown in the site header and browser tab.</p>

                <div class="cms-form-grid">
                    <div class="cms-field">
                        <label for="siteName">Site name</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="siteName"
                            name="name" value="{{ old('name', $site['name']) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="cms-field">
                        <label for="siteTagline">Tagline</label>
                        <input type="text" class="form-control" id="siteTagline" name="tagline"
                            value="{{ old('tagline', $site['tagline']) }}">
                    </div>

                    <div class="cms-field cms-form-grid--full">
                        <label for="siteDescription">Description</label>
                        <textarea class="form-control" id="siteDescription" name="description" rows="3">{{ old('description', $site['description']) }}</textarea>
                    </div>

                    <div class="cms-field">
                        <label for="siteLogoUrl">Logo URL</label>
                        <input type="text" class="form-control" id="siteLogoUrl" name="logo_url"
                            value="{{ old('logo_url', $site['logo_url']) }}" spellcheck="false">
                        <p class="cms-hint">Leave empty to show the site name as text.</p>
                    </div>

                    <div class="cms-field">
                        <label for="siteLogoAlt">Logo alt text</label>
                        <input type="text" class="form-control" id="siteLogoAlt" name="logo_alt"
                            value="{{ old('logo_alt', $site['logo_alt']) }}">
                    </div>

                    <div class="cms-field">
                        <label for="siteFaviconUrl">Favicon URL</label>
                        <input type="text" class="form-control" id="siteFaviconUrl" name="favicon_url"
                            value="{{ old('favicon_url', $site['favicon_url']) }}" spellcheck="false">
                    </div>
                </div>
            </section>

            <section class="cms-panel" aria-labelledby="settings-seo-title">
                <h2 class="cms-panel__title" id="settings-seo-title">Search defaults</h2>
                <p class="cms-panel__lead">Used when a page does not provide its own SEO title or description.</p>

                <div class="cms-form-grid">
                    <div class="cms-field cms-form-grid--full">
                        <label for="siteSeoTitle">SEO title</label>
                        <input type="text" class="form-control" id="siteSeoTitle" name="seo_title"
                            value="{{ old('seo_title', $site['seo_title']) }}">
                    </div>

                    <div class="cms-field cms-form-grid--full">
                        <label for="siteSeoDescription">SEO description</label>
                        <textarea class="form-control" id="siteSeoDescription" name="seo_description" rows="3">{{ old('seo_description', $site['seo_description']) }}</textarea>
                    </div>
                </div>
            </section>

            <section class="cms-panel" aria-labelledby="settings-links-title">
                <h2 class="cms-panel__title" id="settings-links-title">Navigation and footer</h2>
                <p class="cms-panel__lead">Add one link per line using the format <code>Label | URL</code>.</p>

                <div class="cms-form-grid">
                    <div class="cms-field">
                        <label for="siteNavigation">Primary navigation</label>
                        <textarea class="form-control" id="siteNavigation" name="navigation_text" rows="5" spellcheck="false">{{ old('navigation_text', $navigation_text) }}</textarea>
                    </div>

                    <div class="cms-field">
                        <label for="siteFooterLinks">Footer links</label>
                        <textarea class="form-control" id="siteFooterLinks" name="footer_links_text" rows="5" spellcheck="false">{{ old('footer_links_text', $footer_links_text) }}</textarea>
                    </div>

                    <div class="cms-field">
                        <label for="siteSocialLinks">Social links</label>
                        <textarea class="form-control" id="siteSocialLinks" name="social_links_text" rows="4" spellcheck="false">{{ old('social_links_text', $social_links_text) }}</textarea>
                    </div>

                    <div class="cms-field">
                        <label for="siteFooterText">Footer text</label>
                        <textarea class="form-control" id="siteFooterText" name="footer_text" rows="4">{{ old('footer_text', $site['footer_text']) }}</textarea>
                    </div>

                    <div class="cms-field cms-form-grid--full">
                        <label for="siteCopyright">Copyright line</label>
                        <input type="text" class="form-control" id="siteCopyright" name="copyright"
                            value="{{ old('copyright', $site['copyright']) }}">
                    </div>
                </div>
            </section>

            <section class="cms-panel" aria-labelledby="settings-contact-title">
                <h2 class="cms-panel__title" id="settings-contact-title">Contact details</h2>
                <p class="cms-panel__lead">Shown on the contact page. Empty fields are hidden.</p>

                <div class="cms-form-grid">
                    <div class="cms-field">
                        <label for="contactEmail">Email</label>
                        <input type="email" class="form-control @error('contact.email') is-invalid @enderror"
                            id="contactEmail" name="contact[email]"
                            value="{{ old('contact.email', $site['contact']['email'] ?? '') }}">
                        @error('contact.email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="cms-field">
                        <label for="contactPhone">Phone</label>
                        <input type="text" class="form-control" id="contactPhone" name="contact[phone]"
                            value="{{ old('contact.phone', $site['contact']['phone'] ?? '') }}">
                    </div>

                    <div class="cms-field">
                        <label for="contactAddress">Address</label>
                        <textarea class="form-control" id="contactAddress" name="contact[address]" rows="3">{{ old('contact.address', $site['contact']['address'] ?? '') }}</textarea>
                    </div>

                    <div class="cms-field">
                        <label for="contactHours">Hours</label>
                        <input type="text" class="form-control" id="contactHours" name="contact[hours]"
                            value="{{ old('contact.hours', $site['contact']['hours'] ?? '') }}">
                    </div>
                </div>
            </section>

            <div class="cms-form-footer">
                <button type="submit" class="cms-btn cms-btn--primary">
                    <i class="bi bi-check2" aria-hidden="true"></i>
                    Save settings
                </button>
            </div>
        </form>
    </div>
@endsection

@section('portal-styles')
    @include('backoffice._components.cms-styles')
@endsection
