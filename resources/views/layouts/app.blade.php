<!DOCTYPE html>
<html lang="es">

<head>
    @php
        $seoTitle = 'Call Center, VoIP, VICIdial y Asterisk | VOIPCOM.NET';
        $seoDescription = 'Implementación y soporte de call centers, VICIdial, Issabel, Asterisk, PBX VoIP, automatización con n8n y desarrollo Laravel para empresas.';
        $canonicalUrl = rtrim(config('app.canonical_url'), '/').'/';
        $logoUrl = $canonicalUrl.'favicon-512x512.png';
        $structuredData = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'Organization',
                    '@id' => $canonicalUrl.'#organization',
                    'name' => 'VOIPCOM.NET',
                    'alternateName' => 'VOIPCOM',
                    'url' => $canonicalUrl,
                    'logo' => [
                        '@type' => 'ImageObject',
                        'url' => $logoUrl,
                        'width' => 512,
                        'height' => 512,
                    ],
                    'email' => 'info@voipcom.net',
                    'telephone' => '+1-829-763-9977',
                    'contactPoint' => [
                        '@type' => 'ContactPoint',
                        'telephone' => '+1-829-763-9977',
                        'contactType' => 'sales',
                        'availableLanguage' => ['es'],
                    ],
                ],
                [
                    '@type' => 'WebSite',
                    '@id' => $canonicalUrl.'#website',
                    'url' => $canonicalUrl,
                    'name' => 'VOIPCOM.NET',
                    'alternateName' => 'VOIPCOM',
                    'inLanguage' => 'es',
                    'publisher' => ['@id' => $canonicalUrl.'#organization'],
                ],
                [
                    '@type' => 'WebPage',
                    '@id' => $canonicalUrl.'#webpage',
                    'url' => $canonicalUrl,
                    'name' => $seoTitle,
                    'description' => $seoDescription,
                    'inLanguage' => 'es',
                    'isPartOf' => ['@id' => $canonicalUrl.'#website'],
                    'about' => ['@id' => $canonicalUrl.'#organization'],
                ],
            ],
        ];
    @endphp
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#030712">
    <meta name="description" content="{{ $seoDescription }}">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <meta name="author" content="VOIPCOM.NET">

    <title>{{ $seoTitle }}</title>
    <link rel="canonical" href="{{ $canonicalUrl }}">
    <link rel="alternate" hreflang="es" href="{{ $canonicalUrl }}">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="VOIPCOM.NET">
    <meta property="og:locale" content="es_DO">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDescription }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:image" content="{{ $logoUrl }}">
    <meta property="og:image:width" content="512">
    <meta property="og:image:height" content="512">
    <meta property="og:image:alt" content="Icono de atención de call center de VOIPCOM.NET">

    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ $seoDescription }}">
    <meta name="twitter:image" content="{{ $logoUrl }}">
    <meta name="twitter:image:alt" content="Icono de atención de call center de VOIPCOM.NET">

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">

    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    <script type="application/ld+json">{!! json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="bg-[#030712] text-slate-100 font-sans antialiased leading-normal">
    @yield('content')
    <div id="n8n-chat" aria-label="Asistente comercial de VOIPCOM.NET"></div>
    @livewireScripts
</body>

</html>
