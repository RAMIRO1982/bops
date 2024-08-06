<x-guest-layout>
    <div x-data="{ findSuppliers: false, getClients: false, mobileMenu:false }" class="scroll-smooth focus:scroll-auto">
        <div class="max-w-screen-xl mx-auto px-5">
            <x-home-header/>
        </div>
        <div class="max-w-screen-xl mx-auto px-5">
            <main class="pt-16 pb-8 md:pt-12 md:pb-24">
                <div class="flex flex-col justify-center items-center gap-y-4">
                    <h1 class="text-4xl lg:text-5xl xl:text-6xl font-bold lg:tracking-tight xl:tracking-tighter text-center text-[#336699]">
                        {{ __('The platform designed to simplify the way businesses do business') }}
                    </h1>
                    <div class="flex flex-col justify-center items-center">
                        <p class="text-lg mt-4 text-[#336699] max-w-xl">
                            {{ __('What would you like to do with BOPS?') }}
                        </p>
                        <div class="mt-6 flex flex-col sm:flex-row gap-3">
                            <button type="button"
                                    x-on:click="findSuppliers = true; getClients = false;
                                    $nextTick(() => {
                                        setTimeout(() => { $refs.findSuppliers.scrollIntoView({ behavior: 'smooth' }) }, 100)
                                    })"
                                    class="rounded text-center transition focus-visible:ring-2 ring-offset-2 ring-gray-200 px-5 py-2.5 bg-[#336699] text-white hover:bg-cyan-600  border-2 border-transparent flex gap-1 items-center justify-center">
                                <x-icons.search/>
                                {{ __('Find suppliers') }}
                            </button>
                            <button type="button"
                                    x-on:click="getClients=true; findSuppliers=false;
                                        $nextTick(() => {
                                            setTimeout(() => { $refs.getClients.scrollIntoView({ behavior: 'smooth' }) }, 100)
                                        })"
                                    class="rounded text-center transition focus-visible:ring-2 ring-offset-2 ring-gray-200 px-5 py-2.5 bg-white border-2 border-[#336699] hover:bg-blue-100 text-[#336699] flex gap-1 items-center justify-center">
                                <x-icons.users/>
                                {{ __('Get clients') }}
                            </button>
                        </div>
                    </div>
                </div>
            </main>
            <div x-cloak x-ref="findSuppliers" x-show="findSuppliers == true" x-transition
                 class="mb-10 px-5 py-4 bg-gray-100 text-[#336699] rounded-2xl">
                <div class="mt-16 md:mt-0">
                    <h2 class="text-4xl lg:text-5xl font-bold lg:tracking-tight">{{ __('Find suppliers') }}</h2>
                    <p class="text-lg mt-4">
                        {{ __('Find the allies you need to take your business to the next level. Here you can:') }}
                    </p>
                </div>
                <div class="grid sm:grid-cols-2 md:grid-cols-2 mt-8 gap-8">
                    <div class="flex gap-4 items-start">
                        <div class="mt-1 bg-[#f8d525] rounded-full p-2 w-8 h-8 shrink-0">
                            <x-icons.search class="text-gray-800 !size-5 -mt-[1px] -ml-[1px]" />
                        </div>
                        <div>
                            <h3 class="font-semibold text-lg">{{ __('Search') }}</h3>
                            <p class="mt-1 leading-relaxed">{{ __('Through our growing database and search filters') }}</p>
                        </div>
                    </div>
                    <div class="flex gap-4 items-start">
                        <div class="mt-1 bg-[#f8d525] rounded-full pt-1 pl-1 w-8 h-8 shrink-0">
                            <x-icons.star class="text-gray-800"/>
                        </div>
                        <div>
                            <h3 class="font-semibold text-lg">{{ __('Know') }}</h3>
                            <p class="mt-1 leading-relaxed">{{ __('View detailed profiles and ratings received from suppliers') }}</p>
                        </div>
                    </div>
                    <div class="flex gap-4 items-start">
                        <div class="mt-1 bg-[#f8d525] rounded-full pt-1 pl-1 w-8 h-8 shrink-0">
                            <x-icons.thumb.up class="text-gray-800 !size-5 mt-0.5 ml-0.5"/>
                        </div>
                        <div>
                            <h3 class="font-semibold text-lg">{{ __('Giving and receiving recommendations') }}</h3>
                            <p class="mt-1 leading-relaxed">{{ __('Post your purchase request to receive suggestions from suppliers or comment on other people\'s requests') }}</p>
                        </div>
                    </div>
                    <div class="flex gap-4 items-start">
                        <div class="mt-1 bg-[#f8d525] rounded-full pt-1 pl-1 w-8 h-8 shrink-0">
                            <x-icons.chat class="text-gray-800 !size-5 mt-0.5 ml-0.5"/>
                        </div>
                        <div>
                            <h3 class="font-semibold text-lg">{{ __('Connect') }}</h3>
                            <p class="mt-1 leading-relaxed">{{ __('Communicate directly with suppliers and with profiles similar to yours to share good practices') }}</p>
                        </div>
                    </div>
                </div>
                <div class="flex justify-center mt-12">
                    <x-button class="!text-xl bg-[#f8d525] hover:bg-yellow-500 active:!bg-yellow-500 !text-gray-800"
                              x-on:click="location.href='{{ route('register') }}'">{{ __('Start now') }}</x-button>
                </div>
            </div>
            <div x-cloak x-ref="getClients" x-show="getClients == true" x-transition
                 class="mb-10 px-5 py-4 bg-gray-100 text-[#336699] rounded-2xl">
                <div class="mt-16 md:mt-0">
                    <h2 class="text-4xl lg:text-5xl font-bold lg:tracking-tight">{{ __('Get clients') }}</h2>
                    <p class="text-lg mt-4 text-[#336699]">
                        {{ __('Attract and connect with the best customers for your brand. Here you can:') }}
                    </p>
                </div>
                <div class="grid sm:grid-cols-2 md:grid-cols-2 mt-8 gap-8">
                    <div class="flex gap-4 items-start">
                        <div class="mt-1 bg-[#f8d525] rounded-full w-8 h-8 shrink-0">
                            <x-icons.chart.bar class="text-gray-800 !size-5 mt-[6px] ml-[6px]"/>
                        </div>
                        <div>
                            <h3 class="font-semibold text-lg">{{ __('Have visibility') }}</h3>
                            <p class="mt-1 leading-relaxed">{{ __('Being in the growing BOPS database and appearing in buyers\' searches') }}</p>
                        </div>
                    </div>
                    <div class="flex gap-4 items-start">
                        <div class="mt-1 bg-[#f8d525] rounded-full pt-1 pl-1 w-8 h-8 shrink-0">
                            <x-icons.maletin class="text-gray-800 !size-5 mt-0.5 ml-0.5" />
                        </div>
                        <div><h3 class="font-semibold text-lg">{{ __('Find leads') }}</h3>
                            <p class="mt-1 leading-relaxed">{{ __('Accessing and applying for active sales opportunities') }}</p>
                        </div>
                    </div>
                    <div class="flex gap-4 items-start">
                        <div class="mt-1 bg-[#f8d525] rounded-full pt-1 pl-1 w-8 h-8 shrink-0">
                            <x-icons.link class="text-gray-800 !size-5 mt-0.5 ml-0.5"/>
                        </div>
                        <div>
                            <h3 class="font-semibold text-lg">{{ __('Connect') }}</h3>
                            <p class="mt-1 leading-relaxed">{{ __('Receiving direct requests for quotations from clients') }}</p>
                        </div>
                    </div>
                </div>
                <div class="flex justify-center mt-12">
                    <x-button class="!text-xl bg-[#f8d525] hover:bg-yellow-500 active:!bg-yellow-500 !text-gray-800"
                              x-on:click="location.href='{{ route('register') }}'">{{ __('Start now') }}</x-button>
                </div>
            </div>
        </div>
    </div>
    <footer class="my-20">
        <p class="text-center text-sm text-slate-500">Copyright © 2024 BOPS. All rights reserved.</p>
    </footer>
</x-guest-layout>
