<x-guest-layout>
    <div x-data="{ findSuppliers: false, getClients: false, mobileMenu:false }" class="scroll-smooth focus:scroll-auto">
        <div class="max-w-screen-xl mx-auto px-5">
            <header class="flex flex-col lg:flex-row justify-between items-center my-5">
                <div class="flex w-full lg:w-auto items-center justify-between">
                    <a href="/" class="flex justify-center items-center gap-x-1">
                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1"
                             id="Layer_1" x="0px" y="0px" viewBox="0 0 528 528" class="w-7 h-7"
                             enable-background="new 0 0 528 528" xml:space="preserve">
                        <path fill="#000000" opacity="1.000000" stroke="none"
                              d=" M50.396561,281.491577   C38.214893,260.471252 30.681597,238.194794 27.319902,214.563751   C24.942156,197.849380 25.377069,181.117081 27.420168,164.318085   C31.233658,132.962372 42.666504,104.662247 61.622284,79.668503   C90.132111,42.077454 127.470871,18.156290 174.242035,9.596697   C215.748001,2.000689 256.068756,6.429364 292.934509,26.701269   C342.314514,53.854557 376.134644,94.446877 387.742371,150.842300   C399.119781,206.118866 387.630157,256.537292 352.940094,301.330719   C348.154663,307.509857 342.689850,313.159088 337.672211,319.164459   C336.131012,321.009094 334.311462,322.910767 334.679871,325.783813   C335.137848,326.055481 335.612549,326.578552 335.948730,326.501007   C343.949280,324.656403 348.907806,329.263397 354.087433,334.344025   C403.093231,382.413055 451.797638,430.781128 499.668060,479.984070   C500.713135,481.058197 501.641602,482.247345 502.704193,483.302521   C504.998383,485.580597 505.104340,487.579010 502.779663,490.135376   C492.781586,501.129944 481.699188,510.974304 470.730072,520.949951   C467.560516,523.832397 465.227966,523.195923 462.234467,520.418213   C433.400726,493.662567 405.868103,465.583282 377.988220,437.858429   C356.247253,416.238281 334.764618,394.355469 312.822021,372.943115   C307.645782,367.891968 304.718353,362.881805 305.584045,355.549347   C305.951569,352.436127 306.564575,348.883820 303.862305,345.629944   C296.732849,349.132874 289.671417,352.774017 282.468781,356.110504   C256.055817,368.345703 228.309601,371.926147 199.314163,370.817871   C177.971100,370.002106 157.740875,365.817780 138.207840,357.816162   C108.075737,345.472656 83.297043,326.044434 63.649139,300.070892   C59.130798,294.097870 54.154629,288.455475 50.396561,281.491577  M273.224823,203.542480   C269.298492,214.223587 261.456757,222.593826 255.331024,232.546722   C261.923401,235.468842 268.072906,237.286285 274.392273,238.777679   C296.577881,244.013504 315.798309,254.855759 332.419495,270.322113   C335.203430,272.912628 337.208740,272.906494 339.359833,270.009338   C340.349518,268.676392 341.225891,267.249542 342.054535,265.808258   C360.661957,233.443069 366.249420,198.668091 359.724884,162.198639   C349.645508,105.858833 316.113373,68.223343 264.356018,45.908272   C248.454178,39.052227 231.470627,36.492111 214.309799,35.488113   C206.012451,35.002674 197.343689,34.060974 189.391281,35.813477   C168.929703,40.322689 148.739655,45.931614 130.487549,57.035290   C96.114037,77.946426 72.429543,107.323631 61.068810,145.832336   C54.221779,169.041260 53.497765,193.058075 57.678822,217.002777   C60.528759,233.324249 65.161926,249.092560 74.236992,263.216217   C78.549568,269.927948 79.396454,269.997620 85.698189,264.961151   C101.943672,251.977478 120.271866,243.347260 140.454590,238.390060   C146.144699,236.992477 151.966721,235.591873 157.563141,232.606979   C154.323792,226.289444 149.450882,221.790390 146.144608,216.263168   C130.594910,190.268127 129.023544,162.934280 140.647079,135.385910   C151.659164,109.286713 170.523666,92.097595 200.069763,89.274300   C218.707794,87.493324 235.119690,92.419762 249.753723,104.372437   C279.170929,128.399597 287.020477,169.896469 273.224823,203.542480  M275.818268,269.766510   C273.121216,268.924042 270.445984,268.002167 267.723358,267.252625   C254.725189,263.674194 241.549042,260.999939 228.116989,259.697418   C224.300034,259.327271 222.064774,257.518280 221.476959,253.556808   C220.697845,248.305817 219.916092,243.028854 218.652115,237.881760   C216.136856,227.639084 219.799149,220.880188 228.320908,214.674042   C241.463165,205.102921 248.971008,192.090469 250.207581,175.042801   C251.807068,152.991837 244.575516,135.678665 226.158112,123.755287   C212.545532,114.942528 196.964920,115.849266 184.434341,124.823685   C160.198120,142.181717 154.968079,177.628082 172.326279,201.951889   C177.550537,209.272598 184.358429,214.800095 191.149719,220.437317   C194.011490,222.812729 196.727844,225.330948 196.105286,229.621780   C194.960220,237.513947 193.585968,245.347595 191.749359,253.127762   C190.565704,258.141876 187.638397,260.161957 183.013489,260.176849   C174.091904,260.205536 165.565979,262.481995 156.976639,264.411346   C138.447769,268.573395 120.929855,275.172852 105.535767,286.564423   C96.800812,293.028290 96.728302,295.184418 104.679657,302.022278   C143.442703,335.357056 187.704666,349.471100 238.521774,339.561523   C265.218628,334.355530 288.783813,322.252747 309.615356,304.903168   C317.737427,298.138702 317.471863,295.551056 309.563873,288.276062   C300.030548,279.505859 288.414703,274.562378 275.818268,269.766510  z"/>
                    </svg>
                        <span class="text-3xl font-bold text-slate-800">BOPS<span
                                class="text-base text-gray-500">.com.co</span></span>
                    </a>
                    <div class="block lg:hidden">
                        <button aria-label="Toggle Menu" x-cloak x-on:click="mobileMenu = !mobileMenu">
                            <svg fill="currentColor" class="w-4 h-4 text-gray-800" width="24" height="24"
                                 viewBox="0 0 24 24" xmlns="https://www.w3.org/2000/svg"><title>Toggle Menu</title>
                                <path x-show="mobileMenu" fill-rule="evenodd" clip-rule="evenodd"
                                      d="M18.278 16.864a1 1 0 01-1.414 1.414l-4.829-4.828-4.828 4.828a1 1 0 01-1.414-1.414l4.828-4.829-4.828-4.828a1 1 0 011.414-1.414l4.829 4.828 4.828-4.828a1 1 0 111.414 1.414l-4.828 4.829 4.828 4.828z"></path>
                                <path x-show="!mobileMenu" fill-rule="evenodd"
                                      d="M4 5h16a1 1 0 010 2H4a1 1 0 110-2zm0 6h16a1 1 0 010 2H4a1 1 0 010-2zm0 6h16a1 1 0 010 2H4a1 1 0 010-2z"></path>
                            </svg>
                        </button>
                    </div>
                </div>
                <nav class="lg:hidden w-full lg:w-auto mt-2 lg:flex lg:mt-0" x-cloak x-show="mobileMenu" x-transition>
                    <div class="flex justify-left">
                        <div
                            x-data="{
                                open: false,
                                toggle() {
                                    if (this.open) {
                                        return this.close()
                                    }

                                    this.$refs.button.focus()

                                    this.open = true
                                },
                                close(focusAfter) {
                                    if (! this.open) return

                                    this.open = false

                                    focusAfter && focusAfter.focus()
                                }
                            }"
                            x-on:keydown.escape.prevent.stop="close($refs.button)"
                            x-on:focusin.window="! $refs.panel.contains($event.target) && close()"
                            x-id="['dropdown-button']"
                            class="relative"
                        >
                            <!-- Button -->
                            <button
                                x-ref="button"
                                x-on:click="toggle()"
                                :aria-expanded="open"
                                :aria-controls="$id('dropdown-button')"
                                type="button"
                                class="flex items-center gap-2 bg-white px-5 py-2.5 rounded-md shadow mr-10"
                            >
                                {{ __('Solutions') }}

                                <!-- Heroicon: chevron-down -->
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400"
                                     viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd"
                                          d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                          clip-rule="evenodd"/>
                                </svg>
                            </button>

                            <!-- Panel -->
                            <div
                                x-ref="panel"
                                x-show="open"
                                x-transition.origin.top.left
                                x-on:click.outside="close($refs.button)"
                                :id="$id('dropdown-button')"
                                style="display: none;"
                                class="absolute left-0 mt-2 w-52 rounded-md bg-white shadow-md"
                            >
                                <a href="{{ route('supplier_solutions') }}"
                                   class="flex items-center gap-2 w-full first-of-type:rounded-t-md last-of-type:rounded-b-md px-4 py-2.5 text-left text-sm hover:bg-gray-50 disabled:text-gray-500 cursor-pointer">
                                    {{ __('To Find Suppliers') }}
                                </a>

                                <a href="{{ route('client_solutions') }}"
                                   class="flex items-center gap-2 w-full first-of-type:rounded-t-md last-of-type:rounded-b-md px-4 py-2.5 text-left text-sm hover:bg-gray-50 disabled:text-gray-500 cursor-pointer">
                                    {{ __('To Get Clients') }}
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="lg:hidden flex items-center mt-3 gap-4">
                        <a href="{{ route('login') }}"
                           class="rounded text-center transition focus-visible:ring-2 ring-offset-2 ring-gray-200 w-full px-4 py-2 bg-gray-100 hover:bg-gray-200 border-2 border-transparent">{{ __('Log in') }}</a>
                        <a href="{{ route('register') }}"
                           class="rounded text-center transition focus-visible:ring-2 ring-offset-2 ring-gray-200 w-full px-4 py-2 bg-black text-white hover:bg-gray-800  border-2 border-transparent">{{ __('Sign up') }}</a>
                    </div>
                </nav>
                <div>
                    <div class="hidden lg:flex items-center gap-4">
                        <div class="flex justify-center">
                            <div
                                x-data="{
                                open: false,
                                toggle() {
                                    if (this.open) {
                                        return this.close()
                                    }

                                    this.$refs.button.focus()

                                    this.open = true
                                },
                                close(focusAfter) {
                                    if (! this.open) return

                                    this.open = false

                                    focusAfter && focusAfter.focus()
                                }
                            }"
                                x-on:keydown.escape.prevent.stop="close($refs.button)"
                                x-on:focusin.window="! $refs.panel.contains($event.target) && close()"
                                x-id="['dropdown-button']"
                                class="relative"
                            >
                                <!-- Button -->
                                <button
                                    x-ref="button"
                                    x-on:click="toggle()"
                                    :aria-expanded="open"
                                    :aria-controls="$id('dropdown-button')"
                                    type="button"
                                    class="flex items-center gap-2 bg-white px-5 py-2.5 rounded-md shadow mr-10"
                                >
                                    {{ __('Solutions') }}

                                    <!-- Heroicon: chevron-down -->
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400"
                                         viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd"
                                              d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                              clip-rule="evenodd"/>
                                    </svg>
                                </button>

                                <!-- Panel -->
                                <div
                                    x-ref="panel"
                                    x-show="open"
                                    x-transition.origin.top.left
                                    x-on:click.outside="close($refs.button)"
                                    :id="$id('dropdown-button')"
                                    style="display: none;"
                                    class="absolute left-0 mt-2 w-52 rounded-md bg-white shadow-md"
                                >
                                    <a href="{{ route('supplier_solutions') }}"
                                       class="flex items-center gap-2 w-full first-of-type:rounded-t-md last-of-type:rounded-b-md px-4 py-2.5 text-left text-sm hover:bg-gray-50 disabled:text-gray-500 cursor-pointer">
                                        {{ __('To Find Suppliers') }}
                                    </a>

                                    <a href="{{ route('client_solutions') }}"
                                       class="flex items-center gap-2 w-full first-of-type:rounded-t-md last-of-type:rounded-b-md px-4 py-2.5 text-left text-sm hover:bg-gray-50 disabled:text-gray-500 cursor-pointer">
                                        {{ __('To Get Clients') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                        <a href="{{ route('login') }}">{{ __('Log in') }}</a>
                        <a href="{{ route('register') }}"
                           class="rounded text-center transition focus-visible:ring-2 ring-offset-2 ring-gray-200 px-4 py-2 bg-black text-white hover:bg-gray-800  border-2 border-transparent">{{ __('Sign up') }}</a>
                    </div>
                </div>
            </header>
        </div>
        <div class="max-w-screen-xl mx-auto px-5">
            <main class="pt-16 pb-8 md:pt-12 md:pb-24">
                <div class="flex flex-col justify-center items-center gap-y-4">
                    <h1 class="text-3xl lg:text-4xl xl:text-5xl font-bold lg:tracking-tight xl:tracking-tighter text-center">
                        {{ __('Connect with the suppliers your company needs') }}
                    </h1>
                    <div class="flex justify-between space-x-10 mt-10">
                        <div class="flex flex-col items-center">
                            <ol class="list-decimal text-lg space-y-3 pl-5 sm:pl-0">
                                <li class="hover:text-blue-600 hover:underline font-medium cursor-pointer">{{ __('Explore the BOPS community supplier base') }}</li>
                                <li class="hover:text-blue-600 hover:underline font-medium cursor-pointer">{{ __('Post supplier searches and receive suggestions for qualified suppliers') }}</li>
                                <li class="hover:text-blue-600 hover:underline font-medium cursor-pointer">{{ __('Access detailed profiles and supplier reviews') }}</li>
                                <li class="hover:text-blue-600 hover:underline font-medium cursor-pointer">{{ __('Connect with suppliers and buyers via internal messaging') }}</li>
                            </ol>
                            <div class="flex justify-center mt-12">
                                <x-button class="!text-xl" x-on:click="location.href='{{ route('register') }}'">{{ __('Start searching for suppliers') }}</x-button>
                            </div>
                        </div>
                        <div class="hidden md:block"><img src="https://picsum.photos/500/300" alt="" /></div>
                    </div>
                </div>
            </main>
        </div>
    </div>
    <footer class="my-20">
        <p class="text-center text-sm text-slate-500">Copyright © 2024 BOPS. All rights reserved.</p>
    </footer>
</x-guest-layout>
