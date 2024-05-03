<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    {!!
    Meta::setDescription(__('Bops: Your partner for successful buying and selling. Connect directly with reliable suppliers and find new potential clients. Sign up for free and discover a world of possibilities!'))
    ->setKeywords([ __('B2B marketplace'), __('supplier sourcing'), __('online sales'), __('business growth'), __('e-commerce'), __('lead generation'), __('business networking'), __('wholesale suppliers'), __('manufacturers directory'), __('product sourcing') ])
    ->setCanonical(env('APP_URL'))
    ->setFavicon(env('APP_URL') . '/favicon.ico')
    ->toHtml()
    !!}

    @php $og = new Butschster\Head\Packages\Entities\OpenGraphPackage('bops') @endphp
    {!!
        $og->setTitle(__('Bops'))
            ->setSiteName('Bops')
            ->setDescription(__('Bops: Your partner for successful buying and selling. Connect directly with reliable suppliers and find new potential clients. Sign up for free and discover a world of possibilities!'))
            ->setUrl(env('APP_URL'))
            ->setType('website')
            ->addImage(env('APP_URL') . '/logo.png', ['secure_url' => env('APP_URL') . '/logo.png', 'type' => 'image/png', 'width' => 236, 'height' => 170])
            ->setLocale('es_LA')
            ->addAlternateLocale('en_US')
            ->toHtml()
     !!}

    @php $card = new Butschster\Head\Packages\Entities\TwitterCardPackage('bops') @endphp

    {!!
        $card->setType('summary')
            ->setTitle(__('Bops'))
            ->setDescription(__('Bops: Your partner for successful buying and selling. Connect directly with reliable suppliers and find new potential clients. Sign up for free and discover a world of possibilities!'))
            ->setSite('@bops')
            ->setImage(env('APP_URL') . '/logo.png')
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
    {{ $slot }}
</div>

@livewireScripts
@stack('js')
</body>
</html>
