<x-guest-layout>
    <div x-data="{ findSuppliers: false, getClients: false, mobileMenu:false }" class="scroll-smooth focus:scroll-auto">
        <div class="max-w-screen-xl mx-auto px-5">
            <x-home-header/>
        </div>
        <div class="max-w-screen-xl mx-auto px-5 text-[#336699]">
            <main class="pt-16 pb-8 md:pt-12 md:pb-24">
                <div class="flex flex-col justify-center items-center gap-y-4">
                    <h1 class="text-3xl lg:text-4xl xl:text-5xl font-bold lg:tracking-tight xl:tracking-tighter text-center">
                        {{ __('Connect with companies that are actively looking for suppliers') }}
                    </h1>
                    <div class="flex justify-between space-x-10 mt-10">
                        <div class="flex flex-col items-center">
                            <ol class="list-decimal text-lg space-y-3 pl-5 sm:pl-0">
                                <li class="hover:text-cyan-600 hover:underline font-medium cursor-pointer">{{ __('Applies to active sales opportunities published by the BOPS buyer community') }}</li>
                                <li class="hover:text-cyan-600 hover:underline font-medium cursor-pointer">{{ __('Enter your profile so that community buyers can contact you easily') }}</li>
                                <li class="hover:text-cyan-600 hover:underline font-medium cursor-pointer">{{ __('Receive notifications of active sales opportunities, according to the industry and coverage of your company') }}</li>
                                <li class="hover:text-cyan-600 hover:underline font-medium cursor-pointer">{{ __('Exchange messages with buyers interested in your products or services') }}</li>
                                <li class="hover:text-cyan-600 hover:underline font-medium cursor-pointer">{{ __('Know the profile of the companies that are looking for suppliers') }}</li>
                            </ol>
                            <div class="flex justify-center mt-12">
                                <x-button class="!text-xl" x-on:click="location.href='{{ route('register') }}'">{{ __('Start searching for clients') }}</x-button>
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
