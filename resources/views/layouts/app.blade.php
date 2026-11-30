<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#030712">
    <meta name="description"
        content="VOIPCOM.NET entrega soluciones VoIP, Call Centers, Asterisk, n8n, IA y desarrollos Laravel para empresas que buscan eficiencia técnica y crecimiento." />
    <title>VOIPCOM.NET | Soluciones VoIP, Call Centers y Automatización Inteligente</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="bg-[#030712] text-slate-100 font-sans antialiased leading-normal">
    @yield('content')
    <div id="n8n-chat" aria-label="Asistente comercial de VOIPCOM.NET"></div>
    @livewireScripts
</body>

</html>
