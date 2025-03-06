<x-guest-layout>
    <div x-data="{ findSuppliers: false, getClients: false, mobileMenu:false }" class="scroll-smooth focus:scroll-auto">
        <div class="max-w-screen-xl mx-auto px-5">
            <x-home-header/>
        </div>
        <div class="max-w-screen-xl mx-auto px-5">
            <main class="pt-10 md:pt-16 pb-8 md:pt-12 md:pb-24">
                <div class="flex flex-col justify-center items-center space-y-12">
                    <div class="space-y-8">
                        <flux:heading class="!text-3xl md:!text-5xl text-center !text-[#336699] md:max-w-6xl mx-auto">
                            {{ __('Find reliable suppliers and optimize your purchasing management') }}
                        </flux:heading>
                        <flux:subheading size="xl">{{ __('Post, connect and make better purchasing decisions. With BOPS, get recommendations and referrals from suppliers from a community that shares knowledge and experience.') }}</flux:subheading>
                    </div>

                    <div class="flex flex-col justify-center items-center">
                        <flux:heading size="xl" class="!text-[#336699] text-center">
                            {{ __('What would you like to do with BOPS?') }}
                        </flux:heading>
                        <div class="mt-6 flex flex-col sm:flex-row gap-3">
                            <flux:button variant="ghost"
                                         class="!bg-[#336699] !text-lg !text-white hover:!bg-cyan-600 w-96 h-fit text-pretty"
                                         x-on:click="findSuppliers = true; getClients = false;
                                            $nextTick(() => {
                                                setTimeout(() => { $refs.findSuppliers.scrollIntoView({ behavior: 'smooth' }) }, 100)
                                            })">
                                <flux:icon.magnifying-glass/>
                                {{ __('Finding suppliers and improving purchasing management') }}
                            </flux:button>
                            <flux:button variant="ghost"
                                         class="!text-[#336699] !text-lg border-2 !border-[#336699] hover:!bg-blue-100  w-96 h-fit text-pretty"
                                         x-on:click="getClients=true; findSuppliers=false;
                                            $nextTick(() => {
                                                setTimeout(() => { $refs.getClients.scrollIntoView({ behavior: 'smooth' }) }, 100)
                                            })">
                                <flux:icon.user-group />
                                {{ __('Get clients and increase the visibility of your company') }}
                            </flux:button>
                        </div>
                    </div>
                </div>
            </main>
            <div x-cloak x-ref="findSuppliers" x-show="findSuppliers == true" x-transition
                 class="mb-10 p-10 bg-gray-100 rounded-2xl">
                <div>
                    <flux:heading size="xl" class="!text-[#336699]">
                        {{ __('Connect with trusted suppliers and make better purchasing decisions') }}
                    </flux:heading>
                    <flux:subheading size="xl">
                        {{ __('Register as a buyer on BOPS and get access to:') }}
                    </flux:subheading>
                </div>
                <div class="grid sm:grid-cols-2 md:grid-cols-2 mt-8 gap-x-12 gap-y-6">
                    <div class="flex gap-4 items-start">
                        <div class="mt-1 bg-[#f8d525] rounded-full p-2 w-8 h-8 shrink-0">
                            <flux:icon.hand-thumb-up class="!size-5 -mt-[1px] -ml-[1px]" />
                        </div>
                        <flux:heading size="lg">
                            {{ __('Request and share supplier recommendations with other buyers') }}
                        </flux:heading>
                    </div>
                    <div class="flex gap-4 items-start">
                        <div class="mt-1 bg-[#f8d525] rounded-full pt-1 pl-1 w-8 h-8 shrink-0">
                            <flux:icon.chat-bubble-bottom-center-text class="!size-5 mt-0.5 ml-0.5"/>
                        </div>
                        <flux:heading size="lg">
                            {{ __('Start direct conversations with buyers and sellers of your interest') }}
                        </flux:heading>
                    </div>
                    <div class="flex gap-4 items-start">
                        <div class="mt-1 bg-[#f8d525] rounded-full pt-1 pl-1 w-8 h-8 shrink-0">
                            <flux:icon.star class="!size-5 mt-0.5 ml-0.5"/>
                        </div>
                        <flux:heading size="lg">
                            {{ __('View complete supplier profiles, including experience and ratings') }}
                        </flux:heading>
                    </div>
                    <div class="flex gap-4 items-start">
                        <div class="mt-1 bg-[#f8d525] rounded-full pt-1 pl-1 w-8 h-8 shrink-0">
                            <flux:icon.magnifying-glass class="!size-5 mt-0.5 ml-0.5"/>
                        </div>
                        <flux:heading size="lg">
                            {{ __('Browse a supplier directory with advanced search filters') }}
                        </flux:heading>
                    </div>
                </div>
                <div class="flex justify-center mt-12">
                    <flux:button variant="ghost" class="!text-xl !bg-[#f8d525] hover:!bg-yellow-500 active:!bg-yellow-500 !text-gray-800 transition ease-in-out duration-150"
                              href="{{ route('register') }}">{{ __('Start now') }}</flux:button>
                </div>
            </div>
            <div x-cloak x-ref="getClients" x-show="getClients == true" x-transition
                 class="mb-10 p-10 bg-gray-100 rounded-2xl">
                <div>
                    <flux:heading size="xl" class="!text-[#336699]">
                        {{ __('Increase your visibility and connect with buyers interested in what you offer') }}
                    </flux:heading>
                    <flux:subheading size="xl">
                        {{ __('Register as a seller on BOPS and get access to:') }}
                    </flux:subheading>
                </div>
                <div class="grid sm:grid-cols-2 md:grid-cols-2 mt-8 gap-x-12 gap-y-6">
                    <div class="flex gap-4 items-start">
                        <div class="mt-1 bg-[#f8d525] rounded-full w-8 h-8 shrink-0">
                            <flux:icon.check-badge class="!size-5 mt-1.5 ml-1.5"/>
                        </div>
                        <flux:heading size="lg">
                            {{ __('Create a detailed profile to stand out to the buying community') }}
                        </flux:heading>
                    </div>
                    <div class="flex gap-4 items-start">
                        <div class="mt-1 bg-[#f8d525] rounded-full pt-1 pl-1 w-8 h-8 shrink-0">
                            <flux:icon.bell class="!size-5 mt-0.5 ml-0.5" />
                        </div>
                        <flux:heading size="lg">
                            {{ __('Receive notifications of opportunities that match your offer') }}
                        </flux:heading>
                    </div>
                    <div class="flex gap-4 items-start">
                        <div class="mt-1 bg-[#f8d525] rounded-full pt-1 pl-1 w-8 h-8 shrink-0">
                            <flux:icon.magnifying-glass-plus class="!size-5 mt-0.5 ml-0.5"/>
                        </div>
                        <flux:heading size="lg">
                            {{ __('Browse and apply to vendor requests filtered by your criteria') }}
                        </flux:heading>
                    </div>
                    <div class="flex gap-4 items-start">
                        <div class="mt-1 bg-[#f8d525] rounded-full pt-1 pl-1 w-8 h-8 shrink-0">
                            <flux:icon.chat-bubble-bottom-center class="!size-5 mt-0.5 ml-0.5"/>
                        </div>
                        <flux:heading size="lg">
                            {{ __('Interact directly with buyers interested in your products or services') }}
                        </flux:heading>
                    </div>
                </div>
                <div class="flex justify-center mt-12">
                    <flux:button variant="ghost" class="!text-xl !bg-[#f8d525] hover:!bg-yellow-500 active:!bg-yellow-500 !text-gray-800 transition ease-in-out duration-150"
                                 href="{{ route('register') }}">{{ __('Start now') }}</flux:button>
                </div>
            </div>
        </div>
    </div>
    <footer class="my-18">
        <p class="text-center text-sm text-slate-500">Copyright © 2024 BOPS. All rights reserved.</p>
    </footer>
</x-guest-layout>
