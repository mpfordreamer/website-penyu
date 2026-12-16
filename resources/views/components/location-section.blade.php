<section id="location" class="container visit-section location-section" aria-labelledby="location-title">
    <div class="location-section__layout">
        <div class="location-section__details">
            <h2 id="location-title">{{ __('bulih.home.location.title') }}</h2>
            <ul class="location-section__list">
                <li>
                    <span class="location-section__label">{{ __('bulih.home.location.address_label') }}</span>
                    <span class="location-section__value">{{ config('bulih.contact_address') }}</span>
                </li>
                <li>
                    <span class="location-section__label">{{ __('bulih.home.location.contact_label') }}</span>
                    <a class="location-section__value" href="tel:{{ config('bulih.contact_phone') }}">{{ config('bulih.contact_phone') }}</a>
                </li>
                <li>
                    <span class="location-section__label">{{ __('bulih.contact.email') }}</span>
                    <a class="location-section__value" href="mailto:{{ config('bulih.contact_email') }}">{{ config('bulih.contact_email') }}</a>
                </li>
            </ul>
        </div>
        <figure class="location-section__visual">
            <iframe class="location-section__map" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126189.75488379718!2d115.4552383482138!3d-8.745564095217608!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd271194d1319d3%3A0x5c3a3706b2197b7b!2sNusa%20Penida!5e0!3m2!1sid!2sid!4v1797404358988!5m2!1sid!2sid" title="{{ __('bulih.home.location.map_title') }}" width="600" height="450" allowfullscreen loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
        </figure>
    </div>
</section>
