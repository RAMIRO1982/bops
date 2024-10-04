<nav x-data="{ open: false, scrolled: false }"
     x-init="() => {
         window.addEventListener('scroll', () => {
           scrolled = window.scrollY > 0;
         });
       }"
     :class="{ 'border-b border-gray-200 shadow': scrolled }"
     class="bg-white sticky top-0 z-40 ">

    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-3 h-20">

            <!-- Logo -->
            <div class="shrink-0 flex justify-start items-center">
                <a href="{{ route('dashboard') }}" x-on:click="loading = true">
                    <x-application-mark />
                </a>
            </div>

            @auth
                @if(auth()->user()->isBuyer())
                    <div class="hidden md:flex justify-center items-center">
                        <flux:navbar>
                            <flux:navbar.item icon="magnifying-glass-circle" href="{{ route('dashboard') }}"
                                              x-on:click="loading = true">
                                {{ __('Searches') }}
                            </flux:navbar.item>
                            <flux:navbar.item icon="folder" href="{{ route('supplier-requests.index') }}"
                                              x-on:click="loading = true">
                                {{ __('Requests') }}
                            </flux:navbar.item>
                            <flux:navbar.item icon="hand-thumb-up" href="{{ route('buyer-communities.index') }}"
                                              x-on:click="loading = true">
                                {{ __('Recommendations') }}
                            </flux:navbar.item>
                        </flux:navbar>
                    </div>
                @endif
            @endauth

            <div class="flex justify-end sm:items-center sm:ml-4 space-x-3" x-data>

                <div class="flex sm:items-center">
                    @auth
                        <flux:button href="{{ route('chat.index') }}" icon="chat-bubble-bottom-center-text"
                                     variant="ghost" iconVariant="outline" x-on:click="loading = true"
                                     @class(['!text-[#336699] !size-12 mt-3.5 md:mt-0', '!bg-gray-100' => request()->routeIs('chat.index') || request()->routeIs('chat.open')])
                                     x-tooltip="{{ __('Messages') }}">
                            <livewire:chat-counter lazy />
                        </flux:button>

                        <flux:button icon="bell" variant="ghost" iconVariant="outline"
                                     class="!text-[#336699] !size-12 mt-3.5 md:mt-0" x-tooltip="{{ __('Notifications') }}"
                                     x-on:click="loading = true; $dispatch('show-notifications')">
                            <livewire:bell-counter lazy />
                        </flux:button>

                        <livewire:show-notifications lazy />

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
                                        <flux:button variant="ghost" icon-trailing="chevron-down"
                                                     class="!text-[#336699] !px-2">
                                            {{ Auth::user()->name }}
                                        </flux:button>
                                    @endif
                                </x-slot>

                                <x-slot name="content">
                                    <x-dropdown-link href="{{ route('profile.show') }}" x-on:click="loading = true">
                                        {{ __('Profile') }}
                                    </x-dropdown-link>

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
                        <a href="{{ route('login') }}" x-on:click="loading = true"
                           class="hidden md:block ml-2 text-[#336699] hover:underline">{{ __('Log in') }}</a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" x-on:click="loading = true"
                               class="hidden md:block ml-4 rounded text-center transition focus-visible:ring-2 ring-offset-2 ring-gray-200 px-4 py-2 bg-[#336699] text-white hover:bg-cyan-600 border-2 border-transparent">{{ __('Register') }}</a>
                        @endif
                    @endauth

                    <div class="-mr-2 flex items-center sm:hidden">

                        <!-- Hamburger -->
                        <flux:button icon="bars-3" variant="ghost" x-on:click="open = ! open"
                                     x-bind:class="{'!bg-gray-200': open}"></flux:button>
                    </div>
                    <!-- Responsive Navigation Menu -->
                    <div x-cloak x-show="open" x-transition
                         class="block sm:hidden fixed top-20 bottom-0 right-0 z-[199] overflow-y-auto bg-gray-100 p-6 shadow-xl md:top-[4rem] h-fit w-fit">
                        <!-- Responsive Settings Options -->
                        <flux:separator />
                        <div class="pt-4 pb-1">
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
                                    @if(auth()->user()->isBuyer())
                                        <!-- User supplier requests -->
                                        <x-responsive-nav-link href="{{ route('supplier-requests.index') }}"
                                                               x-on:click="loading = true"
                                                               :active="request()->routeIs('supplier-requests.index')">
                                            <div class="flex flex-row items-center justify-left space-x-0.5">
                                                <flux:icon.arrow-right-circle></flux:icon.arrow-right-circle>
                                                <div>{{ __('Supplier Requests') }}</div>
                                            </div>
                                        </x-responsive-nav-link>

                                        <!-- Buyer community -->
                                        <x-responsive-nav-link href="{{ route('buyer-communities.index') }}"
                                                               x-on:click="loading = true"
                                                               :active="request()->routeIs('buyer-communities.index')">
                                            <div class="flex flex-row items-center justify-left space-x-0.5">
                                                <flux:icon.arrow-right-circle></flux:icon.arrow-right-circle>
                                                <div>{{ __('Recommend') }}</div>
                                            </div>
                                        </x-responsive-nav-link>
                                    @endif

                                    <x-responsive-nav-link href="{{ route('profile.show') }}" x-on:click="loading = true"
                                                           :active="request()->routeIs('profile.show')">
                                        <div class="flex flex-row items-center justify-left space-x-0.5">
                                            <flux:icon.arrow-right-circle></flux:icon.arrow-right-circle>
                                            <div>{{ __('Profile') }}</div>
                                        </div>
                                    </x-responsive-nav-link>

                                    <!-- Authentication -->
                                    <form method="POST" action="{{ route('logout') }}" x-data>
                                        @csrf
                                        <x-responsive-nav-link href="{{ route('logout') }}"
                                                               x-on:click="loading = true"
                                                               @click.prevent="$root.submit();">
                                            <div class="flex flex-row items-center justify-left space-x-0.5">
                                                <flux:icon.arrow-right-circle></flux:icon.arrow-right-circle>
                                                <div>{{ __('Log Out') }}</div>
                                            </div>
                                        </x-responsive-nav-link>
                                    </form>
                                @else
                                    <x-responsive-nav-link href="{{ route('login') }}" x-on:click="loading = true">
                                        <div class="flex flex-row items-center justify-left space-x-0.5">
                                            <flux:icon.arrow-right-circle></flux:icon.arrow-right-circle>
                                            <div>{{ __('Log in') }}</div>
                                        </div>
                                    </x-responsive-nav-link>
                                    <x-responsive-nav-link href="{{ route('register') }}" x-on:click="loading = true">
                                        <div class="flex flex-row items-center justify-left space-x-0.5">
                                            <flux:icon.arrow-right-circle></flux:icon.arrow-right-circle>
                                            <div>{{ __('Register') }}</div>
                                        </div>
                                    </x-responsive-nav-link>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>

