<x-guest-layout>
    <div x-data="{ findSuppliers: false, getClients: false, mobileMenu:false }" class="scroll-smooth focus:scroll-auto">
        <div class="max-w-screen-xl mx-auto px-5">
            <x-home-header/>
        </div>
        <div class="max-w-screen-xl mx-auto px-5 text-[#336699]">
            <main class="pt-16 pb-8 md:pt-12 md:pb-24">
                <div class="flex flex-col justify-center items-center gap-y-4">
                    <h1 class="text-3xl lg:text-4xl xl:text-5xl font-bold lg:tracking-tight xl:tracking-tighter text-center">
                        {{ __('Connect with the suppliers your company needs') }}
                    </h1>
                    <div class="flex justify-between items-center space-x-10 mt-10"
                         x-data="{ suppliersList: true, findSupplier: false, showSupplier: false, showChat: false,
                            toggleVideo(activeVideo) {
                                this.suppliersList = activeVideo === 'suppliersList';
                                this.findSupplier = activeVideo === 'findSupplier';
                                this.showSupplier = activeVideo === 'showSupplier';
                                this.showChat = activeVideo === 'showChat';
                            }
                        }">
                        <div class="flex flex-col items-center">
                            <ol class="list-decimal text-lg space-y-3 pl-5 sm:pl-0">
                                <li class="hover:text-cyan-600 hover:underline font-medium cursor-pointer"
                                    @click="toggleVideo('suppliersList')">{{ __('Explore the BOPS community supplier base') }}</li>
                                <li class="hover:text-cyan-600 hover:underline font-medium cursor-pointer"
                                    @click="toggleVideo('findSupplier')">{{ __('Post supplier searches and receive suggestions for qualified suppliers') }}</li>
                                <li class="hover:text-cyan-600 hover:underline font-medium cursor-pointer"
                                    @click="toggleVideo('showSupplier')">
                                    {{ __('Access detailed profiles and supplier reviews') }}</li>
                                <li class="hover:text-cyan-600 hover:underline font-medium cursor-pointer"
                                    @click="toggleVideo('showChat')">
                                    {{ __('Connect with suppliers and buyers via internal messaging') }}</li>
                            </ol>
                            <div class="flex justify-center mt-12">
                                <x-button class="!text-xl"
                                          x-on:click="location.href='{{ route('register') }}'">{{ __('Start searching for suppliers') }}</x-button>
                            </div>
                        </div>
                        <div class="hidden md:block">
                            <iframe width="560" height="315" x-show="suppliersList"
                                    src="https://www.youtube.com/embed/SD6TKNwxpk8?si=7fJTsOBnge3zgPkq"
                                    title="YouTube video player" frameborder="0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                    referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>

                            <iframe width="560" height="315" x-show="findSupplier"
                                    src="https://www.youtube.com/embed/6drAhRUbyQ0?si=-8zhW6iVDlfgLUSR"
                                    title="YouTube video player" frameborder="0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                    referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>

                            <iframe width="560" height="315" x-show="showSupplier"
                                    src="https://www.youtube.com/embed/SD6TKNwxpk8?si=7fJTsOBnge3zgPkq"
                                    title="YouTube video player" frameborder="0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                    referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>

                            <iframe width="560" height="315" x-show="showChat"
                                    src="https://www.youtube.com/embed/nG9BhzfXFm4?si=eJ-s3GRstDTSgsKK"
                                    title="YouTube video player" frameborder="0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                    referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
    <footer class="my-20">
        <p class="text-center text-sm text-slate-500">Copyright © 2024 BOPS. All rights reserved.</p>
    </footer>
</x-guest-layout>
