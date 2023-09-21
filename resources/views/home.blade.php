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

    <script>
        const selectEl = document.getElementById("mySelect");
        console.log(selectEl);
    </script>
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Styles -->
    @livewireStyles
</head>
<body class="antialiased">
<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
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
                <form class="flex-1 w-52 mt-5 ml-3">
                    <label for="default-search" class="mb-2 text-sm font-medium text-gray-900 sr-only dark:text-white">Search</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                            <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true"
                                 xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                            </svg>
                        </div>
                        <input type="search" id="default-search"
                               class="block w-full p-3 pl-10 text-sm text-gray-900 border border-gray-300 rounded-full bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                               placeholder="Search any company" required>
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
                <select data-te-select-init multiple data-te-select-placeholder="Industria"
                        data-te-select-auto-select="false"
                        data-te-class-select-arrow="absolute right-3 text-[0.8rem] cursor-pointer peer-focus:text-primary peer-data-[te-input-focused]:text-primary group-data-[te-was-validated]/validation:peer-valid:text-green-600 group-data-[te-was-validated]/validation:peer-invalid:text-[rgb(220,76,100)] w-5 h-5 hidden"
                        data-te-class-form-outline="relative bg-white w-40 mr-5 rounded-lg"
                        data-te-class-select-option="leading-loose flex flex-row items-center justify-between w-full pl-1 truncate text-gray-700 bg-transparent select-none cursor-pointer data-[te-input-multiple-active]:bg-black/5 hover:[&:not([data-te-select-option-disabled])]:bg-black/5 data-[te-input-state-active]:bg-black/5 data-[te-select-option-selected]:data-[te-input-state-active]:bg-black/5 data-[te-select-selected]:data-[te-select-option-disabled]:cursor-default data-[te-select-selected]:data-[te-select-option-disabled]:text-gray-400 data-[te-select-selected]:data-[te-select-option-disabled]:bg-transparent data-[te-select-option-selected]:bg-black/[0.02] data-[te-select-option-disabled]:text-gray-400 data-[te-select-option-disabled]:cursor-default group-data-[te-select-option-group-ref]/opt:pl-7 dark:text-gray-200 dark:hover:[&:not([data-te-select-option-disabled])]:bg-white/30 dark:data-[te-input-state-active]:bg-white/30 dark:data-[te-select-option-selected]:data-[te-input-state-active]:bg-white/30 dark:data-[te-select-option-disabled]:text-gray-400 dark:data-[te-input-multiple-active]:bg-white/30 text-xs"
                        data-te-class-form-check-input="relative float-left mt-[3px] h-4 w-4 cursor-pointer appearance-none rounded-sm border border-gray-300 bg-white bg-contain bg-center bg-no-repeat align-top transition duration-200 motion-reduce:transition-none checked:border-blue-600 checked:bg-blue-600 checked:after:absolute checked:after:ml-[5px] checked:after:mt-px checked:after:block checked:after:h-[9px] checked:after:w-[5px] checked:after:rotate-45 checked:after:border-2 checked:after:border-t-0 checked:after:border-l-0 checked:after:border-solid checked:after:border-white checked:after:bg-transparent checked:after:content-[''] focus:outline-none group-data-[te-select-option-text-ref]:mr-2.5 dark:bg-zinc-700 dark:checked:bg-blue-500"
                >
                    <option value="1">One</option>
                    <option value="2">Two</option>
                    <option value="3">Three Three</option>
                    <option value="4">Four</option>
                    <option value="5">Five</option>
                </select>
                <select data-te-select-init multiple data-te-select-placeholder="Segmento"
                        data-te-select-auto-select="false"
                        data-te-class-select-arrow="absolute right-3 text-[0.8rem] cursor-pointer peer-focus:text-primary peer-data-[te-input-focused]:text-primary group-data-[te-was-validated]/validation:peer-valid:text-green-600 group-data-[te-was-validated]/validation:peer-invalid:text-[rgb(220,76,100)] w-5 h-5 hidden"
                        data-te-class-form-outline="relative bg-white w-40 mr-5 rounded-lg"
                        data-te-class-select-option="leading-loose flex flex-row items-center justify-between w-full pl-1 truncate text-gray-700 bg-transparent select-none cursor-pointer data-[te-input-multiple-active]:bg-black/5 hover:[&:not([data-te-select-option-disabled])]:bg-black/5 data-[te-input-state-active]:bg-black/5 data-[te-select-option-selected]:data-[te-input-state-active]:bg-black/5 data-[te-select-selected]:data-[te-select-option-disabled]:cursor-default data-[te-select-selected]:data-[te-select-option-disabled]:text-gray-400 data-[te-select-selected]:data-[te-select-option-disabled]:bg-transparent data-[te-select-option-selected]:bg-black/[0.02] data-[te-select-option-disabled]:text-gray-400 data-[te-select-option-disabled]:cursor-default group-data-[te-select-option-group-ref]/opt:pl-7 dark:text-gray-200 dark:hover:[&:not([data-te-select-option-disabled])]:bg-white/30 dark:data-[te-input-state-active]:bg-white/30 dark:data-[te-select-option-selected]:data-[te-input-state-active]:bg-white/30 dark:data-[te-select-option-disabled]:text-gray-400 dark:data-[te-input-multiple-active]:bg-white/30 text-xs"
                        data-te-class-form-check-input="relative float-left mt-[3px] h-4 w-4 cursor-pointer appearance-none rounded-sm border border-gray-300 bg-white bg-contain bg-center bg-no-repeat align-top transition duration-200 motion-reduce:transition-none checked:border-blue-600 checked:bg-blue-600 checked:after:absolute checked:after:ml-[5px] checked:after:mt-px checked:after:block checked:after:h-[9px] checked:after:w-[5px] checked:after:rotate-45 checked:after:border-2 checked:after:border-t-0 checked:after:border-l-0 checked:after:border-solid checked:after:border-white checked:after:bg-transparent checked:after:content-[''] focus:outline-none group-data-[te-select-option-text-ref]:mr-2.5 dark:bg-zinc-700 dark:checked:bg-blue-500"
                >
                    <option value="1">One</option>
                    <option value="2">Two</option>
                    <option value="3">Three Three Three Three</option>
                    <option value="4">Four</option>
                    <option value="5">Five</option>
                </select>
                <select data-te-select-init multiple data-te-select-placeholder="Ubicaciones"
                        data-te-select-auto-select="false"
                        data-te-class-select-arrow="absolute right-3 text-[0.8rem] cursor-pointer peer-focus:text-primary peer-data-[te-input-focused]:text-primary group-data-[te-was-validated]/validation:peer-valid:text-green-600 group-data-[te-was-validated]/validation:peer-invalid:text-[rgb(220,76,100)] w-5 h-5 hidden"
                        data-te-class-form-outline="relative bg-white w-40 mr-5 rounded-lg"
                        data-te-class-select-option="leading-loose flex flex-row items-center justify-between w-full pl-1 truncate text-gray-700 bg-transparent select-none cursor-pointer data-[te-input-multiple-active]:bg-black/5 hover:[&:not([data-te-select-option-disabled])]:bg-black/5 data-[te-input-state-active]:bg-black/5 data-[te-select-option-selected]:data-[te-input-state-active]:bg-black/5 data-[te-select-selected]:data-[te-select-option-disabled]:cursor-default data-[te-select-selected]:data-[te-select-option-disabled]:text-gray-400 data-[te-select-selected]:data-[te-select-option-disabled]:bg-transparent data-[te-select-option-selected]:bg-black/[0.02] data-[te-select-option-disabled]:text-gray-400 data-[te-select-option-disabled]:cursor-default group-data-[te-select-option-group-ref]/opt:pl-7 dark:text-gray-200 dark:hover:[&:not([data-te-select-option-disabled])]:bg-white/30 dark:data-[te-input-state-active]:bg-white/30 dark:data-[te-select-option-selected]:data-[te-input-state-active]:bg-white/30 dark:data-[te-select-option-disabled]:text-gray-400 dark:data-[te-input-multiple-active]:bg-white/30 text-xs"
                        data-te-class-form-check-input="relative float-left mt-[3px] h-4 w-4 cursor-pointer appearance-none rounded-sm border border-gray-300 bg-white bg-contain bg-center bg-no-repeat align-top transition duration-200 motion-reduce:transition-none checked:border-blue-600 checked:bg-blue-600 checked:after:absolute checked:after:ml-[5px] checked:after:mt-px checked:after:block checked:after:h-[9px] checked:after:w-[5px] checked:after:rotate-45 checked:after:border-2 checked:after:border-t-0 checked:after:border-l-0 checked:after:border-solid checked:after:border-white checked:after:bg-transparent checked:after:content-[''] focus:outline-none group-data-[te-select-option-text-ref]:mr-2.5 dark:bg-zinc-700 dark:checked:bg-blue-500"
                >
                    <option value="1">One</option>
                    <option value="2">Two</option>
                    <option value="3">Three Three Three Three</option>
                    <option value="4">Four</option>
                    <option value="5">Five</option>
                </select>
                <select data-te-select-init multiple data-te-select-placeholder="Cobertura"
                        data-te-select-auto-select="false"
                        data-te-class-select-arrow="absolute right-3 text-[0.8rem] cursor-pointer peer-focus:text-primary peer-data-[te-input-focused]:text-primary group-data-[te-was-validated]/validation:peer-valid:text-green-600 group-data-[te-was-validated]/validation:peer-invalid:text-[rgb(220,76,100)] w-5 h-5 hidden"
                        data-te-class-form-outline="relative bg-white w-40 mr-5 rounded-lg"
                        data-te-class-select-option="leading-loose flex flex-row items-center justify-between w-full pl-1 truncate text-gray-700 bg-transparent select-none cursor-pointer data-[te-input-multiple-active]:bg-black/5 hover:[&:not([data-te-select-option-disabled])]:bg-black/5 data-[te-input-state-active]:bg-black/5 data-[te-select-option-selected]:data-[te-input-state-active]:bg-black/5 data-[te-select-selected]:data-[te-select-option-disabled]:cursor-default data-[te-select-selected]:data-[te-select-option-disabled]:text-gray-400 data-[te-select-selected]:data-[te-select-option-disabled]:bg-transparent data-[te-select-option-selected]:bg-black/[0.02] data-[te-select-option-disabled]:text-gray-400 data-[te-select-option-disabled]:cursor-default group-data-[te-select-option-group-ref]/opt:pl-7 dark:text-gray-200 dark:hover:[&:not([data-te-select-option-disabled])]:bg-white/30 dark:data-[te-input-state-active]:bg-white/30 dark:data-[te-select-option-selected]:data-[te-input-state-active]:bg-white/30 dark:data-[te-select-option-disabled]:text-gray-400 dark:data-[te-input-multiple-active]:bg-white/30 text-xs"
                        data-te-class-form-check-input="relative float-left mt-[3px] h-4 w-4 cursor-pointer appearance-none rounded-sm border border-gray-300 bg-white bg-contain bg-center bg-no-repeat align-top transition duration-200 motion-reduce:transition-none checked:border-blue-600 checked:bg-blue-600 checked:after:absolute checked:after:ml-[5px] checked:after:mt-px checked:after:block checked:after:h-[9px] checked:after:w-[5px] checked:after:rotate-45 checked:after:border-2 checked:after:border-t-0 checked:after:border-l-0 checked:after:border-solid checked:after:border-white checked:after:bg-transparent checked:after:content-[''] focus:outline-none group-data-[te-select-option-text-ref]:mr-2.5 dark:bg-zinc-700 dark:checked:bg-blue-500"
                >
                    <option value="1">One</option>
                    <option value="2">Two</option>
                    <option value="3">Three Three Three Three</option>
                    <option value="4">Four</option>
                    <option value="5">Five</option>
                </select>
                <select data-te-select-init multiple data-te-select-placeholder="Años en mercado"
                        data-te-class-select-arrow="absolute right-3 text-[0.8rem] cursor-pointer peer-focus:text-primary peer-data-[te-input-focused]:text-primary group-data-[te-was-validated]/validation:peer-valid:text-green-600 group-data-[te-was-validated]/validation:peer-invalid:text-[rgb(220,76,100)] w-5 h-5 hidden"
                        data-te-class-form-outline="relative bg-white w-40 mr-5 rounded-lg"
                        data-te-class-select-option="leading-loose flex flex-row items-center justify-between w-full pl-1 truncate text-gray-700 bg-transparent select-none cursor-pointer data-[te-input-multiple-active]:bg-black/5 hover:[&:not([data-te-select-option-disabled])]:bg-black/5 data-[te-input-state-active]:bg-black/5 data-[te-select-option-selected]:data-[te-input-state-active]:bg-black/5 data-[te-select-selected]:data-[te-select-option-disabled]:cursor-default data-[te-select-selected]:data-[te-select-option-disabled]:text-gray-400 data-[te-select-selected]:data-[te-select-option-disabled]:bg-transparent data-[te-select-option-selected]:bg-black/[0.02] data-[te-select-option-disabled]:text-gray-400 data-[te-select-option-disabled]:cursor-default group-data-[te-select-option-group-ref]/opt:pl-7 dark:text-gray-200 dark:hover:[&:not([data-te-select-option-disabled])]:bg-white/30 dark:data-[te-input-state-active]:bg-white/30 dark:data-[te-select-option-selected]:data-[te-input-state-active]:bg-white/30 dark:data-[te-select-option-disabled]:text-gray-400 dark:data-[te-input-multiple-active]:bg-white/30 text-xs"
                        data-te-class-form-check-input="relative float-left mt-[3px] h-4 w-4 cursor-pointer appearance-none rounded-sm border border-gray-300 bg-white bg-contain bg-center bg-no-repeat align-top transition duration-200 motion-reduce:transition-none checked:border-blue-600 checked:bg-blue-600 checked:after:absolute checked:after:ml-[5px] checked:after:mt-px checked:after:block checked:after:h-[9px] checked:after:w-[5px] checked:after:rotate-45 checked:after:border-2 checked:after:border-t-0 checked:after:border-l-0 checked:after:border-solid checked:after:border-white checked:after:bg-transparent checked:after:content-[''] focus:outline-none group-data-[te-select-option-text-ref]:mr-2.5 dark:bg-zinc-700 dark:checked:bg-blue-500"
                >
                    <option value="1">One</option>
                    <option value="2">Two</option>
                    <option value="3">Three Three Three Three</option>
                    <option value="4">Four</option>
                    <option value="5">Five</option>
                </select>

                <select data-te-select-init multiple data-te-select-placeholder="Otros filtros"
                        data-te-class-select-arrow="absolute right-3 text-[0.8rem] cursor-pointer peer-focus:text-primary peer-data-[te-input-focused]:text-primary group-data-[te-was-validated]/validation:peer-valid:text-green-600 group-data-[te-was-validated]/validation:peer-invalid:text-[rgb(220,76,100)] w-5 h-5 hidden"
                        data-te-class-form-outline="relative bg-white w-40 mr-5 rounded-lg"
                        data-te-class-select-option="leading-loose flex flex-row items-center justify-between w-full pl-1 truncate text-gray-700 bg-transparent select-none cursor-pointer data-[te-input-multiple-active]:bg-black/5 hover:[&:not([data-te-select-option-disabled])]:bg-black/5 data-[te-input-state-active]:bg-black/5 data-[te-select-option-selected]:data-[te-input-state-active]:bg-black/5 data-[te-select-selected]:data-[te-select-option-disabled]:cursor-default data-[te-select-selected]:data-[te-select-option-disabled]:text-gray-400 data-[te-select-selected]:data-[te-select-option-disabled]:bg-transparent data-[te-select-option-selected]:bg-black/[0.02] data-[te-select-option-disabled]:text-gray-400 data-[te-select-option-disabled]:cursor-default group-data-[te-select-option-group-ref]/opt:pl-7 dark:text-gray-200 dark:hover:[&:not([data-te-select-option-disabled])]:bg-white/30 dark:data-[te-input-state-active]:bg-white/30 dark:data-[te-select-option-selected]:data-[te-input-state-active]:bg-white/30 dark:data-[te-select-option-disabled]:text-gray-400 dark:data-[te-input-multiple-active]:bg-white/30 text-xs"
                        data-te-class-form-check-input="relative float-left mt-[3px] h-4 w-4 cursor-pointer appearance-none rounded-sm border border-gray-300 bg-white bg-contain bg-center bg-no-repeat align-top transition duration-200 motion-reduce:transition-none checked:border-blue-600 checked:bg-blue-600 checked:after:absolute checked:after:ml-[5px] checked:after:mt-px checked:after:block checked:after:h-[9px] checked:after:w-[5px] checked:after:rotate-45 checked:after:border-2 checked:after:border-t-0 checked:after:border-l-0 checked:after:border-solid checked:after:border-white checked:after:bg-transparent checked:after:content-[''] focus:outline-none group-data-[te-select-option-text-ref]:mr-2.5 dark:bg-zinc-700 dark:checked:bg-blue-500"
                >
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
                </select>
            </div>
            <button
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
                <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
                    <table class="w-full text-sm text-center text-gray-500 dark:text-gray-400 table-fixed">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-300 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th scope="col" class="px-6 py-3">
                                Nombre Comercial
                            </th>
                            <th scope="col" class="px-6 py-3 w-96">
                                Descripción
                            </th>
                            <th scope="col" class="px-6 py-3">
                                Industría
                            </th>
                            <th scope="col" class="px-6 py-3 text-left w-52">
                                Segmento
                            </th>
                            <th scope="col" class="px-6 py-3 text-left w-56">
                                Ubicaciones
                            </th>
                            <th scope="col" class="px-6 py-3">
                                Cobertura
                            </th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                            <th scope="row"
                                class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">Gorilla
                                Logic
                            </th>
                            <td class="px-6 py-4">Founded in 2002, Gorilla Logic delivers world-class software
                                development and consulting services for enterprise-scale mobile, Web, and cloud
                                applications.
                            </td>
                            <td class="px-6 py-4">Servicios de software</td>
                            <td class="px-6 py-4 text-left">
                                <ul class="list-disc">
                                    <li>Big Data</li>
                                    <li>Outsourcing</li>
                                    <li>Software</li>
                                    <li>Software Engineering</li>
                                    <li>Web Development</li>
                                </ul>
                            </td>
                            <td class="px-6 py-4 text-left">
                                <ul class="list-disc text-left">
                                    <li>Broomfield (United States)</li>
                                    <li>Medellín (Colombia)</li>
                                    <li>San José (Costa Rica)</li>
                                    <li>Guadalajara (Mexico)</li>
                                </ul>
                            </td>
                            <td>América</td>
                        </tr>
                        <tr class="border-b bg-gray-50 dark:bg-gray-800 dark:border-gray-700">
                            <th scope="row"
                                class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">Gorilla
                                Logic
                            </th>
                            <td class="px-6 py-4">Founded in 2002, Gorilla Logic delivers world-class software
                                development and consulting services for enterprise-scale mobile, Web, and cloud
                                applications.
                            </td>
                            <td class="px-6 py-4">Servicios de software</td>
                            <td class="px-6 py-4 text-left">
                                <ul class="list-disc">
                                    <li>Big Data</li>
                                    <li>Outsourcing</li>
                                    <li>Software</li>
                                    <li>Software Engineering</li>
                                    <li>Web Development</li>
                                </ul>
                            </td>
                            <td class="px-6 py-4 text-left">
                                <ul class="list-disc text-left">
                                    <li>Broomfield (United States)</li>
                                    <li>Medellín (Colombia)</li>
                                    <li>San José (Costa Rica)</li>
                                    <li>Guadalajara (Mexico)</li>
                                </ul>
                            </td>
                            <td>América</td>
                        </tr>
                        <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                            <th scope="row"
                                class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">Gorilla
                                Logic
                            </th>
                            <td class="px-6 py-4">Founded in 2002, Gorilla Logic delivers world-class software
                                development and consulting services for enterprise-scale mobile, Web, and cloud
                                applications.
                            </td>
                            <td class="px-6 py-4">Servicios de software</td>
                            <td class="px-6 py-4 text-left">
                                <ul class="list-disc">
                                    <li>Big Data</li>
                                    <li>Outsourcing</li>
                                    <li>Software</li>
                                    <li>Software Engineering</li>
                                    <li>Web Development</li>
                                </ul>
                            </td>
                            <td class="px-6 py-4 text-left">
                                <ul class="list-disc text-left">
                                    <li>Broomfield (United States)</li>
                                    <li>Medellín (Colombia)</li>
                                    <li>San José (Costa Rica)</li>
                                    <li>Guadalajara (Mexico)</li>
                                </ul>
                            </td>
                            <td>América</td>
                        </tr>
                        <tr class="border-b bg-gray-50 dark:bg-gray-800 dark:border-gray-700">
                            <th scope="row"
                                class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">Gorilla
                                Logic
                            </th>
                            <td class="px-6 py-4">Founded in 2002, Gorilla Logic delivers world-class software
                                development and consulting services for enterprise-scale mobile, Web, and cloud
                                applications.
                            </td>
                            <td class="px-6 py-4">Servicios de software</td>
                            <td class="px-6 py-4 text-left">
                                <ul class="list-disc">
                                    <li>Big Data</li>
                                    <li>Outsourcing</li>
                                    <li>Software</li>
                                    <li>Software Engineering</li>
                                    <li>Web Development</li>
                                </ul>
                            </td>
                            <td class="px-6 py-4 text-left">
                                <ul class="list-disc text-left">
                                    <li>Broomfield (United States)</li>
                                    <li>Medellín (Colombia)</li>
                                    <li>San José (Costa Rica)</li>
                                    <li>Guadalajara (Mexico)</li>
                                </ul>
                            </td>
                            <td>América</td>
                        </tr>
                        <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                            <th scope="row"
                                class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">Gorilla
                                Logic
                            </th>
                            <td class="px-6 py-4">Founded in 2002, Gorilla Logic delivers world-class software
                                development and consulting services for enterprise-scale mobile, Web, and cloud
                                applications.
                            </td>
                            <td class="px-6 py-4">Servicios de software</td>
                            <td class="px-6 py-4 text-left">
                                <ul class="list-disc">
                                    <li>Big Data</li>
                                    <li>Outsourcing</li>
                                    <li>Software</li>
                                    <li>Software Engineering</li>
                                    <li>Web Development</li>
                                </ul>
                            </td>
                            <td class="px-6 py-4 text-left">
                                <ul class="list-disc text-left">
                                    <li>Broomfield (United States)</li>
                                    <li>Medellín (Colombia)</li>
                                    <li>San José (Costa Rica)</li>
                                    <li>Guadalajara (Mexico)</li>
                                </ul>
                            </td>
                            <td>América</td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>

