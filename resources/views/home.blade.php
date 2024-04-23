<x-app-layout>
    @if(auth()->check())
        @livewire('company-registration-reminder')
    @endif
    <div
        class="relative xs:flex sm:flex xs:overflow-x-scroll md:flex md:overflow-x-auto md:justify-start sm:justify-center min-h-fit bg-dots-darker bg-center bg-gray-100 selection:bg-red-500 selection:text-white">
        <div class="max-w-7xl mx-auto p-6 pt-0 lg:p-8 lg:pt-4">
            @if(auth()->check() && auth()->user()->isSupplier())
                <div class="text-2xl font-bold">{{ __('Look for active sales opportunities by:') }}</div>
            @endif
            <livewire:home-searches/>
            @if(!auth()->check() || auth()->user()->isBuyer())
                    <div class="w-full">
                        <div class="animate-pulse flex space-x-4">
                            <div class="flex-1 space-y-6">
                                <div class="space-y-3">
                                    <div class="grid grid-cols-7 gap-4">
                                        <div class="h-8 bg-slate-200 rounded col-span-1"></div>
                                        <div class="h-8 bg-slate-200 rounded col-span-1"></div>
                                        <div class="h-8 bg-slate-200 rounded col-span-1"></div>
                                        <div class="h-8 bg-slate-200 rounded col-span-1"></div>
                                        <div class="h-8 bg-slate-200 rounded col-span-1"></div>
                                        <div class="h-8 bg-slate-200 rounded col-span-1"></div>
                                        <div class="h-8 bg-slate-200 rounded col-span-1"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <div class="mt-0 md:mt-4">
                    <div class="flex">
                        <livewire:buyer-home-table/>
                    </div>
                </div>
            @elseif(auth()->user()->isSupplier())
                <livewire:supplier-home-filters lazy />
                <div class="mt-0 md:mt-4">
                    <div class="flex">
                        <livewire:supplier-home-table/>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
