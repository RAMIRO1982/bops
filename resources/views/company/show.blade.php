<x-app-layout>
    <div
        class="relative xs:flex sm:flex xs:overflow-x-scroll md:flex md:overflow-x-auto md:justify-start sm:justify-center min-h-screen bg-dots-darker bg-center selection:text-white">
        <div class="max-w-7xl mx-auto p-6 pt-0 lg:p-8 lg:pt-4">
            <div class="relative px-4 sm:px-8 lg:px-12">
                <div class="mx-auto max-w-2xl md:max-w-4xl">
                    <div class="flex flex-col space-y-10">
                        <div>
                            <div class="flex flex-row items-center space-x-2">
                                @if($company->logo)
                                    <div class="flex !items-center size-24 rounded">
                                        <img src="{{ Storage::disk('s3')->url($company->logo) }}" alt="" />
                                    </div>
                                @endif

                                <flux:heading size="xl" class="!text-[#336699] leading-5">{{ $company->name }}</flux:heading>
                            </div>

                            <flux:subheading class="!text-[#336699]">{{ $company->description }}</flux:subheading>
                        </div>

                        <div class="flex flex-col md:flex-row md:space-x-10">
                            <div class="flex flex-col w-full md:w-1/2">
                                <x-company.attributes :$company/>
                            </div>

                            <div class="flex flex-col w-full md:w-1/2 space-y-4">
                                <div class="flex flex-row">
                                    <div x-data class="ml-4"
                                         x-on:click="loading = true; $dispatch('show-reviews', { companyId: {{ $company->id }} })">
                                        <livewire:company-rating :$company :showUserRating="true" :static="false" lazy />
                                    </div>

                                    <livewire:company-reviews lazy />

                                    @if(auth()->check() && auth()->user()->isBuyer() && !auth()->user()->leftReview($company->id))
                                        <flux:button type="button" variant="ghost" size="xs"
                                                     x-on:click="$dispatch('rate-company', {companyId: {{ $company->id }} })"
                                                     @refresh-rating.window="location.reload()"
                                                     class="!bg-[#f8d525] hover:!bg-yellow-500 !text-gray-800 ml-4"
                                        >
                                            {{ __('Enter a rating!') }}
                                        </flux:button>
                                        <livewire:rate-company lazy />
                                    @endauth
                                </div>

                                @if(!empty($company->website))
                                    <a
                                        class="flex flex-row items-center font-medium justify-center space-x-2 dark:disabled:opacity-75 h-8 text-sm rounded-md px-3 bg-transparent hover:bg-zinc-800/5 dark:hover:bg-white/15 text-zinc-800 dark:text-white !text-[#336699] w-fit"
                                        href="{{ addHttpIfNeeded($company->website) }}" target="_blank">
                                        <flux:icon.globe-alt />
                                        <div>{{ __('Website') }}</div>
                                    </a>
                                @endif

                                @if(!empty($company->email))
                                    <a
                                        class="flex flex-row items-center font-medium justify-center space-x-2 dark:disabled:opacity-75 h-8 text-sm rounded-md px-3 bg-transparent hover:bg-zinc-800/5 dark:hover:bg-white/15 text-zinc-800 dark:text-white !text-[#336699] w-fit"
                                        href="mailto:{{ $company->email }}?subject={{ __('Hello! I saw your contact on BOPS') }}"
                                        x-tooltip="{{ __('Company email') }}" target="_blank">
                                        <flux:icon.envelope />
                                        <div>{{ $company->email }}</div>
                                    </a>
                                @endif

                                @if(!empty($company->whatsapp))
                                    <a
                                        class="flex flex-row items-center font-medium justify-center space-x-2 dark:disabled:opacity-75 h-8 text-sm rounded-md px-3 bg-transparent hover:bg-zinc-800/5 dark:hover:bg-white/15 text-zinc-800 dark:text-white !text-[#336699] w-fit"
                                        href="whatsapp://send?phone={{ preg_replace('/[^0-9]/', '', $company->whatsapp) }}&text={{ __('Hello! I saw your contact on BOPS') }}"
                                        x-tooltip="{{ __('Company WhatsApp') }}" target="_blank">
                                        <x-icons.whatsapp width="6"/>
                                        <div>{{ $company->whatsapp }}</div>
                                    </a>
                                @endif

                                @if(!auth()->check() || auth()->user()->isBuyer())
                                    @foreach($company->sellers as $seller)
                                        @if(!empty($seller->sales_email))
                                            <a
                                                class="flex flex-row items-center font-medium justify-center space-x-2 dark:disabled:opacity-75 h-8 text-sm rounded-md px-3 bg-transparent hover:bg-zinc-800/5 dark:hover:bg-white/15 text-zinc-800 dark:text-white !text-[#336699] w-fit"
                                                href="mailto:{{ $seller->sales_email }}?subject={{ __('Hello! I saw your contact on BOPS') }}"
                                                x-tooltip="{{ __('Sales email') }}" target="_blank">
                                                <flux:icon.envelope />
                                                <div>{{ $seller->sales_email }}</div>
                                            </a>
                                        @endif

                                        @if(!empty($seller->whatsapp))
                                            <a
                                                class="flex flex-row items-center font-medium justify-center space-x-2 dark:disabled:opacity-75 h-8 text-sm rounded-md px-3 bg-transparent hover:bg-zinc-800/5 dark:hover:bg-white/15 text-zinc-800 dark:text-white !text-[#336699] w-fit"
                                                href="whatsapp://send?phone={{ preg_replace('/[^0-9]/', '', $seller->whatsapp) }}&text={{ __('Hello! I saw your contact on BOPS') }}"
                                                x-tooltip="{{ __('Sales WhatsApp') }}" target="_blank">
                                                <x-icons.whatsapp width="6"/>
                                                <div>{{ $seller->whatsapp }}</div>
                                            </a>
                                        @endif

                                        @if(!empty($seller->phone))
                                            <a
                                                class="flex flex-row items-center font-medium justify-center space-x-2 dark:disabled:opacity-75 h-8 text-sm rounded-md px-3 bg-transparent hover:bg-zinc-800/5 dark:hover:bg-white/15 text-zinc-800 dark:text-white !text-[#336699] w-fit"
                                                href="{{ addHttpIfNeeded($company->website) }}" target="_blank"
                                                x-tooltip="{{ __('Sales phone') }}" >
                                                <flux:icon.phone />
                                                <div>{{ $seller->phone }}</div>
                                            </a>
                                        @endif
                                    @endforeach
                                @endif

                                @if(!empty($company->catalog))
                                    <a
                                        class="flex flex-row items-center font-medium justify-center space-x-2 dark:disabled:opacity-75 h-8 text-sm rounded-md px-3 bg-transparent hover:bg-zinc-800/5 dark:hover:bg-white/15 text-zinc-800 dark:text-white !text-[#336699] w-fit"
                                        href="{{ addHttpIfNeeded($company->catalog) }}" target="_blank">
                                        <flux:icon.link />
                                        <div>{{ __('Catalog URL') }}</div>
                                    </a>
                                @endif

                                @if(!empty($company->video_link))
                                    <a
                                        class="flex flex-row items-center font-medium justify-center space-x-2 dark:disabled:opacity-75 h-8 text-sm rounded-md px-3 bg-transparent hover:bg-zinc-800/5 dark:hover:bg-white/15 text-zinc-800 dark:text-white !text-[#336699] w-fit"
                                        href="{{ addHttpIfNeeded($company->video_link) }}" target="_blank">
                                        <flux:icon.video-camera />
                                        <div>{{ __('Video') }}</div>
                                    </a>
                                @endif

                                @if(auth()->check() && auth()->user()->isBuyer() && $company->id != auth()->user()->company_id)
                                    <x-button type="button" icon="chat-bubble-bottom-center-text"
                                              class="contact-button w-fit"
                                              @click="loading = true; $dispatch('show-contact-company', {id: {{ $company->id }}})"
                                              size="sm"
                                    >
                                        {{ __('Contact') }}
                                    </x-button>

                                    @if(isset($coverages))
                                        <livewire:contact-company :$coverages lazy />
                                    @endif
                                @endif

                                @if(count($similarCompanies) > 0)
                                    <div class="flex border border-gray-400 rounded p-2 grid grid-cols-1">
                                        <div class="mb-1 text-[#336699] text-lg font-semibold text-center">{{ __('Similar companies') }}
                                        </div>
                                        <div class="w-full">
                                            <ul class="max-w-md space-y-1 list-inside ">
                                                @foreach($similarCompanies as $similarCompany)
                                                    <a href="{{ route('company.show', $similarCompany) }}"
                                                       class="inline-flex items-center justify-center p-5 text-base font-medium text-[#336699] rounded-lg bg-transparent hover:text-gray-900 hover:bg-gray-100    ">
                                                        @if($similarCompany->logo)
                                                            <img src="{{ Storage::disk('s3')->url($similarCompany->logo)  }}"
                                                                 alt="logo" class="w-5 h-5 me-3"/>
                                                        @endif
                                                        <span class="w-full text-[#336699]">{{ $similarCompany->name }}</span>
                                                    </a>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
