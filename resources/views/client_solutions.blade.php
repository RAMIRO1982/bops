<x-guest-layout>
    <div x-data="{ findSuppliers: false, getClients: false, mobileMenu:false }" class="scroll-smooth focus:scroll-auto">
        <div class="max-w-screen-xl mx-auto px-5">
            <x-home-header/>
        </div>
        <div class="max-w-screen-xl mx-auto px-5 text-blue-900">
            <main class="pt-16 pb-8 md:pt-12 md:pb-24">
                <div class="flex flex-col justify-center items-center gap-y-4">
                    <h1 class="text-3xl lg:text-4xl xl:text-5xl font-bold lg:tracking-tight xl:tracking-tighter text-center">
                        {{ __('Connect with the suppliers your company needs') }}
                    </h1>
                    <div class="flex justify-between space-x-10 mt-10">
                        <div class="flex flex-col items-center">
                            <ol class="list-decimal text-lg space-y-3 pl-5 sm:pl-0">
                                <li class="hover:text-blue-800 hover:underline font-medium cursor-pointer">{{ __('Explore the BOPS community supplier base') }}</li>
                                <li class="hover:text-blue-800 hover:underline font-medium cursor-pointer">{{ __('Post supplier searches and receive suggestions for qualified suppliers') }}</li>
                                <li class="hover:text-blue-800 hover:underline font-medium cursor-pointer">{{ __('Access detailed profiles and supplier reviews') }}</li>
                                <li class="hover:text-blue-800 hover:underline font-medium cursor-pointer">{{ __('Connect with suppliers and buyers via internal messaging') }}</li>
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
