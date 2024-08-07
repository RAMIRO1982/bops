<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    {!!
        Meta::setDescription('Tu aliado para comprar y vender con éxito. Conéctate directamente con proveedores confiables y encuentra nuevos clientes potenciales. ¡Regístrate gratis y descubre un mundo de posibilidades!')
            ->setKeywords(['marketplace B2B', 'abastecimiento de proveedores', 'ventas en línea', 'crecimiento empresarial', 'comercio electrónico', 'generación de leads', 'networking empresarial', 'proveedores mayoristas', 'directorio de fabricantes', 'abastecimiento de productos'])
            ->setCanonical(env('APP_URL', 'https://bops.com.co'))
            ->setFavicon(env('APP_URL', 'https://bops.com.co') . '/favicon.ico')
            ->toHtml()
    !!}

    @php $og = new Butschster\Head\Packages\Entities\OpenGraphPackage('bops') @endphp
    {!!
        $og->setTitle(__('BOPS'))
            ->setSiteName('BOPS')
            ->setDescription('Tu aliado para comprar y vender con éxito. Conéctate directamente con proveedores confiables y encuentra nuevos clientes potenciales. ¡Regístrate gratis y descubre un mundo de posibilidades!')
            ->setUrl(env('APP_URL', 'https://bops.com.co'))
            ->setType('website')
            ->addImage(env('APP_URL', 'https://bops.com.co') . '/logo.png', ['secure_url' => env('APP_URL', 'https://bops.com.co') . '/logo.png', 'type' => 'image/png', 'width' => 236, 'height' => 170])
            ->setLocale('es_LA')
            ->addAlternateLocale('en_US')
            ->toHtml()
     !!}

    @php $card = new Butschster\Head\Packages\Entities\TwitterCardPackage('bops') @endphp

    {!!
        $card->setType('summary')
            ->setTitle(__('BOPS'))
            ->setDescription('Tu aliado para comprar y vender con éxito. Conéctate directamente con proveedores confiables y encuentra nuevos clientes potenciales. ¡Regístrate gratis y descubre un mundo de posibilidades!')
            ->setSite('@bops')
            ->setImage(env('APP_URL', 'https://bops.com.co') . '/logo.png')
            ->toHtml()
    !!}

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet"/>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Styles -->
    @livewireStyles
</head>
<body>
<div class="font-sans text-gray-900 antialiased">
    <div class="md:hidden flex flex-row w-full justify-center items-center space-x-2 bg-yellow-200 text-sm">
        <x-icons.exclamation class="text-yellow-800 !size-20"/>
        <div class="text-yellow-800">{{ __('We invite you to visit our Web version to have access to more features and better visualization of the platform.') }}</div>
    </div>
    {{ $slot }}
</div>

@livewireScripts
@stack('js')
</body>
</html>
