<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet"/>
    <link rel="icon" href="{{ asset('favicon.ico')  }}">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Styles -->
    @livewireStyles
</head>
<body class="antialiased" x-data="{ search: '' }">
<div>
    <nav class="bg-white border-b border-gray-100">
        <!-- Primary Navigation Menu -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between">
            <div class="flex justify-between h-20">
                <div class="flex">
                    <!-- Logo -->
                    <div class="shrink-0 flex items-center">
                        <a href="{{ route('dashboard') }}">
                            <x-application-mark class="block h-14 w-auto"/>
                        </a>
                    </div>
                    <form class="flex-1 w-52 mt-5 ml-3" autocomplete="off">
                        <label for="default-search"
                               class="mb-2 text-sm font-medium text-gray-900 sr-only dark:text-white">Search</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true"
                                     xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                          stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                                </svg>
                            </div>
                            <input type="text" id="default-search" x-model="search" @keyup="$dispatch('update-search', { search: $event.target.value })"
                                   class="block w-full p-3 pl-10 text-sm text-gray-900 border border-gray-300 rounded-full bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                   placeholder="Search any company">
                        </div>
                    </form>
                </div>
            </div>
            @if (Route::has('login'))
                <div class="sm:top-1 sm:right-0 p-6 mt-1 text-right">
                    @auth
                        <a href="{{ url('/dashboard') }}"
                           class="font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}"
                           class="font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500">Log
                            in</a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                               class="ml-4 font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500">Register</a>
                        @endif
                    @endauth
                </div>
            @endif
        </div>
    </nav>
    <div
        class="relative sm:flex sm:justify-center min-h-screen bg-dots-darker bg-center bg-gray-100 dark:bg-dots-lighter dark:bg-gray-900 selection:bg-red-500 selection:text-white">
        <div class="max-w-7xl mx-auto p-6 lg:p-8">
            <div class="flex">
                <div class="mt-2 flex">
                    <livewire:service-filter :services="$services" />
                    <livewire:segment-filter :services="$services" />
                    <livewire:location-filter />
                    <livewire:coverage-filter />
                    <livewire:experience-filter />

                    <x-select-filter placeholder="Otros filtros" id="selectedOther">
                        <optgroup label="Label 1">
                            <option value="1">One</option>
                            <option value="2">Two</option>
                            <option value="3">Three</option>
                        </optgroup>
                        <optgroup label="Label 2">
                            <option value="4">Four</option>
                            <option value="5">Five</option>
                            <option value="6">Six</option>
                        </optgroup>
                    </x-select-filter>
                </div>
                <button @click="$dispatch('clear-filters'); search=''" id="clearFilters"
                        class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold px-4 rounded inline-flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                         class="fill-current w-6 h-6 mr-2"
                         id="Layer_1" viewBox="0 0 328.498 328.498" xml:space="preserve">
                    <g id="XMLID_1335_">
                        <g id="XMLID_1336_">
                            <g id="XMLID_1337_">
                                <path id="XMLID_44_" style="fill:#00969B;"
                                      d="M167.2,173.663L167.2,173.663l-57.276-57.276L13.01,213.301     c-4.013,4.013-4.013,10.52,0,14.533l68.923,68.923c1.927,1.927,4.541,3.01,7.267,3.01h68.979c6.528,0,12.789-2.593,17.405-7.21     l55.255-55.255l0,0L167.2,173.663z"/>
                                <path id="XMLID_1338_" style="fill:#1F2C47;"
                                      d="M158.179,309.768H89.2c-5.416,0-10.508-2.109-14.338-5.938L5.939,234.906     C2.109,231.076,0,225.984,0,220.568c0-5.417,2.11-10.509,5.94-14.339l103.984-103.984l135.057,135.058l-62.325,62.327     C176.118,306.167,167.426,309.768,158.179,309.768z M109.925,130.529l-89.843,89.844c-0.031,0.031-0.082,0.081-0.082,0.195     s0.052,0.165,0.082,0.195l68.923,68.923c0.052,0.053,0.121,0.081,0.195,0.081h68.979c3.904,0,7.575-1.52,10.335-4.28     l48.185-48.185L109.925,130.529z"/>
                            </g>
                            <g id="XMLID_1341_">
                                <path id="XMLID_1342_" style="fill:#1F2C47;"
                                      d="M230.84,251.445L95.782,116.388l91.719-91.719     c3.829-3.829,8.921-5.938,14.338-5.938c5.416,0,10.508,2.108,14.338,5.938l106.382,106.382c3.83,3.83,5.939,8.922,5.939,14.338     c0,5.417-2.11,10.509-5.94,14.339L230.84,251.445z M124.067,116.388L230.84,223.161l77.576-77.577     c0.031-0.03,0.081-0.081,0.082-0.195c0-0.114-0.052-0.165-0.082-0.195L202.034,38.812c-0.03-0.03-0.081-0.081-0.195-0.081h-0.001     c-0.113,0-0.163,0.05-0.193,0.08L124.067,116.388z"/>
                            </g>
                        </g>
                        <g id="XMLID_1345_">
                            <rect id="XMLID_1346_" x="88.934" y="289.758" style="fill:#1F2C47;" width="148.906"
                                  height="20"/>
                        </g>
                        <g id="XMLID_1347_">
                            <rect id="XMLID_1348_" x="256.249" y="289.758" style="fill:#1F2C47;" width="32"
                                  height="20"/>
                        </g>
                    </g>
                </svg>
                    <span>Limpiar filtros</span>
                </button>
            </div>

            <div class="mt-8">
                <div class="flex">
                    <livewire:search-company/>
                </div>
            </div>
        </div>
    </div>
</div>
<x-footer/>
@stack('js')
</body>
</html>
