<x-app-layout>
    <div
        class="relative xs:flex sm:flex xs:overflow-x-scroll md:flex md:overflow-x-auto md:justify-start sm:justify-center min-h-screen bg-dots-darker bg-center selection:text-white">
        <div class="max-w-7xl mx-auto w-full">
            <div class="flex justify-between items-center mb-8 border-b px-5 pt-3 shadow-md">
                <div class="mr-1 md:mr-0">
                    <flux:heading class="!text-lg md:!text-xl !text-[#336699]">{{ __('Buyers are asking for supplier recommendations') }}</flux:heading>
                    <div class="hidden md:flex flex-row items-center space-x-2" x-data="{ all: true, my_interest: false, my_industry: false }">
                        <flux:subheading class="!text-[#336699] capitalize">{{ __('View requests') }}:</flux:subheading>
                        <flux:navbar>
                            <flux:navbar.item @all.window="all = true; my_interest = false; my_industry = false"
                                              x-data
                                              x-on:click="all = true; my_interest = false; my_industry = false; $dispatch('clear-segments'); $dispatch('clear-companies')"
                                              x-bind:class="{ '!text-[#336699]': all, '!text-gray-500': !all, '!bg-blue-100': all, '!bg-transparent': !all }">
                                {{ __('All') }}
                            </flux:navbar.item>
                            <flux:navbar.item x-on:click="all = false; my_interest = true; my_industry = false; $dispatch('show-request-in-my-interest')"
                                              x-bind:class="{ '!text-[#336699]': my_interest, '!text-gray-500': !my_interest, '!bg-blue-100': my_interest, '!bg-transparent': !my_interest }">
                                {{ __('My interest categories') }}
                            </flux:navbar.item>
                            <flux:navbar.item x-on:click="all = false; my_interest = false; my_industry = true; $dispatch('show-companies-in-my-industry')"
                                              x-bind:class="{ '!text-[#336699]': my_industry, '!text-gray-500': !my_industry, '!bg-blue-100': my_industry, '!bg-transparent': !my_industry }">
                                {{ __('Companies in my industry') }}
                            </flux:navbar.item>
                        </flux:navbar>
                    </div>
                </div>
                <div class="flex flex-row justify-end items-center space-x-2">
                    <flux:button variant="ghost" icon="user-plus" iconVariant="outline"
                                 x-tooltip="{{ __('Request a supplier') }}"
                                 class="!bg-blue-50 hover:!bg-blue-100 !text-[#336699]"
                                 x-on:click="loading = true; $dispatch('show-supplier-request-modal')">
                        {{ __('Request') }}
                    </flux:button>
                    <flux:button href="{{ route('supplier-requests.index') }}" variant="ghost" icon="folder"
                                 iconVariant="outline" x-tooltip="{{ __('Go to my requests') }}"
                                 class="!bg-blue-50 hover:!bg-blue-100 !text-[#336699]"
                                 x-on:click="loading = true;">
                        {{ __('My requests') }}
                    </flux:button>
                </div>
            </div>
            <div class="mx-auto mt-4 px-0 md:px-4 flex w-full">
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
