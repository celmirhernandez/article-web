@php
    $status = session('contact-status');
@endphp

<section class="site-contact-form site-section" id="contact-form" aria-labelledby="contact-form-title">
    <div class="site-container">
        <div class="site-contact-form__grid">
            <div class="site-contact-form__intro">
                <p class="site-eyebrow">Write to us</p>
                <h2 class="site-heading site-heading--section" id="contact-form-title">Send a message</h2>
                <p class="site-contact-form__lead">Tell us what is on your mind. We read every message and will get back
                    to you as soon as we can.</p>
            </div>

            <form class="site-contact-form__form" method="POST" action="{{ route('web.contact.submit') }}">
                @csrf

                @if ($status)
                    <p class="site-contact-form__status" role="status">{{ $status }}</p>
                @endif

                <div class="site-contact-form__fields">
                    <div class="site-contact-form__field">
                        <label for="contactName">Name</label>
                        <input type="text" id="contactName" name="name" value="{{ old('name') }}"
                            autocomplete="name" required
                            @error('name') aria-invalid="true" aria-describedby="contactNameError" @enderror>
                        @error('name')
                            <p class="site-contact-form__error" id="contactNameError">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="site-contact-form__field">
                        <label for="contactEmail">Email</label>
                        <input type="email" id="contactEmail" name="email" value="{{ old('email') }}"
                            autocomplete="email" required
                            @error('email') aria-invalid="true" aria-describedby="contactEmailError" @enderror>
                        @error('email')
                            <p class="site-contact-form__error" id="contactEmailError">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="site-contact-form__field">
                        <label for="contactPhone">Phone <span>(optional)</span></label>
                        <input type="tel" id="contactPhone" name="phone" value="{{ old('phone') }}"
                            autocomplete="tel"
                            @error('phone') aria-invalid="true" aria-describedby="contactPhoneError" @enderror>
                        @error('phone')
                            <p class="site-contact-form__error" id="contactPhoneError">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="site-contact-form__field site-contact-form__field--full">
                        <label for="contactMessage">Message</label>
                        <textarea id="contactMessage" name="message" rows="6" required
                            @error('message') aria-invalid="true" aria-describedby="contactMessageError" @enderror>{{ old('message') }}</textarea>
                        @error('message')
                            <p class="site-contact-form__error" id="contactMessageError">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <button class="site-button site-button--primary" type="submit">Send message</button>
            </form>
        </div>
    </div>
</section>
