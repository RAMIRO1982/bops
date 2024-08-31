<x-app-layout>
    <div
        class="relative xs:flex sm:flex xs:overflow-x-scroll md:flex md:overflow-x-auto md:justify-start sm:justify-center min-h-screen bg-dots-darker bg-center selection:text-white">
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-col md:flex-row justify-between mt-0 space-y-6 md:mt-16 md:space-y-0">
                <div class="flex flex-col w-full md:w-1/2 items-center space-y-4 border rounded-xl px-6 py-3 shadow-lg mr-10">
                    <div class="text-2xl font-bold text-[#336699] text-center">{{ __('Connect with the suppliers you need') }}</div>
                    <div class="text-lg text-center flex-grow">{{ __('Publish your') }} <span class="font-bold">{{ __('supplier search request') }}</span> {{ __('and receive recommendations from the community or proposals from companies that meet your requirements') }}</div>
                    <x-button class="mt-auto !text-base flex flex-row space-x-2"
                              x-on:click="loading = true; $dispatch('show-supplier-request-modal')">
                        <x-icons.user.plus class="stroke-white"/>
                        <div>{{ __('Request a supplier') }}</div>
                    </x-button>
                </div>
                <div class="flex flex-col w-full md:w-1/2 items-center space-y-4 border rounded-xl px-6 py-3 shadow-lg">
                    <div class="text-2xl font-bold text-[#336699] text-center">{{ __('Recommend trusted companies') }}</div>
                    <div class="text-lg text-center flex-grow">{{ __('Help community buyers connect with suppliers you know or have worked with') }}</div>
                    <x-button class="mt-auto !text-base flex flex-row space-x-2"
                              x-on:click="loading = true; document.location.href='{{ route('buyer-communities.index') }}'"
                    >
                        <x-icons.thumb.up class="stroke-white"/>
                        <div>{{ __('Recommend a supplier') }}</div>
                    </x-button>
                </div>
            </div>
        </div>
        <livewire:create-supplier-request :$coverages :$segments />
    </div>
</x-app-layout>
