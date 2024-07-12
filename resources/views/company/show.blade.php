<x-app-layout>
    <div
        x-data="{ loading: false }"
        class="relative xs:flex sm:flex xs:overflow-x-scroll md:flex md:overflow-x-auto md:justify-start sm:justify-center min-h-screen bg-dots-darker bg-center selection:text-white">
        <div class="max-w-7xl mx-auto p-6 pt-0 lg:p-8 lg:pt-4">
            <div class="relative px-4 sm:px-8 lg:px-12">
                <div class="mx-auto max-w-2xl lg:max-w-5xl">
                    <div class="grid grid-cols-1 gap-y-2 lg:grid-cols-2 lg:grid-rows-[auto_1fr] md:gap-y-4">
                        <div class="lg:pl-20">
                            <div class="max-w-xs px-2.5 lg:max-w-none">
                                @if($company->logo)
                                    <img alt="" loading="lazy" decoding="async" data-nimg="1"
                                         class="rounded-2xl w-52 -ml-2 mb-2"
                                         src="{{ Storage::disk('s3')->url($company->logo)  }}"
                                         style="color: transparent;"/>
                                @endif

                                <div @class(["flex flex-row -ml-2", "mt-16" => !$company->logo]) >
                                    <span x-data
                                          x-on:click="$dispatch('show-reviews', { companyId: {{ $company->id }} })">
                                        <livewire:company-rating :$company :showUserRating="true" :static="false" />
                                    </span>

                                    @if(auth()->check() && auth()->user()->need->type == 'buyer' && !auth()->user()->leftReview($company->id))
                                        <x-button type="button" x-data="" x-on:click="$dispatch('rate-company', {companyId: {{ $company->id }} })"
                                                  @refresh-rating.window="location.reload()"
                                                  class="bg-yellow-400 hover:!bg-yellow-500 !text-gray-800 ml-4 !py-0 !px-2 h-8"
                                        >{{ __('Enter a rating!') }}</x-button>
                                        <livewire:rate-company/>
                                    @endauth
                                </div>

                                <livewire:company-reviews/>
                            </div>
                        </div>
                        <div class="lg:order-first lg:row-span-2">
                            <h1 class="text-3xl font-bold tracking-tight text-blue-900 sm:text-4xl">{{ $company->name }}</h1>
                            <div
                                class="mt-6 space-y-7 text-base text-blue-900">{{ $company->description }}</div>

                            <dl class="mt-4 max-w-lg divide-y divide-gray-200">
                                @if($company->segments->count() > 0)
                                    <div class="flex flex-col py-1.5 border-t border-gray-200">
                                        <div class="mb-1 text-blue-900 md:text-md ">{{ __('Industry') }}: <span
                                                class="text-sm font-semibold text-blue-900 uppercase">{{ $company->segments()->first()->industry->name }}</span>
                                        </div>
                                    </div>
                                    <div class="flex flex-col pt-1.5 pb-2">
                                        <dt class="mb-1 text-blue-900 md:text-md ">{{ __('Segments') }}:</dt>
                                        <ul class="max-w-md space-y-1 list-inside  uppercase">
                                            @foreach($company->segments as $segment)
                                                <li class="flex items-center">
                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                         class="w-3 h-3 me-2 flex-shrink-0"
                                                         xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 512 512"
                                                         fill="#1e3a8a"
                                                         xml:space="preserve">
                                                        <g>
                                                            <path class="st0"
                                                                  d="M469.402,35.492C334.09,110.664,197.114,324.5,197.114,324.5L73.509,184.176L0,254.336l178.732,222.172   l65.15-2.504C327.414,223.414,512,55.539,512,55.539L469.402,35.492z"/>
                                                        </g>
                                                    </svg>
                                                    <dd class="font-semibold text-sm text-blue-900">{{ $segment->name }}</dd>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                @if($company->activities->count() > 0)
                                    <div class="flex flex-col pt-1.5 pb-2">
                                        <dt class="mb-1 text-blue-900 md:text-md ">{{ __('Activities') }}:</dt>
                                        <ul class="max-w-md space-y-1 list-inside  uppercase">
                                            @foreach($company->activities as $activity)
                                                <li class="flex items-center">
                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                         class="w-3 h-3 me-2 flex-shrink-0 stroke-current"
                                                         xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 512 512"
                                                         fill="#1e3a8a"
                                                         xml:space="preserve">
                                                        <g>
                                                            <path class="st0"
                                                                  d="M469.402,35.492C334.09,110.664,197.114,324.5,197.114,324.5L73.509,184.176L0,254.336l178.732,222.172   l65.15-2.504C327.414,223.414,512,55.539,512,55.539L469.402,35.492z"/>
                                                        </g>
                                                    </svg>
                                                    <dd class="font-semibold text-sm text-blue-900">{{ $activity->description }}</dd>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                @if($company->locations->count() > 0)
                                    <div class="flex flex-col pt-1.5 pb-2">
                                        <dt class="mb-1 text-blue-900 md:text-md ">{{ __('Locations') }}:</dt>
                                        <ul class="max-w-md space-y-1 list-inside  uppercase">
                                            @foreach($company->locations as $location)
                                                <li class="flex items-center">
                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                         class="w-3 h-3 me-2 flex-shrink-0 stroke-current"
                                                         xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 512 512"
                                                         fill="#1e3a8a"
                                                         xml:space="preserve">
                                                        <g>
                                                            <path class="st0"
                                                                  d="M469.402,35.492C334.09,110.664,197.114,324.5,197.114,324.5L73.509,184.176L0,254.336l178.732,222.172   l65.15-2.504C327.414,223.414,512,55.539,512,55.539L469.402,35.492z"/>
                                                        </g>
                                                    </svg>
                                                    <dd class="font-semibold text-sm text-blue-900">{{ $location->name }}</dd>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                @if($company->coverages->count() > 0)
                                    <div class="flex flex-col pt-1.5 pb-2">
                                        <dt class="mb-1 text-blue-900 md:text-md ">{{ __('Coverage') }}:</dt>
                                        <ul class="max-w-md space-y-1 list-inside  uppercase">
                                            @foreach($company->coverages as $coverage)
                                                <li class="flex items-center">
                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                         class="w-3 h-3 me-2 flex-shrink-0 stroke-current"
                                                         xmlns:xlink="http://www.w3.org/1999/xlink"
                                                         viewBox="0 0 512 512"
                                                         fill="#1e3a8a"
                                                         xml:space="preserve">
                                                        <g>
                                                            <path class="st0"
                                                                  d="M469.402,35.492C334.09,110.664,197.114,324.5,197.114,324.5L73.509,184.176L0,254.336l178.732,222.172   l65.15-2.504C327.414,223.414,512,55.539,512,55.539L469.402,35.492z"/>
                                                        </g>
                                                    </svg>
                                                    <dd class="font-semibold text-sm text-blue-900">{{ $coverage->getCustomName() }}</dd>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                @if($company->products->count() > 0)
                                    <div class="flex flex-col pt-1.5 pb-2">
                                        <dt class="mb-1 text-blue-900 md:text-md ">{{ __('Products and Services') }}:</dt>
                                        <ul class="max-w-md space-y-1 list-inside  uppercase">
                                            @foreach($company->products as $product)
                                                <li class="flex items-center">
                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                         class="w-3 h-3 me-2 flex-shrink-0 stroke-current"
                                                         xmlns:xlink="http://www.w3.org/1999/xlink"
                                                         viewBox="0 0 512 512"
                                                         fill="#1e3a8a"
                                                         xml:space="preserve">
                                                    <g>
                                                        <path class="st0"
                                                              d="M469.402,35.492C334.09,110.664,197.114,324.5,197.114,324.5L73.509,184.176L0,254.336l178.732,222.172   l65.15-2.504C327.414,223.414,512,55.539,512,55.539L469.402,35.492z"/>
                                                    </g>
                                                </svg>
                                                    <dd class="font-semibold text-sm text-blue-900">{{ $product->description }}</dd>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                @if($company->clients->count() > 0)
                                    <div class="flex flex-col pt-1.5 pb-2">
                                        <dt class="mb-1 text-blue-900 md:text-md ">{{ __('Clients') }}:</dt>
                                        <ul class="max-w-md space-y-1 list-inside  uppercase">
                                            @foreach($company->clients as $client)
                                                <li class="flex items-center">
                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                         class="w-3 h-3 me-2 flex-shrink-0 stroke-current"
                                                         xmlns:xlink="http://www.w3.org/1999/xlink"
                                                         viewBox="0 0 512 512"
                                                         fill="#1e3a8a"
                                                         xml:space="preserve">
                                                    <g>
                                                        <path class="st0"
                                                              d="M469.402,35.492C334.09,110.664,197.114,324.5,197.114,324.5L73.509,184.176L0,254.336l178.732,222.172   l65.15-2.504C327.414,223.414,512,55.539,512,55.539L469.402,35.492z"/>
                                                    </g>
                                                </svg>
                                                    <dd class="font-semibold text-sm text-blue-900">{{ $client->name }}</dd>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                @if($company->certifications->count() > 0)
                                    <div class="flex flex-col pt-1.5 pb-2">
                                        <dt class="mb-1 text-blue-900 md:text-md ">{{ __('Certifications') }}:</dt>
                                        <ul class="max-w-md space-y-1 list-inside  uppercase">
                                            @foreach($company->certifications as $certification)
                                                <li class="flex items-center">
                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                         class="w-3 h-3 me-2 flex-shrink-0 stroke-current"
                                                         xmlns:xlink="http://www.w3.org/1999/xlink"
                                                         viewBox="0 0 512 512"
                                                         fill="#1e3a8a"
                                                         xml:space="preserve">
                                                    <g>
                                                        <path class="st0"
                                                              d="M469.402,35.492C334.09,110.664,197.114,324.5,197.114,324.5L73.509,184.176L0,254.336l178.732,222.172   l65.15-2.504C327.414,223.414,512,55.539,512,55.539L469.402,35.492z"/>
                                                    </g>
                                                </svg>
                                                    <dd class="font-semibold text-sm text-blue-900">{{ $certification->name }}</dd>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                @if($company->payments->count() > 0)
                                    <div class="flex flex-col pt-1.5 pb-2">
                                        <dt class="mb-1 text-blue-900 md:text-md ">{{ __('Payment Method to Suppliers') }}:</dt>
                                        <ul class="max-w-md space-y-1 list-inside  uppercase">
                                            @foreach($company->payments as $payment)
                                                <li class="flex items-center">
                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                         class="w-3 h-3 me-2 flex-shrink-0 stroke-current"
                                                         xmlns:xlink="http://www.w3.org/1999/xlink"
                                                         viewBox="0 0 512 512"
                                                         fill="#1e3a8a"
                                                         xml:space="preserve">
                                                    <g>
                                                        <path class="st0"
                                                              d="M469.402,35.492C334.09,110.664,197.114,324.5,197.114,324.5L73.509,184.176L0,254.336l178.732,222.172   l65.15-2.504C327.414,223.414,512,55.539,512,55.539L469.402,35.492z"/>
                                                    </g>
                                                </svg>
                                                    <dd class="font-semibold text-sm text-blue-900">{{ $payment->detail }}</dd>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                @if(!empty($company->differential))
                                    <div class="flex flex-col pt-1.5 pb-2">
                                        <dt class="mb-1 text-blue-900 md:text-md ">{{ __('Differential between the company and its competitors') }}:</dt>
                                        <dd class="text-sm font-semibold text-blue-900">{{ $company->differential }}</dd>
                                    </div>
                                @endif
                                <div class="flex flex-col pt-1.5 pb-2">
                                    <div class="mb-1 text-blue-900 md:text-md ">{{ __('Type of Clients') }}: <span
                                            class="font-semibold text-blue-900 text-sm">{{ $company->type_clients }}</span>
                                    </div>
                                </div>
                                @if(!empty($company->foundation_year))
                                    <div class="flex flex-col pt-1.5 pb-2">
                                        <div class="mb-1 text-blue-900 md:text-md ">{{ __('Foundation') }}: <span
                                                class="font-semibold text-blue-900 text-sm">{{ $company->foundation_year }}</span>
                                        </div>
                                    </div>
                                @endif
                                @if(!empty($company->tax_id))
                                    <div class="flex flex-col pt-1.5 pb-2">
                                        <div class="mb-1 text-blue-900 md:text-md ">{{ __('Tax ID') }}: <span
                                                class="font-semibold text-blue-900 text-sm">{{ $company->tax_id }}</span>
                                        </div>
                                    </div>
                                @endif
                                @if(!empty($company->address))
                                    <div class="flex flex-col pt-1.5 pb-2">
                                        <dt class="mb-1 text-blue-900 md:text-md ">{{ __('Main Address') }}: <span
                                                class="font-semibold text-blue-900 text-sm">{{ $company->address }}</span>
                                    </div>
                                @endif
                                @if(!empty($company->sales))
                                    <div class="flex flex-col pt-1.5 pb-2">
                                        <div class="mb-1 text-blue-900 md:text-md ">{{ __('Last year sales (USD)') }}:&nbsp;<span
                                                class="font-semibold text-blue-900 text-sm">{{ $company->sales }}</span>
                                        </div>
                                    </div>
                                @endif
                                @if(!empty($company->employees))
                                    <div class="flex flex-col pt-1.5 pb-2">
                                        <div class="mb-1 text-blue-900 md:text-md ">{{ __('Employees') }}: <span
                                                class="font-semibold text-blue-900 text-sm">{{ $company->employees }}</span>
                                        </div>
                                    </div>
                                @endif
                                <div class="flex flex-col pt-1.5 pb-2">
                                    <div class="mb-1 text-blue-900 md:text-md ">{{ __('Company Type') }}: <span
                                            class="font-semibold text-blue-900 text-sm">{{ $company->public ? __('Public') : __('Private') }}</span>
                                    </div>
                                </div>
                            </dl>
                        </div>
                        <div class="lg:pl-20">
                            <ul role="list">
                                @if(!empty($company->website))
                                    <li class="flex">
                                        <a target="_blank" href="{{ addHttpIfNeeded($company->website) }}"
                                           class="group flex text-sm font-medium text-blue-900 transition hover:text-blue-700"
                                        >
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" stroke-width="3"
                                                 fill="none"
                                                 class="h-6 w-6 flex-none transition stroke-current text-blue-900 group-hover:text-blue-700 hover:text-blue-700">
                                                <path
                                                    d="M39.93,55.72A24.86,24.86,0,1,1,56.86,32.15a37.24,37.24,0,0,1-.73,6"/>
                                                <path d="M37.86,51.1A47,47,0,0,1,32,56.7"/>
                                                <path d="M32,7A34.14,34.14,0,0,1,43.57,30a34.07,34.07,0,0,1,.09,4.85"/>
                                                <path d="M32,7A34.09,34.09,0,0,0,20.31,32.46c0,16.2,7.28,21,11.66,24.24"/>
                                                <line x1="10.37" y1="19.9" x2="53.75" y2="19.9"/>
                                                <line x1="32" y1="6.99" x2="32" y2="56.7"/>
                                                <line x1="11.05" y1="45.48" x2="37.04" y2="45.48"/>
                                                <line x1="7.14" y1="32.46" x2="56.86" y2="31.85"/>
                                                <path
                                                    d="M53.57,57,58,52.56l-8-8,4.55-2.91a.38.38,0,0,0-.12-.7L39.14,37.37a.39.39,0,0,0-.46.46L42,53.41a.39.39,0,0,0,.71.13L45.57,49Z"/>
                                            </svg>
                                            <span class="ml-4">{{ __('Website') }}</span>
                                        </a>
                                    </li>
                                @endif
                                @if(!empty($company->email))
                                    <li class="mt-4 flex">
                                        <a
                                            class="group flex text-sm font-medium text-blue-900 transition hover:text-blue-700"
                                            href="mailto:{{ $company->email }}?subject={{ __('Hello! I saw your contact on BOPS') }}"
                                            x-tooltip="{{ __('Company email') }}">
                                            <svg viewBox="0 0 24 24" aria-hidden="true"
                                                 class="h-6 w-6 flex-none fill-blue-900 transition group-hover:fill-blue-700">
                                                <path fill-rule="evenodd"
                                                      d="M6 5a3 3 0 0 0-3 3v8a3 3 0 0 0 3 3h12a3 3 0 0 0 3-3V8a3 3 0 0 0-3-3H6Zm.245 2.187a.75.75 0 0 0-.99 1.126l6.25 5.5a.75.75 0 0 0 .99 0l6.25-5.5a.75.75 0 0 0-.99-1.126L12 12.251 6.245 7.187Z"></path>
                                            </svg>
                                            <span class="ml-4">{{ $company->email }}</span>
                                        </a>
                                    </li>
                                @endif
                                @if(!empty($company->whatsapp))
                                    <li class="mt-4 flex">
                                        <a
                                            class="group flex text-sm font-medium text-blue-900 transition hover:text-blue-700"
                                            x-tooltip="{{ __('Company WhatsApp') }}"
                                            href="whatsapp://send?phone={{ preg_replace('/[^0-9]/', '', $company->whatsapp) }}&text={{ __('Hello! I saw your contact on BOPS') }}" target="_blank">
                                            <svg viewBox="0 0 16 16" aria-hidden="true"
                                                 class="h-6 w-6 flex-none fill-blue-900 transition group-hover:fill-blue-700">
                                                <path
                                                    d="M11.42 9.49c-.19-.09-1.1-.54-1.27-.61s-.29-.09-.42.1-.48.6-.59.73-.21.14-.4 0a5.13 5.13 0 0 1-1.49-.92 5.25 5.25 0 0 1-1-1.29c-.11-.18 0-.28.08-.38s.18-.21.28-.32a1.39 1.39 0 0 0 .18-.31.38.38 0 0 0 0-.33c0-.09-.42-1-.58-1.37s-.3-.32-.41-.32h-.4a.72.72 0 0 0-.5.23 2.1 2.1 0 0 0-.65 1.55A3.59 3.59 0 0 0 5 8.2 8.32 8.32 0 0 0 8.19 11c.44.19.78.3 1.05.39a2.53 2.53 0 0 0 1.17.07 1.93 1.93 0 0 0 1.26-.88 1.67 1.67 0 0 0 .11-.88c-.05-.07-.17-.12-.36-.21z"/>
                                                <path
                                                    d="M13.29 2.68A7.36 7.36 0 0 0 8 .5a7.44 7.44 0 0 0-6.41 11.15l-1 3.85 3.94-1a7.4 7.4 0 0 0 3.55.9H8a7.44 7.44 0 0 0 5.29-12.72zM8 14.12a6.12 6.12 0 0 1-3.15-.87l-.22-.13-2.34.61.62-2.28-.14-.23a6.18 6.18 0 0 1 9.6-7.65 6.12 6.12 0 0 1 1.81 4.37A6.19 6.19 0 0 1 8 14.12z"/>
                                            </svg>
                                            <span class="ml-4">{{ $company->whatsapp }}</span>
                                        </a>
                                    </li>
                                @endif
                                @if(auth()->check() && auth()->user()->need->type == 'buyer')
                                    @foreach($company->sellers as $seller)
                                        @if(!empty($seller->sales_email))
                                            <li class="mt-4 flex">
                                                <a
                                                    class="group flex text-sm font-medium text-blue-900 transition hover:text-blue-700"
                                                    href="mailto:{{ $seller->sales_email }}?subject={{ __('Hello! I saw your contact on BOPS') }}"
                                                    x-tooltip="{{ __('Sales email') }}">
                                                    <svg viewBox="0 0 24 24" aria-hidden="true"
                                                         class="h-6 w-6 flex-none fill-blue-900 transition group-hover:fill-blue-700">
                                                        <path fill-rule="evenodd"
                                                              d="M6 5a3 3 0 0 0-3 3v8a3 3 0 0 0 3 3h12a3 3 0 0 0 3-3V8a3 3 0 0 0-3-3H6Zm.245 2.187a.75.75 0 0 0-.99 1.126l6.25 5.5a.75.75 0 0 0 .99 0l6.25-5.5a.75.75 0 0 0-.99-1.126L12 12.251 6.245 7.187Z"></path>
                                                    </svg>
                                                    <span class="ml-4">{{ $seller->sales_email }}</span>
                                                </a>
                                            </li>
                                        @endif
                                        @if(!empty($seller->whatsapp))
                                            <li class="mt-4 flex">
                                                <a
                                                    class="group flex text-sm font-medium text-blue-900 transition hover:text-blue-700"
                                                    href="whatsapp://send?phone={{ preg_replace('/[^0-9]/', '', $seller->whatsapp) }}&text={{ __('Hello! I saw your contact on BOPS') }}"
                                                    target="_blank" x-tooltip="{{ __('Sales WhatsApp') }}">
                                                    <svg viewBox="0 0 16 16" aria-hidden="true"
                                                         class="h-6 w-6 flex-none fill-blue-900 transition group-hover:fill-blue-700">
                                                        <path
                                                            d="M11.42 9.49c-.19-.09-1.1-.54-1.27-.61s-.29-.09-.42.1-.48.6-.59.73-.21.14-.4 0a5.13 5.13 0 0 1-1.49-.92 5.25 5.25 0 0 1-1-1.29c-.11-.18 0-.28.08-.38s.18-.21.28-.32a1.39 1.39 0 0 0 .18-.31.38.38 0 0 0 0-.33c0-.09-.42-1-.58-1.37s-.3-.32-.41-.32h-.4a.72.72 0 0 0-.5.23 2.1 2.1 0 0 0-.65 1.55A3.59 3.59 0 0 0 5 8.2 8.32 8.32 0 0 0 8.19 11c.44.19.78.3 1.05.39a2.53 2.53 0 0 0 1.17.07 1.93 1.93 0 0 0 1.26-.88 1.67 1.67 0 0 0 .11-.88c-.05-.07-.17-.12-.36-.21z"/>
                                                        <path
                                                            d="M13.29 2.68A7.36 7.36 0 0 0 8 .5a7.44 7.44 0 0 0-6.41 11.15l-1 3.85 3.94-1a7.4 7.4 0 0 0 3.55.9H8a7.44 7.44 0 0 0 5.29-12.72zM8 14.12a6.12 6.12 0 0 1-3.15-.87l-.22-.13-2.34.61.62-2.28-.14-.23a6.18 6.18 0 0 1 9.6-7.65 6.12 6.12 0 0 1 1.81 4.37A6.19 6.19 0 0 1 8 14.12z"/>
                                                    </svg>
                                                    <span class="ml-4">{{ $seller->whatsapp }}</span>
                                                </a>
                                            </li>
                                        @endif
                                        @if(!empty($seller->phone))
                                            <li class="mt-4 flex">
                                                <a
                                                    class="group flex text-sm font-medium text-blue-900 transition hover:text-blue-700"
                                                    href="tel:{{ $seller->phone }}"
                                                    x-tooltip="{{ __('Sales phone') }}">
                                                    <svg viewBox="0 0 56 56" aria-hidden="true"
                                                         class="h-6 w-6 flex-none fill-blue-900 transition group-hover:fill-blue-700">
                                                        <path
                                                            d="M 39.1563 50.9336 C 43.2345 50.9336 45.9298 49.8321 48.3202 47.1602 C 48.5079 46.9727 48.6720 46.7617 48.8592 46.5742 C 50.2656 45.0039 50.9218 43.4570 50.9218 41.9805 C 50.9218 40.2930 49.9378 38.7226 47.8517 37.2695 L 41.0313 32.5352 C 38.9219 31.0821 36.4610 30.9180 34.4923 32.8633 L 32.6876 34.6680 C 32.1485 35.2070 31.6798 35.2305 31.1407 34.9023 C 29.8985 34.1055 27.3438 31.8789 25.6094 30.1445 C 23.7813 28.3399 22.0001 26.3242 21.0860 24.8477 C 20.7579 24.3086 20.8047 23.8633 21.3438 23.3242 L 23.1250 21.5195 C 25.0938 19.5508 24.9298 17.0664 23.4766 14.9805 L 18.7188 8.1602 C 17.2891 6.0742 15.7188 5.1133 14.0313 5.0899 C 12.5547 5.0664 11.0079 5.7461 9.4376 7.1523 C 9.2266 7.3399 9.0391 7.5039 8.8282 7.6680 C 6.1798 10.0586 5.0782 12.7539 5.0782 16.8086 C 5.0782 23.5117 9.2032 31.6680 16.7735 39.2383 C 24.2969 46.7617 32.4766 50.9336 39.1563 50.9336 Z M 39.1798 47.3242 C 33.2032 47.4414 25.5391 42.8477 19.4688 36.8008 C 13.3516 30.7070 8.5469 22.7852 8.6641 16.8086 C 8.7110 14.2305 9.6016 12.0039 11.4532 10.4102 C 11.5938 10.2695 11.7345 10.1523 11.8985 10.0352 C 12.5782 9.4258 13.3516 9.0977 14.0079 9.0977 C 14.7110 9.0977 15.3204 9.3555 15.7657 10.0586 L 20.3126 16.8789 C 20.8047 17.6055 20.8516 18.4258 20.1250 19.1523 L 18.0625 21.2148 C 16.4219 22.8321 16.5625 24.8008 17.7345 26.3711 C 19.0704 28.1758 21.3907 30.8008 23.1719 32.5821 C 24.9766 34.3867 27.8126 36.9180 29.6172 38.2774 C 31.1876 39.4492 33.1798 39.5664 34.7969 37.9492 L 36.8594 35.8867 C 37.5860 35.1602 38.3829 35.2070 39.1094 35.6758 L 45.9298 40.2227 C 46.6329 40.6914 46.9141 41.2774 46.9141 41.9805 C 46.9141 42.6602 46.5860 43.4102 45.9532 44.1133 C 45.8360 44.2774 45.7423 44.3945 45.6016 44.5586 C 43.9845 46.3867 41.7579 47.2774 39.1798 47.3242 Z"/>
                                                    </svg>
                                                    <span class="ml-4">{{ $seller->phone }}</span>
                                                </a>
                                            </li>
                                        @endif
                                    @endforeach
                                @endif
                                @if(!empty($company->catalog))
                                    <li class="flex mt-4">
                                        <a target="_blank" href="{{ addHttpIfNeeded($company->catalog) }}"
                                           class="group flex text-sm font-medium text-blue-900 transition hover:text-blue-700  "
                                        >
                                            <svg
                                                class="h-6 w-6 flex-none transition stroke-current fill-current text-blue-900 group-hover:text-blue-700 hover:text-blue-700"
                                                viewBox="0 0 24 24">
                                                <path
                                                    d="M16.4437 2.00021C14.9719 1.98733 13.5552 2.55719 12.4986 3.58488L12.4883 3.59504L11.6962 4.38801C11.3059 4.77876 11.3063 5.41192 11.697 5.80222C12.0878 6.19252 12.721 6.19216 13.1113 5.80141L13.8979 5.01386C14.5777 4.35511 15.4855 3.99191 16.4262 4.00014C17.3692 4.00839 18.2727 4.38923 18.9416 5.06286C19.6108 5.73671 19.9916 6.64971 19.9998 7.6056C20.008 8.55874 19.6452 9.47581 18.9912 10.1607L16.2346 12.9367C15.8688 13.3052 15.429 13.5897 14.9453 13.7714C14.4616 13.9531 13.945 14.0279 13.4304 13.9907C12.9159 13.9536 12.4149 13.8055 11.9616 13.5561C11.5083 13.3067 11.1129 12.9617 10.8027 12.5441C10.4734 12.1007 9.847 12.0083 9.40364 12.3376C8.96029 12.6669 8.86785 13.2933 9.19718 13.7367C9.67803 14.384 10.2919 14.9202 10.9975 15.3084C11.7032 15.6966 12.4838 15.9277 13.2866 15.9856C14.0893 16.0435 14.8949 15.9268 15.6486 15.6437C16.4022 15.3606 17.0861 14.9177 17.654 14.3457L20.4168 11.5635L20.429 11.551C21.4491 10.4874 22.0125 9.0642 21.9997 7.58834C21.987 6.11247 21.3992 4.69931 20.3607 3.65359C19.3221 2.60764 17.9155 2.01309 16.4437 2.00021Z"/>
                                                <path
                                                    d="M10.7134 8.01444C9.91064 7.95655 9.10506 8.0732 8.35137 8.35632C7.59775 8.63941 6.91382 9.08232 6.34597 9.65431L3.5831 12.4365L3.57097 12.449C2.5508 13.5126 1.98748 14.9358 2.00021 16.4117C2.01295 17.8875 2.60076 19.3007 3.6392 20.3464C4.67787 21.3924 6.08439 21.9869 7.55623 21.9998C9.02807 22.0127 10.4447 21.4428 11.5014 20.4151L11.5137 20.4029L12.3012 19.6099C12.6903 19.218 12.6881 18.5849 12.2962 18.1957C11.9043 17.8066 11.2712 17.8088 10.882 18.2007L10.1011 18.9871C9.42133 19.6452 8.51402 20.0081 7.57373 19.9999C6.63074 19.9916 5.72728 19.6108 5.05834 18.9371C4.38918 18.2633 4.00839 17.3503 4.00014 16.3944C3.99191 15.4412 4.35479 14.5242 5.00874 13.8393L7.76537 11.0633C8.13118 10.6948 8.57097 10.4103 9.05467 10.2286C9.53836 10.0469 10.0549 9.97215 10.5695 10.0093C11.0841 10.0464 11.585 10.1945 12.0383 10.4439C12.4917 10.6933 12.887 11.0383 13.1972 11.4559C13.5266 11.8993 14.1529 11.9917 14.5963 11.6624C15.0397 11.3331 15.1321 10.7067 14.8028 10.2633C14.3219 9.61599 13.708 9.07982 13.0024 8.69161C12.2968 8.30338 11.5161 8.07233 10.7134 8.01444Z"/>
                                            </svg>
                                            <span class="ml-4">{{ __('Catalog URL') }}</span>
                                        </a>
                                    </li>
                                @endif
                                @if(!empty($company->video_link))
                                    <li class="flex mt-4">
                                        <a target="_blank" href="{{ addHttpIfNeeded($company->video_link) }}"
                                           class="group flex text-sm font-medium text-blue-900 transition hover:text-blue-700  "
                                        >
                                            <svg
                                                class="h-6 w-6 flex-none transition stroke-current fill-current text-blue-900 group-hover:text-blue-700 hover:text-blue-700"
                                                viewBox="-3 0 32 32">
                                                <g id="icomoon-ignore">
                                                </g>
                                                <path
                                                    d="M0 4.985v22.029h26.226v-22.029h-26.226zM4.196 25.966h-3.147v-4.196h3.147v4.196zM4.196 20.721h-3.147v-4.196h3.147v4.196zM4.196 15.476h-3.147v-4.196h3.147v4.196zM4.196 10.231h-3.147v-4.196h3.147v4.196zM20.98 11.979v13.987h-15.735v-19.931h15.735v5.944zM25.177 25.966h-3.147v-4.196h3.147v4.196zM25.177 20.721h-3.147v-4.196h3.147v4.196zM25.177 15.476h-3.147v-4.196h3.147v4.196zM25.177 10.231h-3.147v-4.196h3.147v4.196z"
                                                    fill="#000000">

                                                </path>
                                                <path
                                                    d="M10.49 11.76v8.479l7.343-4.239-7.343-4.24zM11.539 13.577l4.196 2.423-4.196 2.423v-4.845z"
                                                    fill="#000000">

                                                </path>
                                            </svg>
                                            <span class="ml-4">{{ __('Video') }}</span>
                                        </a>
                                    </li>
                                @endif
                            </ul>
                            @if(auth()->check() && auth()->user()->need->type == 'buyer'
                                && $company->id != auth()->user()->company_id)
                                <x-button class="mt-4" @click="loading = true; $dispatch('show-contact-company', {id: {{ $company->id }}})">
                                    {{ __('Contact') }}
                                </x-button>
                                <livewire:contact-company :$coverages lazy />
                            @endif
                            @if(count($similarCompanies) > 0)
                                <div class="mt-10 flex border border-gray-400 rounded p-2 grid grid-cols-1">
                                    <div class="mb-1 text-blue-900 text-lg font-semibold text-center">{{ __('Similar companies') }}
                                    </div>
                                    <div class="w-full">
                                        <ul class="max-w-md space-y-1 list-inside ">
                                            @foreach($similarCompanies as $similarCompany)
                                                <a href="{{ route('company.show', $similarCompany) }}"
                                                   class="inline-flex items-center justify-center p-5 text-base font-medium text-blue-900 rounded-lg bg-transparent hover:text-gray-900 hover:bg-gray-100    ">
                                                    @if($similarCompany->logo)
                                                        <img src="{{ Storage::disk('s3')->url($similarCompany->logo)  }}"
                                                             alt="logo" class="w-5 h-5 me-3"/>
                                                    @endif
                                                    <span class="w-full text-blue-900">{{ $similarCompany->name }}</span>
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
        <x-loading-page x-show="loading" x-on:hide-loading.window="loading= false"/>
    </div>
</x-app-layout>
