<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
@php

    if (request()->routeIs('register')) {
        Meta::prependTitle(__('Registrate'));
    }
    elseif (request()->routeIs('login')) {
        Meta::prependTitle(__('Inicia sesión'));
    }
    elseif (request()->routeIs('password.request')) {
        Meta::prependTitle(__('Recupera contraseña'));
    }

    $company = \App\Models\Company::where('name', config('app.name'))->first();
    if (isset($company) && config('app.env') !== 'local') {
        $segments = $company->segments;
        $industry = is_null($segments->first()) ? [] : [$segments->first()->industry->name];
        $segmentsArray = $segments->pluck('name')->toArray();
        $activities = $company->activities->pluck('description')->toArray();

        $keywords = array_merge([\Str::title(strtolower($company->name))], $industry, $segmentsArray, $activities);

        Meta::setDescription($company->description)
            ->setKeywords($keywords)
            ->setCanonical(config('app.url') . '/companies/' . $company->slug)
            ->setFavicon(config('app.url') . '/favicon.ico');

        $og = new \Butschster\Head\Packages\Entities\OpenGraphPackage($company->name);
        $og->setTitle($company->name !== config('app.name') ? $company->name . ' - ' . config('app.name') : config('app.name'))
            ->setSiteName(config('app.name'))
            ->setDescription($company->description)
            ->setUrl(config('app.url') . '/companies/' . $company->slug)
            ->setType('website')
            ->addImage(config('app.url') . '/logo.png', ['secure_url' => config('app.url') . '/logo.png', 'type' => 'image/png', 'width' => 236, 'height' => 170])
            ->setLocale('es_LA')
            ->addAlternateLocale('en_US');
        Meta::registerPackage($og);
    }
@endphp

<head>
    {!! Meta::toHtml() !!}

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Styles -->
    @livewireStyles
    @fluxStyles
</head>
<body class="dark:bg-black">
<div class="font-sans text-gray-900 antialiased">
    {{ $slot }}
</div>

@livewireScripts
@fluxScripts
@stack('js')
</body>
</html>
