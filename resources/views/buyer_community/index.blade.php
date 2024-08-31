<x-app-layout>
    <div
        class="relative xs:flex sm:flex xs:overflow-x-scroll md:flex md:overflow-x-auto md:justify-start sm:justify-center min-h-screen bg-dots-darker bg-center selection:text-white">
        <div class="max-w-7xl mx-auto w-full">
            <div class="flex justify-between items-center mb-8 border-b p-5 shadow-md">
                <div class="mr-1 md:mr-0">
                    <div class="text-lg md:text-2xl font-bold text-[#336699]">{{ __('Buyers are asking for supplier recommendations') }}</div>
                    <div class="hidden md:flex flex-row text-[#336699] text-base items-center" x-data="{ all: true, my_interest: false, my_industry: false }">
                        <div class="font-extrabold mr-2">{{ __('View requests') }}:</div>
                        <div @all.window="all = true; my_interest = false; my_industry = false"
                             x-on:click="all = true; my_interest = false; my_industry = false; $dispatch('clear-segments'); $dispatch('clear-companies')"
                             :class="{ 'text-[#336699]': all, 'text-gray-500': !all, 'bg-blue-100': all, 'bg-transparent': !all }"
                             class="text-gray-500 cursor-pointer rounded-full px-2 hover:bg-blue-100 hover:text-[#336699]">{{ __('All') }}</div>
                        <div class="mx-0.5 font-extrabold text-gray-300">|</div>
                        <div x-on:click="all = false; my_interest = true; my_industry = false; $dispatch('show-request-in-my-interest')"
                             :class="{ 'text-[#336699]': my_interest, 'text-gray-500': !my_interest, 'bg-blue-100': my_interest, 'bg-transparent': !my_interest }"
                             class="text-gray-500 cursor-pointer rounded-full px-2 hover:bg-blue-100 hover:text-[#336699]">{{ __('My interest categories') }}</div>
                        <div class="mx-0.5 font-extrabold text-gray-300">|</div>
                        <div x-on:click="all = false; my_interest = false; my_industry = true; $dispatch('show-companies-in-my-industry')"
                             :class="{ 'text-[#336699]': my_industry, 'text-gray-500': !my_industry, 'bg-blue-100': my_industry, 'bg-transparent': !my_industry }"
                            class="text-gray-500 cursor-pointer rounded-full px-2 hover:bg-blue-100 hover:text-[#336699]">{{ __('Companies in my industry') }}</div>
                    </div>
                </div>
                <div class="flex flex-row justify-end items-center space-x-2">
                    <button class="flex flex-col items-center group rounded-full bg-blue-50 px-4 py-1 hover:bg-blue-100 w-[125px]"
                            x-tooltip="{{ __('Request a supplier') }}"
                            x-on:click="loading = true; $dispatch('show-supplier-request-modal')"
                    >
                        <x-icons.user.plus/>
                        <div class="text-sm text-[#336699] font-medium">{{ __('Request') }}</div>
                    </button>
                    <button class="hidden md:flex flex-col items-center group rounded-full bg-blue-50 px-4 py-1 hover:bg-blue-100 w-[125px]"
                            x-tooltip="{{ __('Go to my requests') }}"
                            x-on:click="loading = true; document.location.href='{{ route('supplier-requests.index') }}'"
                    >
                        <x-icons.folder/>
                        <div class="text-sm text-[#336699] font-medium">{{ __('My requests') }}</div>
                    </button>
                </div>
            </div>
            <div class="container mx-auto mt-4 px-0 md:px-4 flex w-full">
                <!-- Filter Section -->
                <div class="w-0 md:w-1/4">
                    <livewire:community-filters lazy :$coverages :$segments />
                    <livewire:community-searches/>
                </div>

                <!-- Post List -->
                <div class="w-full md:w-3/4 ml-0 md:ml-4">
                    <livewire:buyer-community-table/>
                </div>
            </div>
        </div>
        <livewire:create-supplier-request :$coverages :$segments />
    </div>
</x-app-layout>
