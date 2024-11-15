<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    {!! Meta::toHtml() !!}

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <x-clarity::script />

    <!-- Styles -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css"/>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css"/>
    @livewireStyles
    @fluxStyles
</head>
<body class="dark:bg-black font-sans antialiased" x-data="{ search: '', otherFilters: false, loading: false }">
<x-banner/>

<div class="min-h-fit">
    @livewire('navigation-menu')

    <!-- Page Content -->
    <main>
        {{ $slot }}
    </main>
</div>
<x-alpine-notifications/>
<flux:toast position="top right"/>
<!-- Feedback -->
<div
    @class([
    'md:flex fixed bottom-5 right-5 max-w-xs flex-col sm:justify-start cursor-pointer group',
    'hidden' => request()->routeIs('chat.index') || request()->routeIs('chat.open'),
    'flex' => !(request()->routeIs('chat.index') || request()->routeIs('chat.open'))
    ])>
    <div class="group-hover:border-[#336699] rounded-full p-3 transition-colors duration-300 flex flex-row items-center justify-center bg-gray-200 space-x-1"
         @click="loading = true; $dispatch('show-feedback-modal')">
        <x-icons.callcenter class="size-8 fill-gray-500 group-hover:fill-[#336699] transition-colors duration-300"
                            />
        <div class="text-sm text-gray-800 group-hover:text-[#336699]">{{ __('Let\'s talk') }}</div>
    </div>
</div>
<livewire:feedback lazy>
<x-loading-page x-cloak x-show="loading" x-on:hide-loading.window="loading= false"/>

@stack('modals')

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"
        integrity="sha512-bLT0Qm9VnAYZDflyKcBaQ2gg0hSYNQrJ8RilYldYQ1FxQYoCLtUjuuRuZo+fjqhx/qtq/1itJ0C2ejDxltZVFg=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
@livewireScripts
@fluxScripts
@stack('js')
</body>
</html>