<footer class="bg-white dark:bg-gray-900">
    <div class="mx-auto w-full max-w-screen-xl p-4 py-6 lg:py-8">
        <div class="sm:flex sm:items-center sm:justify-between">
          <span class="text-sm text-gray-500 sm:text-center dark:text-gray-400">© 2023 <a href="https://bops.com/"
                                                                                          class="hover:underline">Bops™</a>. All Rights Reserved.
          </span>
            <div class="flex mt-4 space-x-5 sm:justify-center sm:mt-0">
                <a href="#" class="text-gray-500 hover:text-gray-900 dark:hover:text-white">
                    <svg class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                         viewBox="0 0 8 19">
                        <path fill-rule="evenodd"
                              d="M6.135 3H8V0H6.135a4.147 4.147 0 0 0-4.142 4.142V6H0v3h2v9.938h3V9h2.021l.592-3H5V3.591A.6.6 0 0 1 5.592 3h.543Z"
                              clip-rule="evenodd"/>
                    </svg>
                    <span class="sr-only">Facebook page</span>
                </a>
                <a href="#" class="text-gray-500 hover:text-gray-900 dark:hover:text-white">
                    <svg class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                         viewBox="0 0 21 16">
                        <path
                            d="M16.942 1.556a16.3 16.3 0 0 0-4.126-1.3 12.04 12.04 0 0 0-.529 1.1 15.175 15.175 0 0 0-4.573 0 11.585 11.585 0 0 0-.535-1.1 16.274 16.274 0 0 0-4.129 1.3A17.392 17.392 0 0 0 .182 13.218a15.785 15.785 0 0 0 4.963 2.521c.41-.564.773-1.16 1.084-1.785a10.63 10.63 0 0 1-1.706-.83c.143-.106.283-.217.418-.33a11.664 11.664 0 0 0 10.118 0c.137.113.277.224.418.33-.544.328-1.116.606-1.71.832a12.52 12.52 0 0 0 1.084 1.785 16.46 16.46 0 0 0 5.064-2.595 17.286 17.286 0 0 0-2.973-11.59ZM6.678 10.813a1.941 1.941 0 0 1-1.8-2.045 1.93 1.93 0 0 1 1.8-2.047 1.919 1.919 0 0 1 1.8 2.047 1.93 1.93 0 0 1-1.8 2.045Zm6.644 0a1.94 1.94 0 0 1-1.8-2.045 1.93 1.93 0 0 1 1.8-2.047 1.918 1.918 0 0 1 1.8 2.047 1.93 1.93 0 0 1-1.8 2.045Z"/>
                    </svg>
                    <span class="sr-only">Discord community</span>
                </a>
                <a href="#" class="text-gray-500 hover:text-gray-900 dark:hover:text-white">
                    <svg class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                         viewBox="0 0 20 17">
                        <path fill-rule="evenodd"
                              d="M20 1.892a8.178 8.178 0 0 1-2.355.635 4.074 4.074 0 0 0 1.8-2.235 8.344 8.344 0 0 1-2.605.98A4.13 4.13 0 0 0 13.85 0a4.068 4.068 0 0 0-4.1 4.038 4 4 0 0 0 .105.919A11.705 11.705 0 0 1 1.4.734a4.006 4.006 0 0 0 1.268 5.392 4.165 4.165 0 0 1-1.859-.5v.05A4.057 4.057 0 0 0 4.1 9.635a4.19 4.19 0 0 1-1.856.07 4.108 4.108 0 0 0 3.831 2.807A8.36 8.36 0 0 1 0 14.184 11.732 11.732 0 0 0 6.291 16 11.502 11.502 0 0 0 17.964 4.5c0-.177 0-.35-.012-.523A8.143 8.143 0 0 0 20 1.892Z"
                              clip-rule="evenodd"/>
                    </svg>
                    <span class="sr-only">Twitter page</span>
                </a>
                <a href="#" class="text-gray-500 hover:text-gray-900 dark:hover:text-white">
                    <svg class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                         viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                              d="M10 .333A9.911 9.911 0 0 0 6.866 19.65c.5.092.678-.215.678-.477 0-.237-.01-1.017-.014-1.845-2.757.6-3.338-1.169-3.338-1.169a2.627 2.627 0 0 0-1.1-1.451c-.9-.615.07-.6.07-.6a2.084 2.084 0 0 1 1.518 1.021 2.11 2.11 0 0 0 2.884.823c.044-.503.268-.973.63-1.325-2.2-.25-4.516-1.1-4.516-4.9A3.832 3.832 0 0 1 4.7 7.068a3.56 3.56 0 0 1 .095-2.623s.832-.266 2.726 1.016a9.409 9.409 0 0 1 4.962 0c1.89-1.282 2.717-1.016 2.717-1.016.366.83.402 1.768.1 2.623a3.827 3.827 0 0 1 1.02 2.659c0 3.807-2.319 4.644-4.525 4.889a2.366 2.366 0 0 1 .673 1.834c0 1.326-.012 2.394-.012 2.72 0 .263.18.572.681.475A9.911 9.911 0 0 0 10 .333Z"
                              clip-rule="evenodd"/>
                    </svg>
                    <span class="sr-only">GitHub account</span>
                </a>
                <a href="#" class="text-gray-500 hover:text-gray-900 dark:hover:text-white">
                    <svg class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                         viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                              d="M10 0a10 10 0 1 0 10 10A10.009 10.009 0 0 0 10 0Zm6.613 4.614a8.523 8.523 0 0 1 1.93 5.32 20.094 20.094 0 0 0-5.949-.274c-.059-.149-.122-.292-.184-.441a23.879 23.879 0 0 0-.566-1.239 11.41 11.41 0 0 0 4.769-3.366ZM8 1.707a8.821 8.821 0 0 1 2-.238 8.5 8.5 0 0 1 5.664 2.152 9.608 9.608 0 0 1-4.476 3.087A45.758 45.758 0 0 0 8 1.707ZM1.642 8.262a8.57 8.57 0 0 1 4.73-5.981A53.998 53.998 0 0 1 9.54 7.222a32.078 32.078 0 0 1-7.9 1.04h.002Zm2.01 7.46a8.51 8.51 0 0 1-2.2-5.707v-.262a31.64 31.64 0 0 0 8.777-1.219c.243.477.477.964.692 1.449-.114.032-.227.067-.336.1a13.569 13.569 0 0 0-6.942 5.636l.009.003ZM10 18.556a8.508 8.508 0 0 1-5.243-1.8 11.717 11.717 0 0 1 6.7-5.332.509.509 0 0 1 .055-.02 35.65 35.65 0 0 1 1.819 6.476 8.476 8.476 0 0 1-3.331.676Zm4.772-1.462A37.232 37.232 0 0 0 13.113 11a12.513 12.513 0 0 1 5.321.364 8.56 8.56 0 0 1-3.66 5.73h-.002Z"
                              clip-rule="evenodd"/>
                    </svg>
                    <span class="sr-only">Dribbble account</span>
                </a>
            </div>
        </div>
    </div>
</footer>
</body>
</html>
