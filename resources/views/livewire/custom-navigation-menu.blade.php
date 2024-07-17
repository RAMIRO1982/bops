<nav x-data="{ open: false, showLoading: false }" class="bg-white border-b border-gray-200 shadow-md">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20">
            <div class="flex">

                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" x-on:click="showLoading = true">
                        <x-application-mark />
                    </a>
                </div>

                <!-- Home Searcher -->
                @if($currentPage == 'dashboard')
                    <livewire:home-searcher/>
                @endif
            </div>

            <div class="flex sm:items-center sm:ml-4 space-x-4" x-data>

                @auth
                    <x-button class="!px-3">
                        <a class="flex flex-row justify-center items-center relative" href="{{ route('chat.index') }}">
                            <livewire:chat-counter lazy />
                            <div class="inline-block mr-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6" viewBox="0 0 24 24" fill="none">
                                    <path d="M8 10H8.01" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M12 10H12.01" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M16 10H16.01" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M21 13V7C21 5.11438 21 4.17157 20.4142 3.58579C19.8284 3 18.8856 3 17 3H7C5.11438 3 4.17157 3 3.58579 3.58579C3 4.17157 3 5.11438 3 7V13C3 14.8856 3 15.8284 3.58579 16.4142C4.17157 17 5.11438 17 7 17H7.5C7.77614 17 8 17.2239 8 17.5V20V20.1499C8 20.5037 8.40137 20.7081 8.6875 20.5L13.0956 17.2941C13.3584 17.103 13.675 17 14 17H17C18.8856 17 19.8284 17 20.4142 16.4142C21 15.8284 21 14.8856 21 13Z" stroke="white" stroke-width="2" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <div>{{ __('Messages') }}</div>
                        </a>
                    </x-button>
                @endauth

                @if(auth()->check() && auth()->user()->need->type === 'buyer')
                    <!-- Buyer community -->
                    <x-button class="!py-1 !pl-2.5 !pr-3">
                        <a class="hidden md:flex md:flex-row items-center" href="{{ route('buyer-communities.index') }}"
                           x-on:click="showLoading=true"
                        >
                            <svg fill="white" class="w-8 h-8 -ml-1" viewBox="0 0 100 100">
                                <g>
                                    <circle cx="58.7" cy="76.7" r="2.2"/>
                                    <circle cx="69.5" cy="76.7" r="2.2"/>
                                    <path
                                        d="M37.3,43.1c-1.5-2.4-2.4-5.2-2.4-8.3c0-5.2,2.2-9.6,5.7-12.2c-1.3-2.2-3.5-3.6-6.6-3.6   c-5.1,0-7.9,4.1-7.9,8.8c0,2.6,0.9,4.7,2.6,6.3c1,0.9,1.8,2,1.8,3.3c0,1.2-0.4,2.3-3.3,3.5c-4.1,1.9-7.9,4.2-8,8.1   c0,2.6,1.7,4.4,4.1,4.4h3.8c0.6,0,1.2-0.4,1.5-0.9c1.9-3.3,5.3-5.5,8.2-6.9C37.5,45.1,37.9,43.9,37.3,43.1z"/>
                                    <path
                                        d="M58.4,66.4h13.3c0.4,0,0.8-0.3,0.8-0.7l2.4-8.6c0.2-0.6-0.3-1.1-0.8-1.1H60h-6.4l-0.3-1.3   c-0.2-0.6-0.7-1-1.3-1h-2.2c-0.7,0-1.4,0.6-1.4,1.3c-0.1,0.8,0.6,1.4,1.3,1.4H51l1.2,4l0,0l3,10.3c0.2,0.6,0.7,1,1.3,1h15.6   c0.7,0,1.4-0.6,1.4-1.3c0.1-0.8-0.6-1.4-1.3-1.4H58.4c-0.6,0-1.1-0.4-1.3-0.9V68C56.9,67.2,57.5,66.4,58.4,66.4z"/>
                                    <path
                                        d="M48.4,61.6l-0.4-1.5c-0.9-0.3-1.6-0.8-2.2-1.5c-0.9-1.1-1.4-2.4-1.3-3.8c0.1-2.8,2.6-5,5.4-5H52   c1.8,0,3.4,0.9,4.4,2.3H60h2.1c-1.6-1.1-3.5-2-5.4-2.8c-3.2-1.3-3.6-2.6-3.6-3.9c0-1.3,0.9-2.6,1.9-3.6c1.9-1.7,2.9-4.1,2.9-7   c0-5.2-3.2-9.7-8.8-9.7s-8.8,4.5-8.8,9.7c0,2.8,1.1,5.2,2.9,7c1.1,1,1.9,2.3,1.9,3.6c0,1.3-0.5,2.6-3.6,3.9   c-4.8,1.9-9.2,4.2-9.3,8.5c0,2.8,2,5.3,4.7,5.3h11.8L48.4,61.6z"/>
                                    <path
                                        d="M63.1,34.8c0,3.1-0.8,5.9-2.4,8.3c-0.6,0.9-0.3,2,0.7,2.6c2.8,1.3,6,3.3,7.9,6.4h4.8c1,0,1.9,0.3,2.7,0.9   c1.3-0.7,2.1-2.1,2.1-3.9c-0.1-3.9-3.9-6.3-8-8.2c-2.9-1.2-3.3-2.4-3.3-3.5c0-1.2,0.8-2.4,1.8-3.3c1.7-1.6,2.6-3.7,2.6-6.3   c0-4.8-2.8-8.8-7.9-8.8c-3.1,0-5.3,1.4-6.6,3.6C60.9,25.2,63.1,29.5,63.1,34.8z"/>
                                </g>
                            </svg>
                            <div>{{ __('Buyer community') }}</div>
                        </a>
                    </x-button>
                @endif

                @if(auth()->guest())
                    <!-- Request a supplier -->
                    <x-not-logged-in-modal>
                        <x-slot:button>
                            <x-button class="hidden md:flex md:flex-row !px-3 !py-2.5">
                                <x-request-supplier-svg/>
                                <span class="ml-2">{{ __('Request a supplier') }}</span>
                            </x-button>
                        </x-slot:button>
                        <x-slot:message>{{ __('To request a supplier on the platform you must be registered') }}</x-slot:message>
                    </x-not-logged-in-modal>
                @elseif(auth()->user()->need->type === 'buyer')
                    <x-button class="hidden md:flex md:flex-row !px-3 !py-2.5"
                              @click="loading = true; $dispatch('show-supplier-request-modal')">
                        <x-request-supplier-svg/>
                        <span class="ml-2">{{ __('Request a supplier') }}</span>
                    </x-button>
                    <livewire:supplier-request :$coverages :$segments lazy />
                @endif

                @if(auth()->guest())
                    <!-- Recommended opportunities -->
                    <x-not-logged-in-modal class="hidden lg:flex">
                        <x-slot:button>
                            <x-button class="hidden md:flex md:flex-row !pl-2 pr-2.5 !py-1">
                                <x-recommended-opportunities-svg/>
                                <span class="ml-1">{{ __('Recommended opportunities') }}</span>
                            </x-button>
                        </x-slot:button>
                        <x-slot:message>{{ __('To access sales opportunities on the platform you must be registered') }}</x-slot:message>
                    </x-not-logged-in-modal>
                @elseif(auth()->user()->need->type === 'seller')
                    <x-button class="hidden md:flex !pl-2 pr-2.5 !py-1">
                        <a
                            class="hidden md:flex md:flex-row items-center"
                            href="{{ route('seller-opportunities.index') }}"
                            x-on:click="showLoading = true"
                        >
                            <x-recommended-opportunities-svg/>
                            <span class="ml-1">{{ __('Recommended opportunities') }}</span>
                        </a>
                    </x-button>
                @endif

                <div class="flex sm:items-center">
                    @auth
                        <button class="mt-5 md:mt-0 inline-block relative h-10 w-9"
                                x-on:click="loading = true; $dispatch('show-notifications')"
                                x-tooltip="{{ __('Active notifications') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 text-[#336699]" fill="none"
                                 viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>
                            <livewire:bell-counter lazy />
                        </button>

                        <livewire:show-notifications lazy />
                    @endauth

                    @auth
                        <!-- Settings Dropdown -->
                        <div class="hidden md:block relative">
                            <x-dropdown align="right" width="48">
                                <x-slot name="trigger">
                                    @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
                                        <button
                                            class="flex text-sm border-2 border-transparent rounded-full focus:outline-none focus:border-gray-300 transition">
                                            <img class="h-8 w-8 rounded-full object-cover"
                                                 src="{{ Auth::user()->profile_photo_url }}"
                                                 alt="{{ Auth::user()->name }}"/>
                                        </button>
                                    @else
                                        <span class="inline-flex rounded-md">
                                            <button type="button"
                                                    class="inline-flex items-center px-2 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-[#336699] bg-white hover:text-cyan-600 focus:outline-none focus:bg-gray-50 active:bg-gray-50 transition ease-in-out duration-150">
                                                {{ Auth::user()->name }}

                                                <svg class="ml-2 -mr-0.5 h-4 w-4 text-[#336699]" xmlns="http://www.w3.org/2000/svg"
                                                     fill="none"
                                                     viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
                                                </svg>
                                            </button>
                                        </span>
                                    @endif
                                </x-slot>

                                <x-slot name="content">
                                    <x-dropdown-link href="{{ route('profile.show') }}" x-on:click="showLoading = true">
                                        {{ __('Profile') }}
                                    </x-dropdown-link>

                                    @if(auth()->user()->need->type === 'buyer')
                                        <div class="border-t border-gray-200"></div>

                                        <x-dropdown-link href="{{ url('supplier-requests') }}"
                                                         x-on:click="showLoading = true">
                                            {{ __('Supplier Requests') }}
                                        </x-dropdown-link>
                                    @endif

                                    <div class="border-t border-gray-200"></div>

                                    <!-- Authentication -->
                                    <form method="POST" action="{{ route('logout') }}" x-data>
                                        @csrf

                                        <x-dropdown-link href="{{ route('logout') }}"
                                                         @click.prevent="$root.submit();">
                                            {{ __('Log Out') }}
                                        </x-dropdown-link>
                                    </form>
                                </x-slot>
                            </x-dropdown>
                        </div>
                    @else
                        <a href="{{ route('login') }}" x-on:click="showLoading = true"
                           class="hidden md:block ml-2 lg:ml-4 text-[#336699] hover:text-cyan-600 focus:outline focus:outline-2 focus:rounded-sm focus:outline-[#336699]">{{ __('Log in') }}</a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" x-on:click="showLoading = true"
                               class="hidden md:block ml-4 text-[#336699] hover:text-cyan-600 focus:outline focus:outline-2 focus:rounded-sm focus:outline-[#336699]">{{ __('Register') }}</a>
                        @endif
                    @endauth

                    <div class="-mr-2 flex items-center sm:hidden">

                        @if(auth()->guest())
                            <!-- Request a supplier -->
                            <x-not-logged-in-modal>
                                <x-slot:button>
                                    <button type="button"
                                            class="inline-flex items-center justify-center rounded bg-transparent hover:bg-gray-100 text-gray-800 px-2 mr-0 pb-2 pt-2.5 text-xs font-medium uppercase leading-normal transition duration-150 ease-in-out focus:outline-none focus:ring-0 active:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.3),0_4px_18px_0_rgba(59,113,202,0.2)]"
                                    >
                                        <x-request-supplier-svg/>
                                    </button>
                                </x-slot:button>
                                <x-slot:message>{{ __('To request a supplier on the platform you must be registered') }}</x-slot:message>
                            </x-not-logged-in-modal>
                        @elseif(auth()->user()->need->type === 'buyer')
                            <button type="button"
                                    class="inline-flex items-center justify-center rounded bg-transparent hover:bg-gray-100 text-gray-800 px-2 mr-0 pb-2 pt-2.5 text-xs font-medium uppercase leading-normal transition duration-150 ease-in-out focus:outline-none focus:ring-0 active:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.3),0_4px_18px_0_rgba(59,113,202,0.2)]"
                                    @click="$dispatch('show-supplier-request-modal')"
                            >
                                <x-request-supplier-svg/>
                            </button>
                        @endif

                        <!-- Hamburger -->
                        <button @click="open = ! open"
                                class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                            <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex"
                                      stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M4 6h16M4 12h16M4 18h16"/>
                                <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden"
                                      stroke-linecap="round"
                                      stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                    <!-- Responsive Navigation Menu -->
                    <div x-cloak x-show="open" x-transition
                         class="block sm:hidden fixed top-20 bottom-0 right-0 z-[199] overflow-y-auto bg-gray-100 p-6 shadow-xl md:top-[4rem] h-fit w-fit">
                        <!-- Responsive Settings Options -->
                        <div class="pt-4 pb-1 border-t border-gray-800">
                            @auth
                                <div class="flex items-center px-4 mb-3">
                                    @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
                                        <div class="shrink-0 mr-3">
                                            <img class="h-10 w-10 rounded-full object-cover"
                                                 src="{{ Auth::user()->profile_photo_url }}"
                                                 alt="{{ Auth::user()->name }}"/>
                                        </div>
                                    @endif
                                    <div>
                                        <div
                                            class="font-medium text-base text-[#336699]">{{ Auth::user()->name }}</div>
                                        <div
                                            class="font-medium text-sm text-[#336699]">{{ Auth::user()->email }}</div>
                                    </div>
                                </div>
                            @endauth

                            <div class="space-y-1">
                                @auth
                                    <!-- Account Management -->
                                    <x-responsive-nav-link href="{{ route('profile.show') }}" x-on:click="showLoading = true"
                                                           :active="request()->routeIs('profile.show')">
                                        <p class="flex">
                                            <svg fill="{{ request()->routeIs('profile.show') ? 'rgb(67,56,202, 1)' : '#000000' }}" class="w-5 h-5 mt-0.5 mr-1" viewBox="0 0 24 24">
                                                <path
                                                    d="M11.999 1.993c-5.514.001-10 4.487-10 10.001s4.486 10 10.001 10c5.513 0 9.999-4.486 10-10 0-5.514-4.486-10-10.001-10.001zM12 19.994c-4.412 0-8.001-3.589-8.001-8s3.589-8 8-8.001C16.411 3.994 20 7.583 20 11.994c-.001 4.411-3.59 8-8 8z"/>
                                                <path d="M12 10.994H8v2h4V16l4.005-4.005L12 7.991z"/>
                                            </svg>
                                            {{ __('Profile') }}
                                        </p>
                                    </x-responsive-nav-link>

                                    @if(auth()->user()->need->type === 'seller')
                                        <!-- Seller opportunities -->
                                        <x-responsive-nav-link href="{{ route('seller-opportunities.index') }}"
                                                               x-on:click="showLoading = true"
                                                               :active="request()->routeIs('seller-opportunities.index')">
                                            <div class="flex items-center justify-left">
                                                <svg fill="{{ request()->routeIs('seller-opportunities.index') ? 'rgb(67,56,202, 1)' : '#000000' }}" class="w-5 h-5 mt-0.5 mr-1" viewBox="0 0 24 24">
                                                    <path
                                                        d="M11.999 1.993c-5.514.001-10 4.487-10 10.001s4.486 10 10.001 10c5.513 0 9.999-4.486 10-10 0-5.514-4.486-10-10.001-10.001zM12 19.994c-4.412 0-8.001-3.589-8.001-8s3.589-8 8-8.001C16.411 3.994 20 7.583 20 11.994c-.001 4.411-3.59 8-8 8z"/>
                                                    <path d="M12 10.994H8v2h4V16l4.005-4.005L12 7.991z"/>
                                                </svg>
                                                <div>{{ __('Recommended opportunities') }}</div>
                                            </div>
                                        </x-responsive-nav-link>
                                    @endif

                                    @if(auth()->user()->need->type === 'buyer')
                                        <!-- User supplier requests -->
                                        <x-responsive-nav-link href="{{ url('supplier-requests') }}"
                                                               x-on:click="showLoading = true"
                                                               :active="request()->routeIs('supplier-requests')">
                                            <div class="flex items-center justify-left">
                                                <svg fill="{{ request()->routeIs('supplier-requests') ? 'rgb(67,56,202, 1)' : '#000000' }}" class="w-5 h-5 mt-0.5 mr-1" viewBox="0 0 24 24">
                                                    <path
                                                        d="M11.999 1.993c-5.514.001-10 4.487-10 10.001s4.486 10 10.001 10c5.513 0 9.999-4.486 10-10 0-5.514-4.486-10-10.001-10.001zM12 19.994c-4.412 0-8.001-3.589-8.001-8s3.589-8 8-8.001C16.411 3.994 20 7.583 20 11.994c-.001 4.411-3.59 8-8 8z"/>
                                                    <path d="M12 10.994H8v2h4V16l4.005-4.005L12 7.991z"/>
                                                </svg>
                                                <div>{{ __('Supplier Requests') }}</div>
                                            </div>
                                        </x-responsive-nav-link>

                                        <!-- Buyer community -->
                                        <x-responsive-nav-link href="{{ route('buyer-communities.index') }}"
                                                               x-on:click="showLoading = true"
                                                               :active="request()->routeIs('buyer-communities.index')">
                                            <div class="flex items-center justify-left">
                                                <svg fill="{{ request()->routeIs('buyer-communities.index') ? 'rgb(67,56,202, 1)' : '#000000' }}" class="w-5 h-5 mt-0.5 mr-1" viewBox="0 0 24 24">
                                                    <path
                                                        d="M11.999 1.993c-5.514.001-10 4.487-10 10.001s4.486 10 10.001 10c5.513 0 9.999-4.486 10-10 0-5.514-4.486-10-10.001-10.001zM12 19.994c-4.412 0-8.001-3.589-8.001-8s3.589-8 8-8.001C16.411 3.994 20 7.583 20 11.994c-.001 4.411-3.59 8-8 8z"/>
                                                    <path d="M12 10.994H8v2h4V16l4.005-4.005L12 7.991z"/>
                                                </svg>
                                                <div>{{ __('Buyer community') }}</div>
                                            </div>
                                        </x-responsive-nav-link>
                                    @endif

                                    <!-- Authentication -->
                                    <form method="POST" action="{{ route('logout') }}" x-data>
                                        @csrf

                                        <x-responsive-nav-link href="{{ route('logout') }}"
                                                               x-on:click="showLoading = true"
                                                               @click.prevent="$root.submit();">
                                            <p class="flex">
                                                <svg fill="#000000" class="w-5 h-5 mt-0.5 mr-1" viewBox="0 0 24 24">
                                                    <path
                                                        d="M11.999 1.993c-5.514.001-10 4.487-10 10.001s4.486 10 10.001 10c5.513 0 9.999-4.486 10-10 0-5.514-4.486-10-10.001-10.001zM12 19.994c-4.412 0-8.001-3.589-8.001-8s3.589-8 8-8.001C16.411 3.994 20 7.583 20 11.994c-.001 4.411-3.59 8-8 8z"/>
                                                    <path d="M12 10.994H8v2h4V16l4.005-4.005L12 7.991z"/>
                                                </svg>
                                                {{ __('Log Out') }}
                                            </p>
                                        </x-responsive-nav-link>
                                    </form>
                                @else
                                    <x-responsive-nav-link href="{{ route('login') }}" x-on:click="showLoading = true">
                                        <p class="flex">
                                            <svg fill="#000000" class="w-5 h-5 mt-0.5 mr-1" viewBox="0 0 24 24">
                                                <path
                                                    d="M11.999 1.993c-5.514.001-10 4.487-10 10.001s4.486 10 10.001 10c5.513 0 9.999-4.486 10-10 0-5.514-4.486-10-10.001-10.001zM12 19.994c-4.412 0-8.001-3.589-8.001-8s3.589-8 8-8.001C16.411 3.994 20 7.583 20 11.994c-.001 4.411-3.59 8-8 8z"/>
                                                <path d="M12 10.994H8v2h4V16l4.005-4.005L12 7.991z"/>
                                            </svg>
                                            {{ __('Log in') }}
                                        </p>
                                    </x-responsive-nav-link>
                                    <x-responsive-nav-link href="{{ route('register') }}" x-on:click="showLoading = true">
                                        <p class="flex">
                                            <svg fill="#000000" class="w-5 h-5 mt-0.5 mr-1" viewBox="0 0 24 24">
                                                <path
                                                    d="M11.999 1.993c-5.514.001-10 4.487-10 10.001s4.486 10 10.001 10c5.513 0 9.999-4.486 10-10 0-5.514-4.486-10-10.001-10.001zM12 19.994c-4.412 0-8.001-3.589-8.001-8s3.589-8 8-8.001C16.411 3.994 20 7.583 20 11.994c-.001 4.411-3.59 8-8 8z"/>
                                                <path d="M12 10.994H8v2h4V16l4.005-4.005L12 7.991z"/>
                                            </svg>
                                            {{ __('Register') }}
                                        </p>
                                    </x-responsive-nav-link>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <x-loading-page x-show="showLoading"/>
</nav>

