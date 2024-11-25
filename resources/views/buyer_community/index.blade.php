<x-app-layout>
    <div
        class="relative xs:flex sm:flex xs:overflow-x-scroll md:flex md:overflow-x-auto md:justify-start sm:justify-center min-h-screen bg-dots-darker bg-center selection:text-white">
        <div class="max-w-screen-xl mx-auto w-full">
            <div class="mx-3 md:mx-0 md:border rounded-lg py-4 bg-gray-100">
                <div class="flex flex-row max-w-3xl items-center mx-auto px-2 md:px-0">
                    <img src="{{ auth()->user()->getFilamentAvatarUrl() }}"
                         alt="{{ auth()->user()->full_name }}" class="rounded-full size-11 border border-[#7F9CF5] bg-[#336699] mr-2">
                    <flux:modal.trigger name="show-create-publication-modal">
                        <flux:subheading size="lg" class="border rounded-full py-3 pl-5 w-full text-slate-500 bg-white cursor-text">{{ __('What do you want to ask or share?') }}</flux:subheading>
                    </flux:modal.trigger>
                </div>
            </div>
            <div class="flex justify-between items-center py-3 px-5 space-x-1">
                <livewire:community-members/>
                <div class="flex flex-row justify-end items-center space-x-2">
                    <x-button type="button" icon="user-plus" iconVariant="outline"
                                 x-tooltip="{{ __('Request a supplier') }}"
                                 x-on:click="loading = true; $dispatch('show-supplier-request-modal')">
                        {{ __('Request') }}
                    </x-button>
                </div>
            </div>

            <flux:separator class="!mt-0"/>

            <div class="mx-auto px-0 md:px-4 flex w-full !mt-10">

                <!-- Filter Section -->
                <div class="hidden md:block md:w-1/4 space-y-8">
                    <flux:navlist.group :heading="__('Your shortcuts')">
                        <flux:navlist x-data="{ all: {{ is_null(auth()->user()->community_id) ? 'true' : 'false'  }}, my_interest: false, my_industry: false, my_community: {{ is_null(auth()->user()->community_id) ? 'false' : 'true' }} }">
                            <flux:navlist.group :heading="__('Communities')" expandable>
                                <flux:navlist.item @all.window="all = true; my_interest = false; my_industry = false; my_community = false"
                                                   x-on:click="all = true; my_interest = false; my_industry = false; my_community = false; $dispatch('clear-segments'); $dispatch('clear-companies'); $dispatch('clear-communities')"
                                                   x-bind:class="{ '!text-[#336699]': all, '!text-gray-500': !all, '!bg-blue-100': all, '!bg-transparent': !all }"
                                                   icon="user-group">{{ __('The entire BOPS community') }}</flux:navlist.item>
                                @if(auth()->user()->community_id)
                                    <flux:navlist.item @my_community.window="all = false; my_interest = false; my_industry = false; my_community = true"
                                                       x-on:click="all = false; my_interest = false; my_industry = false; my_community = true; $dispatch('clear-segments'); $dispatch('clear-companies'); $dispatch('show-community-requests', {id: {{ auth()->user()->community_id }} })"
                                                       x-bind:class="{ '!text-[#336699]': my_community, '!text-gray-500': !my_community, '!bg-blue-100': my_community, '!bg-transparent': !my_community }"
                                                       icon="user-group" x-tooltip="{{ auth()->user()->community->name }}">{{ Str::limit(auth()->user()->community->name, 29, '...') }}</flux:navlist.item>
                                @endif
                            </flux:navlist.group>

                            <flux:navlist.item x-on:click="all = false; my_interest = true; my_industry = false; my_community = false; $dispatch('clear-segments'); $dispatch('clear-companies'); $dispatch('clear-communities'); $dispatch('show-request-in-my-interest')"
                                               x-bind:class="{ '!text-[#336699]': my_interest, '!text-gray-500': !my_interest, '!bg-blue-100': my_interest, '!bg-transparent': !my_interest }"
                                               icon="list-bullet">{{ __('Requests in your interest categories') }}</flux:navlist.item>

                            <flux:navlist.item x-on:click="all = false; my_interest = false; my_industry = true; my_community = false; $dispatch('clear-segments'); $dispatch('clear-companies'); $dispatch('clear-communities'); $dispatch('show-companies-in-my-industry')"
                                               x-bind:class="{ '!text-[#336699]': my_industry, '!text-gray-500': !my_industry, '!bg-blue-100': my_industry, '!bg-transparent': !my_industry }"
                                               icon="list-bullet">{{ __('Publications in your business sector') }}</flux:navlist.item>
                        </flux:navlist>
                    </flux:navlist.group>

                    <flux:separator/>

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
        <livewire:create-buyer-publication/>
        <livewire:create-buyer-publication-response/>
    </div>
</x-app-layout>
