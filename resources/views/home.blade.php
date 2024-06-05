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
                                <a x-on:click="
                                        findSuppliers=true;
                                        getClients=false;
                                        $nextTick(() => {
                                            setTimeout(() => { $refs.findSuppliers.scrollIntoView({ behavior: 'smooth' }) }, 100)
                                        })"
                                   class="flex items-center gap-2 w-full first-of-type:rounded-t-md last-of-type:rounded-b-md px-4 py-2.5 text-left text-sm hover:bg-gray-50 disabled:text-gray-500 cursor-pointer">
                                    {{ __('To Find Suppliers') }}
                                </a>

                                <a x-on:click="
                                        findSuppliers=false;
                                        getClients=true;
                                        $nextTick(() => {
                                            setTimeout(() => { $refs.getClients.scrollIntoView({ behavior: 'smooth' }) }, 100)
                                        })"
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
                                    <a x-on:click="
                                        findSuppliers=true;
                                        getClients=false;
                                        $nextTick(() => {
                                            setTimeout(() => { $refs.findSuppliers.scrollIntoView({ behavior: 'smooth' }) }, 100)
                                        })"
                                       class="flex items-center gap-2 w-full first-of-type:rounded-t-md last-of-type:rounded-b-md px-4 py-2.5 text-left text-sm hover:bg-gray-50 disabled:text-gray-500 cursor-pointer">
                                        {{ __('To Find Suppliers') }}
                                    </a>

                                    <a x-on:click="
                                        findSuppliers=false;
                                        getClients=true;
                                        $nextTick(() => {
                                            setTimeout(() => { $refs.getClients.scrollIntoView({ behavior: 'smooth' }) }, 100)
                                        })"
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
                    <h1 class="text-4xl lg:text-5xl xl:text-6xl font-bold lg:tracking-tight xl:tracking-tighter text-center">
                        {{ __('The platform designed to simplify the way businesses do business') }}
                    </h1>
                    <div class="flex flex-col justify-center items-center">
                        <p class="text-lg mt-4 text-slate-600 max-w-xl">
                            {{ __('What would you like to do with BOPS?') }}
                        </p>
                        <div class="mt-6 flex flex-col sm:flex-row gap-3">
                            <button type="button"
                                    x-on:click="findSuppliers = true; getClients = false;
                                    $nextTick(() => {
                                        setTimeout(() => { $refs.findSuppliers.scrollIntoView({ behavior: 'smooth' }) }, 100)
                                    })"
                                    class="rounded text-center transition focus-visible:ring-2 ring-offset-2 ring-gray-200 px-5 py-2.5 bg-black text-white hover:bg-gray-800  border-2 border-transparent flex gap-1 items-center justify-center">
                                <svg fill="#ffffff" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                                     stroke="#ffffff"
                                     class="text-white w-6 h-6">
                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                    <g id="SVGRepo_iconCarrier">
                                        <path
                                            d="M10.035,18.069a7.981,7.981,0,0,0,3.938-1.035l3.332,3.332a2.164,2.164,0,0,0,3.061-3.061l-3.332-3.332A8.032,8.032,0,0,0,4.354,4.354a8.034,8.034,0,0,0,5.681,13.715ZM5.768,5.768A6.033,6.033,0,1,1,4,10.035,5.989,5.989,0,0,1,5.768,5.768Z"></path>
                                    </g>
                                </svg>
                                {{ __('Find suppliers') }}
                            </button>
                            <button type="button"
                                    x-on:click="getClients=true; findSuppliers=false;
                                        $nextTick(() => {
                                            setTimeout(() => { $refs.getClients.scrollIntoView({ behavior: 'smooth' }) }, 100)
                                        })"
                                    class="rounded text-center transition focus-visible:ring-2 ring-offset-2 ring-gray-200 px-5 py-2.5 bg-white border-2 border-black hover:bg-gray-100 text-black  flex gap-1 items-center justify-center">
                                <svg fill="#000000" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg"
                                     xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="924 578 200 200"
                                     enable-background="new 924 578 200 200" xml:space="preserve"
                                     class="text-black w-6 h-6">
                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                    <g id="SVGRepo_iconCarrier">
                                        <g>
                                            <g>
                                                <path
                                                    d="M984.585,638.942c0,13.999-9.609,25.348-21.462,25.348c-11.852,0-21.459-11.349-21.459-25.348 c0-13.998,9.607-25.346,21.459-25.346C974.976,613.596,984.585,624.944,984.585,638.942z"></path>
                                                <path
                                                    d="M987.585,683.641c1.55-0.945,3.265-1.561,5.041-1.855c-3.606-5.088-6.161-10.546-7.637-17.078 c-0.404-2.387-3.672-2.667-6.102-0.687c-4.546,3.706-9.849,6.186-15.765,6.186c-6.03,0-11.577-2.399-16.024-6.414 c-1.419-1.282-3.51-1.476-5.143-0.479c-8.443,5.158-14.834,13.344-17.622,23.067c-0.749,2.605-0.223,5.42,1.411,7.588 c1.636,2.166,4.192,3.443,6.906,3.443h38.668C975.947,692.072,981.41,687.41,987.585,683.641z"></path>
                                            </g>
                                            <g>
                                                <path
                                                    d="M1063.416,638.942c0,13.999,9.608,25.348,21.461,25.348c11.854,0,21.46-11.349,21.46-25.348 c0-13.998-9.606-25.346-21.46-25.346C1073.024,613.596,1063.416,624.944,1063.416,638.942z"></path>
                                                <path
                                                    d="M1060.415,683.641c-1.55-0.945-3.266-1.561-5.041-1.855c3.606-5.088,6.161-10.546,7.637-17.078 c0.405-2.387,3.673-2.667,6.103-0.687c4.546,3.706,9.848,6.186,15.764,6.186c6.029,0,11.577-2.399,16.025-6.414 c1.419-1.282,3.509-1.476,5.142-0.479c8.444,5.158,14.836,13.344,17.622,23.067c0.748,2.605,0.223,5.42-1.41,7.588 c-1.637,2.166-4.192,3.443-6.905,3.443h-38.67C1072.053,692.072,1066.591,687.41,1060.415,683.641z"></path>
                                            </g>
                                            <g>
                                                <path
                                                    d="M1082.475,725.451c-4.198-14.654-13.72-27.045-26.326-34.992c-2.487-1.566-5.715-1.313-7.921,0.631 c-6.766,5.959-15.138,9.506-24.228,9.506c-9.269,0-17.791-3.686-24.626-9.855c-2.182-1.971-5.393-2.268-7.902-0.734 c-12.977,7.924-22.799,20.504-27.082,35.445c-1.151,4.008-0.344,8.328,2.166,11.662c2.516,3.33,6.443,5.291,10.615,5.291h92.523 c4.173,0,8.103-1.955,10.618-5.291C1082.823,733.779,1083.626,729.463,1082.475,725.451z"></path>
                                                <path
                                                    d="M1056.981,652.547c0,21.513-14.766,38.955-32.981,38.955c-18.214,0-32.979-17.442-32.979-38.955 c0-21.515,14.765-38.951,32.979-38.951C1042.216,613.596,1056.981,631.033,1056.981,652.547z"></path>
                                            </g>
                                        </g>
                                    </g>
                                </svg>
                                {{ __('Get clients') }}
                            </button>
                        </div>
                    </div>
                </div>
            </main>
            <div x-cloak x-ref="findSuppliers" x-show="findSuppliers == true" x-transition class="mb-10">
                <div class="mt-16 md:mt-0">
                    <h2 class="text-4xl lg:text-5xl font-bold lg:tracking-tight">{{ __('Find suppliers') }}</h2>
                    <p class="text-lg mt-4 text-slate-600">
                        {{ __('Find the suppliers you need to take your business to the next level with BOPS') }}
                    </p>
                </div>
                <div class="grid sm:grid-cols-2 md:grid-cols-2 mt-12 gap-10">
                    <div class="flex gap-4 items-start">
                        <div class="mt-1 bg-black rounded-full  p-2 w-8 h-8 shrink-0">
                            <svg width="1em" height="1em" viewBox="0 0 24 24" class="text-white"
                                 data-icon="bx:bxs-data">
                                <symbol id="ai:bx:bxs-data">
                                    <path
                                        d="M20 6c0-2.168-3.663-4-8-4S4 3.832 4 6v2c0 2.168 3.663 4 8 4s8-1.832 8-4V6zm-8 13c-4.337 0-8-1.832-8-4v3c0 2.168 3.663 4 8 4s8-1.832 8-4v-3c0 2.168-3.663 4-8 4z"
                                        fill="currentColor"/>
                                    <path
                                        d="M20 10c0 2.168-3.663 4-8 4s-8-1.832-8-4v3c0 2.168 3.663 4 8 4s8-1.832 8-4v-3z"
                                        fill="currentColor"/>
                                </symbol>
                                <use xlink:href="#ai:bx:bxs-data"></use>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-lg">{{ __('Supplier database') }}</h3>
                            <p class="text-slate-500 mt-2 leading-relaxed">{{ __('Access our growing supplier base, which you can explore using keywords and filters such as sales categories, location, years on the market, and more.') }}</p>
                        </div>
                    </div>
                    <div class="flex gap-4 items-start">
                        <div class="mt-1 bg-black rounded-full  p-2 w-8 h-8 shrink-0">
                            <svg fill="#ffffff" viewBox="0 0 32 32" id="icon" xmlns="http://www.w3.org/2000/svg"
                                 stroke="#ffffff">
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g id="SVGRepo_iconCarrier">
                                    <title>request-quote</title>
                                    <path d="M22,22v6H6V4H16V2H6A2,2,0,0,0,4,4V28a2,2,0,0,0,2,2H22a2,2,0,0,0,2-2V22Z"
                                          transform="translate(0)"></path>
                                    <path
                                        d="M29.54,5.76l-3.3-3.3a1.6,1.6,0,0,0-2.24,0l-14,14V22h5.53l14-14a1.6,1.6,0,0,0,0-2.24ZM14.7,20H12V17.3l9.44-9.45,2.71,2.71ZM25.56,9.15,22.85,6.44l2.27-2.27,2.71,2.71Z"
                                        transform="translate(0)"></path>
                                </g>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-lg">{{ __('Supplier request') }}</h3>
                            <p class="text-slate-500 mt-2 leading-relaxed">{{ __('Publish supplier searches to receive suggestions from purchasing professionals who are part of the BOPS community. Additionally, suppliers that may match your search can apply to cover your requirement.') }}</p>
                        </div>
                    </div>
                    <div class="flex gap-4 items-start">
                        <div class="mt-1 bg-black rounded-full pt-1 pl-1 w-8 h-8 shrink-0">
                            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#ffffff"
                                 class="w-6 h-6"
                            >
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g id="SVGRepo_iconCarrier">
                                    <path
                                        d="M11.245 4.174C11.4765 3.50808 11.5922 3.17513 11.7634 3.08285C11.9115 3.00298 12.0898 3.00298 12.238 3.08285C12.4091 3.17513 12.5248 3.50808 12.7563 4.174L14.2866 8.57639C14.3525 8.76592 14.3854 8.86068 14.4448 8.93125C14.4972 8.99359 14.5641 9.04218 14.6396 9.07278C14.725 9.10743 14.8253 9.10947 15.0259 9.11356L19.6857 9.20852C20.3906 9.22288 20.743 9.23007 20.8837 9.36432C21.0054 9.48051 21.0605 9.65014 21.0303 9.81569C20.9955 10.007 20.7146 10.2199 20.1528 10.6459L16.4387 13.4616C16.2788 13.5829 16.1989 13.6435 16.1501 13.7217C16.107 13.7909 16.0815 13.8695 16.0757 13.9507C16.0692 14.0427 16.0982 14.1387 16.1563 14.3308L17.506 18.7919C17.7101 19.4667 17.8122 19.8041 17.728 19.9793C17.6551 20.131 17.5108 20.2358 17.344 20.2583C17.1513 20.2842 16.862 20.0829 16.2833 19.6802L12.4576 17.0181C12.2929 16.9035 12.2106 16.8462 12.1211 16.8239C12.042 16.8043 11.9593 16.8043 11.8803 16.8239C11.7908 16.8462 11.7084 16.9035 11.5437 17.0181L7.71805 19.6802C7.13937 20.0829 6.85003 20.2842 6.65733 20.2583C6.49056 20.2358 6.34626 20.131 6.27337 19.9793C6.18915 19.8041 6.29123 19.4667 6.49538 18.7919L7.84503 14.3308C7.90313 14.1387 7.93218 14.0427 7.92564 13.9507C7.91986 13.8695 7.89432 13.7909 7.85123 13.7217C7.80246 13.6435 7.72251 13.5829 7.56262 13.4616L3.84858 10.6459C3.28678 10.2199 3.00588 10.007 2.97101 9.81569C2.94082 9.65014 2.99594 9.48051 3.11767 9.36432C3.25831 9.23007 3.61074 9.22289 4.31559 9.20852L8.9754 9.11356C9.176 9.10947 9.27631 9.10743 9.36177 9.07278C9.43726 9.04218 9.50414 8.99359 9.55657 8.93125C9.61593 8.86068 9.64887 8.76592 9.71475 8.57639L11.245 4.174Z"
                                        stroke="#ffffff" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round"></path>
                                </g>
                            </svg>
                        </div>
                        <div><h3 class="font-semibold text-lg">{{ __('Supplier profiles') }}</h3>
                            <p class="text-slate-500 mt-2 leading-relaxed">{{ __('Learn about the suppliers\' detailed profiles, as well as the reviews and ratings they have received from various purchasing professionals.') }}</p>
                        </div>
                    </div>
                    <div class="flex gap-4 items-start">
                        <div class="mt-1 bg-black rounded-full  p-2 w-8 h-8 shrink-0">
                            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#ffffff">
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g id="SVGRepo_iconCarrier">
                                    <path
                                        d="M13.0867 21.3877L13.7321 21.7697L13.0867 21.3877ZM13.6288 20.4718L12.9833 20.0898L13.6288 20.4718ZM10.3712 20.4718L9.72579 20.8539H9.72579L10.3712 20.4718ZM10.9133 21.3877L11.5587 21.0057L10.9133 21.3877ZM2.3806 15.9134L3.07351 15.6264V15.6264L2.3806 15.9134ZM7.78958 18.9915L7.77666 19.7413L7.78958 18.9915ZM5.08658 18.6194L4.79957 19.3123H4.79957L5.08658 18.6194ZM21.6194 15.9134L22.3123 16.2004V16.2004L21.6194 15.9134ZM16.2104 18.9915L16.1975 18.2416L16.2104 18.9915ZM18.9134 18.6194L19.2004 19.3123H19.2004L18.9134 18.6194ZM19.6125 2.7368L19.2206 3.37628L19.6125 2.7368ZM21.2632 4.38751L21.9027 3.99563V3.99563L21.2632 4.38751ZM4.38751 2.7368L3.99563 2.09732V2.09732L4.38751 2.7368ZM2.7368 4.38751L2.09732 3.99563H2.09732L2.7368 4.38751ZM9.40279 19.2098L9.77986 18.5615L9.77986 18.5615L9.40279 19.2098ZM13.7321 21.7697L14.2742 20.8539L12.9833 20.0898L12.4412 21.0057L13.7321 21.7697ZM9.72579 20.8539L10.2679 21.7697L11.5587 21.0057L11.0166 20.0898L9.72579 20.8539ZM12.4412 21.0057C12.2485 21.3313 11.7515 21.3313 11.5587 21.0057L10.2679 21.7697C11.0415 23.0767 12.9585 23.0767 13.7321 21.7697L12.4412 21.0057ZM10.5 2.75H13.5V1.25H10.5V2.75ZM21.25 10.5V11.5H22.75V10.5H21.25ZM2.75 11.5V10.5H1.25V11.5H2.75ZM1.25 11.5C1.25 12.6546 1.24959 13.5581 1.29931 14.2868C1.3495 15.0223 1.45323 15.6344 1.68769 16.2004L3.07351 15.6264C2.92737 15.2736 2.84081 14.8438 2.79584 14.1847C2.75041 13.5189 2.75 12.6751 2.75 11.5H1.25ZM7.8025 18.2416C6.54706 18.2199 5.88923 18.1401 5.37359 17.9265L4.79957 19.3123C5.60454 19.6457 6.52138 19.7197 7.77666 19.7413L7.8025 18.2416ZM1.68769 16.2004C2.27128 17.6093 3.39066 18.7287 4.79957 19.3123L5.3736 17.9265C4.33223 17.4951 3.50486 16.6678 3.07351 15.6264L1.68769 16.2004ZM21.25 11.5C21.25 12.6751 21.2496 13.5189 21.2042 14.1847C21.1592 14.8438 21.0726 15.2736 20.9265 15.6264L22.3123 16.2004C22.5468 15.6344 22.6505 15.0223 22.7007 14.2868C22.7504 13.5581 22.75 12.6546 22.75 11.5H21.25ZM16.2233 19.7413C17.4786 19.7197 18.3955 19.6457 19.2004 19.3123L18.6264 17.9265C18.1108 18.1401 17.4529 18.2199 16.1975 18.2416L16.2233 19.7413ZM20.9265 15.6264C20.4951 16.6678 19.6678 17.4951 18.6264 17.9265L19.2004 19.3123C20.6093 18.7287 21.7287 17.6093 22.3123 16.2004L20.9265 15.6264ZM13.5 2.75C15.1512 2.75 16.337 2.75079 17.2619 2.83873C18.1757 2.92561 18.7571 3.09223 19.2206 3.37628L20.0044 2.09732C19.2655 1.64457 18.4274 1.44279 17.4039 1.34547C16.3915 1.24921 15.1222 1.25 13.5 1.25V2.75ZM22.75 10.5C22.75 8.87781 22.7508 7.6085 22.6545 6.59611C22.5572 5.57256 22.3554 4.73445 21.9027 3.99563L20.6237 4.77938C20.9078 5.24291 21.0744 5.82434 21.1613 6.73809C21.2492 7.663 21.25 8.84876 21.25 10.5H22.75ZM19.2206 3.37628C19.7925 3.72672 20.2733 4.20752 20.6237 4.77938L21.9027 3.99563C21.4286 3.22194 20.7781 2.57144 20.0044 2.09732L19.2206 3.37628ZM10.5 1.25C8.87781 1.25 7.6085 1.24921 6.59611 1.34547C5.57256 1.44279 4.73445 1.64457 3.99563 2.09732L4.77938 3.37628C5.24291 3.09223 5.82434 2.92561 6.73809 2.83873C7.663 2.75079 8.84876 2.75 10.5 2.75V1.25ZM2.75 10.5C2.75 8.84876 2.75079 7.663 2.83873 6.73809C2.92561 5.82434 3.09223 5.24291 3.37628 4.77938L2.09732 3.99563C1.64457 4.73445 1.44279 5.57256 1.34547 6.59611C1.24921 7.6085 1.25 8.87781 1.25 10.5H2.75ZM3.99563 2.09732C3.22194 2.57144 2.57144 3.22194 2.09732 3.99563L3.37628 4.77938C3.72672 4.20752 4.20752 3.72672 4.77938 3.37628L3.99563 2.09732ZM11.0166 20.0898C10.8136 19.7468 10.6354 19.4441 10.4621 19.2063C10.2795 18.9559 10.0702 18.7304 9.77986 18.5615L9.02572 19.8582C9.07313 19.8857 9.13772 19.936 9.24985 20.0898C9.37122 20.2564 9.50835 20.4865 9.72579 20.8539L11.0166 20.0898ZM7.77666 19.7413C8.21575 19.7489 8.49387 19.7545 8.70588 19.7779C8.90399 19.7999 8.98078 19.832 9.02572 19.8582L9.77986 18.5615C9.4871 18.3912 9.18246 18.3215 8.87097 18.287C8.57339 18.2541 8.21375 18.2487 7.8025 18.2416L7.77666 19.7413ZM14.2742 20.8539C14.4916 20.4865 14.6287 20.2564 14.7501 20.0898C14.8622 19.936 14.9268 19.8857 14.9742 19.8582L14.2201 18.5615C13.9298 18.7304 13.7204 18.9559 13.5379 19.2063C13.3646 19.4441 13.1864 19.7468 12.9833 20.0898L14.2742 20.8539ZM16.1975 18.2416C15.7862 18.2487 15.4266 18.2541 15.129 18.287C14.8175 18.3215 14.5129 18.3912 14.2201 18.5615L14.9742 19.8582C15.0192 19.832 15.096 19.7999 15.2941 19.7779C15.5061 19.7545 15.7842 19.7489 16.2233 19.7413L16.1975 18.2416Z"
                                        fill="#ffffff"></path>
                                    <path d="M8 9H16" stroke="#ffffff" stroke-width="1.5" stroke-linecap="round"></path>
                                    <path d="M8 12.5H13.5" stroke="#ffffff" stroke-width="1.5"
                                          stroke-linecap="round"></path>
                                </g>
                            </svg>
                        </div>
                        <div><h3 class="font-semibold text-lg">{{ __('Contact suppliers') }}</h3>
                            <p class="text-slate-500 mt-2 leading-relaxed">{{ __('Contact suppliers and purchasing professionals from the BOPS community, through internal messaging tools.') }}</p>
                        </div>
                    </div>
                </div>
                <div class="flex justify-center mt-12">
                    <x-button class="!text-xl">{{ __('Start now') }}</x-button>
                </div>
            </div>
            <div x-cloak x-ref="getClients" x-show="getClients == true" x-transition>
                <div class="mt-16 md:mt-0">
                    <h2 class="text-4xl lg:text-5xl font-bold lg:tracking-tight">{{ __('Get clients') }}</h2>
                    <p class="text-lg mt-4 text-slate-600">
                        {{ __('Attract the best customers for your brand with the help of BOPS') }}
                    </p>
                </div>
                <div class="grid sm:grid-cols-2 md:grid-cols-2 mt-12 gap-10">
                    <div class="flex gap-4 items-start">
                        <div class="mt-1 bg-black rounded-full w-8 h-8 shrink-0">
                            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-8 h-8">
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g id="SVGRepo_iconCarrier">
                                    <path
                                        d="M15 9.94728C14.5 9.3 13.8 8.5 12 8.5C10.2 8.5 9 9.51393 9 9.94728C9 10.3806 9.06786 10.9277 10 11.5C10.7522 11.9618 12.6684 12.0439 13.5 12.5C14.679 13.1467 14.8497 13.8202 14.8497 14.0522C14.8497 14.6837 13.4175 15.4852 12 15.5C10.536 15.5153 9.5 14.7 9 14.0522"
                                        stroke="#ffffff" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round"></path>
                                    <path d="M12 7V17" stroke="#ffffff" stroke-width="1.5" stroke-linecap="round"
                                          stroke-linejoin="round"></path>
                                </g>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-lg">{{ __('Active Sales Opportunities') }}</h3>
                            <p class="text-slate-500 mt-2 leading-relaxed">{{ __('Access and apply to our growing base of active sales opportunities. You can filter this opportunity base by requesting company, purchasing category, coverage and more.') }}</p>
                        </div>
                    </div>
                    <div class="flex gap-4 items-start">
                        <div class="mt-1 bg-black rounded-full pt-1 pl-1 w-8 h-8 shrink-0">
                            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#ffffff"
                                 class="w-6 h-6"
                            >
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g id="SVGRepo_iconCarrier">
                                    <path
                                        d="M11.245 4.174C11.4765 3.50808 11.5922 3.17513 11.7634 3.08285C11.9115 3.00298 12.0898 3.00298 12.238 3.08285C12.4091 3.17513 12.5248 3.50808 12.7563 4.174L14.2866 8.57639C14.3525 8.76592 14.3854 8.86068 14.4448 8.93125C14.4972 8.99359 14.5641 9.04218 14.6396 9.07278C14.725 9.10743 14.8253 9.10947 15.0259 9.11356L19.6857 9.20852C20.3906 9.22288 20.743 9.23007 20.8837 9.36432C21.0054 9.48051 21.0605 9.65014 21.0303 9.81569C20.9955 10.007 20.7146 10.2199 20.1528 10.6459L16.4387 13.4616C16.2788 13.5829 16.1989 13.6435 16.1501 13.7217C16.107 13.7909 16.0815 13.8695 16.0757 13.9507C16.0692 14.0427 16.0982 14.1387 16.1563 14.3308L17.506 18.7919C17.7101 19.4667 17.8122 19.8041 17.728 19.9793C17.6551 20.131 17.5108 20.2358 17.344 20.2583C17.1513 20.2842 16.862 20.0829 16.2833 19.6802L12.4576 17.0181C12.2929 16.9035 12.2106 16.8462 12.1211 16.8239C12.042 16.8043 11.9593 16.8043 11.8803 16.8239C11.7908 16.8462 11.7084 16.9035 11.5437 17.0181L7.71805 19.6802C7.13937 20.0829 6.85003 20.2842 6.65733 20.2583C6.49056 20.2358 6.34626 20.131 6.27337 19.9793C6.18915 19.8041 6.29123 19.4667 6.49538 18.7919L7.84503 14.3308C7.90313 14.1387 7.93218 14.0427 7.92564 13.9507C7.91986 13.8695 7.89432 13.7909 7.85123 13.7217C7.80246 13.6435 7.72251 13.5829 7.56262 13.4616L3.84858 10.6459C3.28678 10.2199 3.00588 10.007 2.97101 9.81569C2.94082 9.65014 2.99594 9.48051 3.11767 9.36432C3.25831 9.23007 3.61074 9.22289 4.31559 9.20852L8.9754 9.11356C9.176 9.10947 9.27631 9.10743 9.36177 9.07278C9.43726 9.04218 9.50414 8.99359 9.55657 8.93125C9.61593 8.86068 9.64887 8.76592 9.71475 8.57639L11.245 4.174Z"
                                        stroke="#ffffff" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round"></path>
                                </g>
                            </svg>
                        </div>
                        <div><h3 class="font-semibold text-lg">{{ __('Company profile') }}</h3>
                            <p class="text-slate-500 mt-2 leading-relaxed">{{ __('Enter a detailed profile of your company so that you can be easily found and contacted by buyers who make use of the supplier base to which they have access in BOPS.') }}</p>
                        </div>
                    </div>
                    <div class="flex gap-4 items-start">
                        <div class="mt-1 bg-black rounded-full pt-1 pl-1 w-8 h-8 shrink-0">
                            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-6 h-6">
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g id="SVGRepo_iconCarrier">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                          d="M6.31317 12.463C6.20006 9.29213 8.60976 6.6252 11.701 6.5C14.7923 6.6252 17.202 9.29213 17.0889 12.463C17.0889 13.78 18.4841 15.063 18.525 16.383C18.525 16.4017 18.525 16.4203 18.525 16.439C18.5552 17.2847 17.9124 17.9959 17.0879 18.029H13.9757C13.9786 18.677 13.7404 19.3018 13.3098 19.776C12.8957 20.2372 12.3123 20.4996 11.701 20.4996C11.0897 20.4996 10.5064 20.2372 10.0923 19.776C9.66161 19.3018 9.42346 18.677 9.42635 18.029H6.31317C5.48869 17.9959 4.84583 17.2847 4.87602 16.439C4.87602 16.4203 4.87602 16.4017 4.87602 16.383C4.91795 15.067 6.31317 13.781 6.31317 12.463Z"
                                          stroke="#ffffff" stroke-width="1.5" stroke-linecap="round"
                                          stroke-linejoin="round"></path>
                                    <path
                                        d="M9.42633 17.279C9.01212 17.279 8.67633 17.6148 8.67633 18.029C8.67633 18.4432 9.01212 18.779 9.42633 18.779V17.279ZM13.9757 18.779C14.3899 18.779 14.7257 18.4432 14.7257 18.029C14.7257 17.6148 14.3899 17.279 13.9757 17.279V18.779ZM12.676 5.25C13.0902 5.25 13.426 4.91421 13.426 4.5C13.426 4.08579 13.0902 3.75 12.676 3.75V5.25ZM10.726 3.75C10.3118 3.75 9.97601 4.08579 9.97601 4.5C9.97601 4.91421 10.3118 5.25 10.726 5.25V3.75ZM9.42633 18.779H13.9757V17.279H9.42633V18.779ZM12.676 3.75H10.726V5.25H12.676V3.75Z"
                                        fill="#ffffff"></path>
                                </g>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-lg">{{ __('Supplier Search Notifications') }}</h3>
                            <p class="text-slate-500 mt-2 leading-relaxed">{{ __('Considering the type of products or services you offer, you will receive notifications of active supplier searches made by buyers, to which you can apply so that the buyer considers you in their quoting and purchasing processes.') }}</p>
                        </div>
                    </div>
                    <div class="flex gap-4 items-start">
                        <div class="mt-1 bg-black rounded-full  p-2 w-8 h-8 shrink-0">
                            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#ffffff">
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g id="SVGRepo_iconCarrier">
                                    <path
                                        d="M13.0867 21.3877L13.7321 21.7697L13.0867 21.3877ZM13.6288 20.4718L12.9833 20.0898L13.6288 20.4718ZM10.3712 20.4718L9.72579 20.8539H9.72579L10.3712 20.4718ZM10.9133 21.3877L11.5587 21.0057L10.9133 21.3877ZM2.3806 15.9134L3.07351 15.6264V15.6264L2.3806 15.9134ZM7.78958 18.9915L7.77666 19.7413L7.78958 18.9915ZM5.08658 18.6194L4.79957 19.3123H4.79957L5.08658 18.6194ZM21.6194 15.9134L22.3123 16.2004V16.2004L21.6194 15.9134ZM16.2104 18.9915L16.1975 18.2416L16.2104 18.9915ZM18.9134 18.6194L19.2004 19.3123H19.2004L18.9134 18.6194ZM19.6125 2.7368L19.2206 3.37628L19.6125 2.7368ZM21.2632 4.38751L21.9027 3.99563V3.99563L21.2632 4.38751ZM4.38751 2.7368L3.99563 2.09732V2.09732L4.38751 2.7368ZM2.7368 4.38751L2.09732 3.99563H2.09732L2.7368 4.38751ZM9.40279 19.2098L9.77986 18.5615L9.77986 18.5615L9.40279 19.2098ZM13.7321 21.7697L14.2742 20.8539L12.9833 20.0898L12.4412 21.0057L13.7321 21.7697ZM9.72579 20.8539L10.2679 21.7697L11.5587 21.0057L11.0166 20.0898L9.72579 20.8539ZM12.4412 21.0057C12.2485 21.3313 11.7515 21.3313 11.5587 21.0057L10.2679 21.7697C11.0415 23.0767 12.9585 23.0767 13.7321 21.7697L12.4412 21.0057ZM10.5 2.75H13.5V1.25H10.5V2.75ZM21.25 10.5V11.5H22.75V10.5H21.25ZM2.75 11.5V10.5H1.25V11.5H2.75ZM1.25 11.5C1.25 12.6546 1.24959 13.5581 1.29931 14.2868C1.3495 15.0223 1.45323 15.6344 1.68769 16.2004L3.07351 15.6264C2.92737 15.2736 2.84081 14.8438 2.79584 14.1847C2.75041 13.5189 2.75 12.6751 2.75 11.5H1.25ZM7.8025 18.2416C6.54706 18.2199 5.88923 18.1401 5.37359 17.9265L4.79957 19.3123C5.60454 19.6457 6.52138 19.7197 7.77666 19.7413L7.8025 18.2416ZM1.68769 16.2004C2.27128 17.6093 3.39066 18.7287 4.79957 19.3123L5.3736 17.9265C4.33223 17.4951 3.50486 16.6678 3.07351 15.6264L1.68769 16.2004ZM21.25 11.5C21.25 12.6751 21.2496 13.5189 21.2042 14.1847C21.1592 14.8438 21.0726 15.2736 20.9265 15.6264L22.3123 16.2004C22.5468 15.6344 22.6505 15.0223 22.7007 14.2868C22.7504 13.5581 22.75 12.6546 22.75 11.5H21.25ZM16.2233 19.7413C17.4786 19.7197 18.3955 19.6457 19.2004 19.3123L18.6264 17.9265C18.1108 18.1401 17.4529 18.2199 16.1975 18.2416L16.2233 19.7413ZM20.9265 15.6264C20.4951 16.6678 19.6678 17.4951 18.6264 17.9265L19.2004 19.3123C20.6093 18.7287 21.7287 17.6093 22.3123 16.2004L20.9265 15.6264ZM13.5 2.75C15.1512 2.75 16.337 2.75079 17.2619 2.83873C18.1757 2.92561 18.7571 3.09223 19.2206 3.37628L20.0044 2.09732C19.2655 1.64457 18.4274 1.44279 17.4039 1.34547C16.3915 1.24921 15.1222 1.25 13.5 1.25V2.75ZM22.75 10.5C22.75 8.87781 22.7508 7.6085 22.6545 6.59611C22.5572 5.57256 22.3554 4.73445 21.9027 3.99563L20.6237 4.77938C20.9078 5.24291 21.0744 5.82434 21.1613 6.73809C21.2492 7.663 21.25 8.84876 21.25 10.5H22.75ZM19.2206 3.37628C19.7925 3.72672 20.2733 4.20752 20.6237 4.77938L21.9027 3.99563C21.4286 3.22194 20.7781 2.57144 20.0044 2.09732L19.2206 3.37628ZM10.5 1.25C8.87781 1.25 7.6085 1.24921 6.59611 1.34547C5.57256 1.44279 4.73445 1.64457 3.99563 2.09732L4.77938 3.37628C5.24291 3.09223 5.82434 2.92561 6.73809 2.83873C7.663 2.75079 8.84876 2.75 10.5 2.75V1.25ZM2.75 10.5C2.75 8.84876 2.75079 7.663 2.83873 6.73809C2.92561 5.82434 3.09223 5.24291 3.37628 4.77938L2.09732 3.99563C1.64457 4.73445 1.44279 5.57256 1.34547 6.59611C1.24921 7.6085 1.25 8.87781 1.25 10.5H2.75ZM3.99563 2.09732C3.22194 2.57144 2.57144 3.22194 2.09732 3.99563L3.37628 4.77938C3.72672 4.20752 4.20752 3.72672 4.77938 3.37628L3.99563 2.09732ZM11.0166 20.0898C10.8136 19.7468 10.6354 19.4441 10.4621 19.2063C10.2795 18.9559 10.0702 18.7304 9.77986 18.5615L9.02572 19.8582C9.07313 19.8857 9.13772 19.936 9.24985 20.0898C9.37122 20.2564 9.50835 20.4865 9.72579 20.8539L11.0166 20.0898ZM7.77666 19.7413C8.21575 19.7489 8.49387 19.7545 8.70588 19.7779C8.90399 19.7999 8.98078 19.832 9.02572 19.8582L9.77986 18.5615C9.4871 18.3912 9.18246 18.3215 8.87097 18.287C8.57339 18.2541 8.21375 18.2487 7.8025 18.2416L7.77666 19.7413ZM14.2742 20.8539C14.4916 20.4865 14.6287 20.2564 14.7501 20.0898C14.8622 19.936 14.9268 19.8857 14.9742 19.8582L14.2201 18.5615C13.9298 18.7304 13.7204 18.9559 13.5379 19.2063C13.3646 19.4441 13.1864 19.7468 12.9833 20.0898L14.2742 20.8539ZM16.1975 18.2416C15.7862 18.2487 15.4266 18.2541 15.129 18.287C14.8175 18.3215 14.5129 18.3912 14.2201 18.5615L14.9742 19.8582C15.0192 19.832 15.096 19.7999 15.2941 19.7779C15.5061 19.7545 15.7842 19.7489 16.2233 19.7413L16.1975 18.2416Z"
                                        fill="#ffffff"></path>
                                    <path d="M8 9H16" stroke="#ffffff" stroke-width="1.5" stroke-linecap="round"></path>
                                    <path d="M8 12.5H13.5" stroke="#ffffff" stroke-width="1.5"
                                          stroke-linecap="round"></path>
                                </g>
                            </svg>
                        </div>
                        <div><h3 class="font-semibold text-lg">{{ __('Internal Messaging Tools') }}</h3>
                            <p class="text-slate-500 mt-2 leading-relaxed">{{ __('Receive quote requests from buyers in the BOPS community, through internal messaging tools.') }}</p>
                        </div>
                    </div>
                </div>
                <div class="flex justify-center mt-12">
                    <x-button class="!text-xl">{{ __('Start now') }}</x-button>
                </div>
            </div>
        </div>
    </div>
    <footer class="my-20">
        <p class="text-center text-sm text-slate-500">Copyright © 2024 BOPS. All rights reserved.</p>
    </footer>
</x-guest-layout>
