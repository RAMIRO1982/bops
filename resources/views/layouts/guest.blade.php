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
<body x-data="{ showMobileMessage: false }"
      x-init="() => { showMobileMessage = window.innerWidth < 768; window.addEventListener('resize', () => { showMobileMessage = window.innerWidth < 768; }) }">
<div class="font-sans text-gray-900 antialiased">
    <div x-cloak x-show="showMobileMessage" class="flex flex-row w-full justify-center items-center space-x-2 bg-yellow-200 text-sm">
        <x-icons.exclamation class="text-yellow-800 !size-20"/>
        <div class="text-yellow-800">{{ __('We invite you to visit our Web version to have access to more features and better visualization of the platform.') }}</div>
    </div>
    {{ $slot }}
</div>

@livewireScripts
@fluxScripts
@stack('js')
</body>
</html>
