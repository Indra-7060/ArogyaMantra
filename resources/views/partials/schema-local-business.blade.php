@php
    $schema = array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'MedicalClinic',
        'name' => setting('site_name', "Dr. Maisekar's Arogya Mantra"),
        'description' => setting('meta_description'),
        'url' => url('/'),
        'logo' => asset('images/logo/arogya-mantra-logo-burgundy-480.png'),
        'image' => asset('images/logo/arogya-mantra-logo.png'),
        'telephone' => array_column(clinic_phones(), 'label'),
        'email' => setting('email'),
        'medicalSpecialty' => ['Ayurveda', 'Dermatology'],
        'address' => array_filter([
            '@type' => 'PostalAddress',
            'streetAddress' => setting('address_line'),
            'addressLocality' => setting('address_locality', 'Hadapsar'),
            'addressRegion' => setting('address_region', 'Maharashtra'),
            'postalCode' => setting('address_postcode'),
            'addressCountry' => 'IN',
        ]),
        'hasMap' => setting('google_maps_url'),
        'sameAs' => array_values(array_filter([setting('facebook_url'), setting('instagram_url'), setting('youtube_url')])),
    ]);
@endphp
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
