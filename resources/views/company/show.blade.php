<x-app-layout>
    <div
        class="relative xs:flex sm:flex xs:overflow-x-scroll md:flex md:overflow-x-auto md:justify-start sm:justify-center min-h-screen bg-dots-darker bg-center selection:text-white">
        <div class="max-w-7xl mx-auto p-6 pt-0 lg:p-8 lg:pt-4">
            <div class="relative px-4 sm:px-8 lg:px-12">
                <div class="mx-auto max-w-2xl lg:max-w-5xl">
                    <div class="grid grid-cols-1 gap-y-2 lg:grid-cols-2 lg:grid-rows-[auto_1fr] md:gap-y-4">
                        <div class="lg:pl-20">
                            <div class="hidden md:block max-w-xs px-2.5 lg:max-w-none">
                                @if($company->logo)
                                    <img alt="" loading="lazy" decoding="async" data-nimg="1"
                                         class="rounded-2xl w-52 -ml-2 mb-2"
                                         src="{{ Storage::disk('s3')->url($company->logo)  }}"
                                         style="color: transparent;"/>
                                @endif

                                <div @class(["flex flex-row -ml-2", "mt-16" => !$company->logo]) >
                                    <span x-data
                                          x-on:click="loading = true; $dispatch('show-reviews', { companyId: {{ $company->id }} })">
                                        <livewire:company-rating :$company :showUserRating="true" :static="false" lazy />
                                    </span>

                                    @if(auth()->check() && auth()->user()->isBuyer() && !auth()->user()->leftReview($company->id))
                                        <flux:button type="button" variant="ghost" size="xs"
                                                     x-on:click="$dispatch('rate-company', {companyId: {{ $company->id }} })"
                                                     @refresh-rating.window="location.reload()"
                                                     class="!bg-[#f8d525] hover:!bg-yellow-500 !text-gray-800 ml-4"
                                        >{{ __('Enter a rating!') }}</flux:button>
                                        <livewire:rate-company lazy />
                                    @endauth
                                </div>

                                <livewire:company-reviews lazy />
                            </div>
                        </div>
                        <div class="lg:order-first lg:row-span-2">
                            <flux:heading size="xl" class="!text-[#336699]">{{ $company->name }}</flux:heading>
                            <flux:subheading>{{ $company->description }}</flux:subheading>

                            <dl class="mt-5 max-w-lg divide-y divide-gray-200 space-y-3">
                                @if($company->segments->count() > 0)
                                    <div>
                                        <flux:heading class="flex flex-row space-x-1">
                                            <div>{{ __('Industry') }}:</div>
                                            <flux:subheading>
                                                {{ $company->segments()->first()->industry->name }}
                                            </flux:subheading>
                                        </flux:heading>
                                    </div>

                                    <x-company.attribute.list attributeName="Segments" :elements="$company->segments->map(fn($segment) => ['name' => $segment->name])"/>
                                @endif

                                @if($company->activities->count() > 0)
                                    <x-company.attribute.list attributeName="Activities" :elements="$company->activities->map(fn($activity) => ['name' => $activity->description])"/>
                                @endif

                                @if($company->locations->count() > 0)
                                    <x-company.attribute.list attributeName="Locations" :elements="$company->locations->map(fn($location) => ['name' => $location->name])"/>
                                @endif

                                @if($company->coverages->count() > 0)
                                    <x-company.attribute.list attributeName="Coverage" :elements="$company->coverages->map(fn($coverage) => ['name' => $coverage->getCustomName()])"/>
                                @endif

                                @if($company->products->count() > 0)
                                    <x-company.attribute.list attributeName="Products and Services" :elements="$company->products->map(fn($product) => ['name' => $product->description])"/>
                                @endif

                                @if($company->clients->count() > 0)
                                    <x-company.attribute.list attributeName="Clients" :elements="$company->clients->map(fn($client) => ['name' => $client->name])"/>
                                @endif

                                @if($company->certifications->count() > 0)
                                    <x-company.attribute.list attributeName="Certifications" :elements="$company->certifications->map(fn($certification) => ['name' => $certification->name])"/>
                                @endif

                                @if((!auth()->check() || auth()->user()->isBuyer()) && $company->sellerPaymentTerms()->count() > 0)
                                    <x-company.attribute.list attributeName="Payment term accepted" :elements="$company->sellerPaymentTerms->map(fn($payment) => ['name' => $payment->detail])"/>
                                @endif

                                @if(auth()->check() && auth()->user()->isSeller() && $company->buyerPaymentTerms()->count() > 0)
                                    <x-company.attribute.list attributeName="Payment term to suppliers" :elements="$company->buyerPaymentTerms->map(fn($payment) => ['name' => $payment->detail])"/>
                                @endif

                                @if(!empty($company->differential))
                                    <div class="flex flex-col justify-center pt-3">
                                        <flux:heading>{{ __('Differential between the company and its competitors') }}:</flux:heading>
                                        <flux:subheading>{{ $company->differential }}</flux:subheading>
                                    </div>
                                @endif

                                @if(!empty($company->type_clients))
                                    <div class="flex flex-row pt-3 space-x-1">
                                        <flux:heading>{{ __('Type of Clients') }}:</flux:heading>
                                        <flux:subheading>{{ $company->type_clients }}</flux:subheading>
                                    </div>
                                @endif

                                @if(!empty($company->foundation_year))
                                    <div class="flex flex-row pt-3 space-x-1">
                                        <flux:heading>{{ __('Foundation') }}:</flux:heading>
                                        <flux:subheading>{{ $company->foundation_year }}</flux:subheading>
                                    </div>
                                @endif

                                @if(!empty($company->tax_id))
                                    <div class="flex flex-row pt-3 space-x-1">
                                        <flux:heading>{{ __('Tax ID') }}:</flux:heading>
                                        <flux:subheading>{{ $company->tax_id }}</flux:subheading>
                                    </div>
                                @endif

                                @if(!empty($company->address))
                                    <div class="flex flex-col justify-center pt-3">
                                        <flux:heading>{{ __('Company main address') }}:</flux:heading>
                                        <flux:subheading>{{ $company->address }}</flux:subheading>
                                    </div>
                                @endif

                                @if(!empty($company->sales))
                                    <div class="flex flex-row pt-3 space-x-1">
                                        <flux:heading>{{ __('Last year sales (USD)') }}:</flux:heading>
                                        <flux:subheading>{{ $company->sales }}</flux:subheading>
                                    </div>
                                @endif

                                @if(!empty($company->employees))
                                    <div class="flex flex-row pt-3 space-x-1">
                                        <flux:heading>{{ __('Employees') }}:</flux:heading>
                                        <flux:subheading>{{ $company->employees }}</flux:subheading>
                                    </div>
                                @endif

                                <div class="flex flex-row pt-3 space-x-1">
                                    <flux:heading>{{ __('Company Type') }}:</flux:heading>
                                    <flux:subheading>{{ $company->public ? __('Public') : __('Private') }}</flux:subheading>
                                </div>
                            </dl>
                        </div>
                        <div class="lg:pl-20">
                            <ul role="list">
                                @if(!empty($company->website))
                                    <li class="flex">
                                        <a target="_blank" href="{{ addHttpIfNeeded($company->website) }}"
                                           class="group flex text-sm font-medium text-[#336699] transition hover:text-cyan-600"
                                        >
                                            <x-icons.web width="6"/>
                                            <span class="ml-4">{{ __('Website') }}</span>
                                        </a>
                                    </li>
                                @endif
                                @if(!empty($company->email))
                                    <li class="mt-4 flex">
                                        <a
                                            class="group flex text-sm font-medium text-[#336699] transition hover:text-cyan-600"
                                            href="mailto:{{ $company->email }}?subject={{ __('Hello! I saw your contact on BOPS') }}"
                                            x-tooltip="{{ __('Company email') }}">
                                            <x-icons.mail width="6"/>
                                            <span class="ml-4">{{ $company->email }}</span>
                                        </a>
                                    </li>
                                @endif
                                @if(!empty($company->whatsapp))
                                    <li class="mt-4 flex">
                                        <a
                                            class="group flex text-sm font-medium text-[#336699] transition hover:text-cyan-600"
                                            x-tooltip="{{ __('Company WhatsApp') }}"
                                            href="whatsapp://send?phone={{ preg_replace('/[^0-9]/', '', $company->whatsapp) }}&text={{ __('Hello! I saw your contact on BOPS') }}" target="_blank">
                                            <x-icons.whatsapp width="6"/>
                                            <span class="ml-4">{{ $company->whatsapp }}</span>
                                        </a>
                                    </li>
                                @endif
                                @if(!auth()->check() || auth()->user()->isBuyer())
                                    @foreach($company->sellers as $seller)
                                        @if(!empty($seller->sales_email))
                                            <li class="mt-4 flex">
                                                <a
                                                    class="group flex text-sm font-medium text-[#336699] transition hover:text-cyan-600"
                                                    href="mailto:{{ $seller->sales_email }}?subject={{ __('Hello! I saw your contact on BOPS') }}"
                                                    x-tooltip="{{ __('Sales email') }}">
                                                    <x-icons.mail width="6"/>
                                                    <span class="ml-4">{{ $seller->sales_email }}</span>
                                                </a>
                                            </li>
                                        @endif
                                        @if(!empty($seller->whatsapp))
                                            <li class="mt-4 flex">
                                                <a
                                                    class="group flex text-sm font-medium text-[#336699] transition hover:text-cyan-600"
                                                    href="whatsapp://send?phone={{ preg_replace('/[^0-9]/', '', $seller->whatsapp) }}&text={{ __('Hello! I saw your contact on BOPS') }}"
                                                    target="_blank" x-tooltip="{{ __('Sales WhatsApp') }}">
                                                    <x-icons.whatsapp width="6"/>
                                                    <span class="ml-4">{{ $seller->whatsapp }}</span>
                                                </a>
                                            </li>
                                        @endif
                                        @if(!empty($seller->phone))
                                            <li class="mt-4 flex">
                                                <a
                                                    class="group flex text-sm font-medium text-[#336699] transition hover:text-cyan-600"
                                                    href="tel:{{ $seller->phone }}"
                                                    x-tooltip="{{ __('Sales phone') }}">
                                                    <x-icons.phone width="6"/>
                                                    <span class="ml-4">{{ $seller->phone }}</span>
                                                </a>
                                            </li>
                                        @endif
                                    @endforeach
                                @endif
                                @if(!empty($company->catalog))
                                    <li class="flex mt-4">
                                        <a target="_blank" href="{{ addHttpIfNeeded($company->catalog) }}"
                                           class="group flex text-sm font-medium text-[#336699] transition hover:text-cyan-600  "
                                        >
                                            <x-icons.link/>
                                            <span class="ml-4">{{ __('Catalog URL') }}</span>
                                        </a>
                                    </li>
                                @endif
                                @if(!empty($company->video_link))
                                    <li class="flex mt-4">
                                        <a target="_blank" href="{{ addHttpIfNeeded($company->video_link) }}"
                                           class="group flex text-sm font-medium text-[#336699] transition hover:text-cyan-600  "
                                        >
                                            <x-icons.video width="6"/>
                                            <span class="ml-4">{{ __('Video') }}</span>
                                        </a>
                                    </li>
                                @endif
                            </ul>
                            @if(auth()->check() && auth()->user()->isBuyer()
                                && $company->id != auth()->user()->company_id)
                                <x-button type="button" icon="chat-bubble-bottom-center-text" class="mt-4 contact-button"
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
                                <div class="mt-10 flex border border-gray-400 rounded p-2 grid grid-cols-1">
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
</x-app-layout>
