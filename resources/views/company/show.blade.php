<x-app-layout>
    <div
        class="relative xs:flex sm:flex xs:overflow-x-scroll md:flex md:overflow-x-auto md:justify-start sm:justify-center min-h-screen bg-dots-darker bg-center bg-gray-100 selection:bg-red-500 selection:text-white">
        <div class="max-w-7xl mx-auto p-6 pt-0 lg:p-8 lg:pt-4">
            <div class="relative px-4 sm:px-8 lg:px-12">
                <div class="mx-auto max-w-2xl lg:max-w-5xl">
                    <div class="grid grid-cols-1 gap-y-2 lg:grid-cols-2 lg:grid-rows-[auto_1fr] md:gap-y-4">
                        <div class="lg:pl-20">
                            <div class="max-w-xs px-2.5 lg:max-w-none">
                                @if($company->logo)
                                    <img alt="" loading="lazy" decoding="async" data-nimg="1"
                                         class="rounded-2xl w-52 -ml-2"
                                         src="{{ Storage::disk('s3')->url($company->logo)  }}"
                                         style="color: transparent;"/>
                                @endif
                            </div>
                        </div>
                        <div class="lg:order-first lg:row-span-2">
                            <h1 class="text-3xl font-bold tracking-tight text-zinc-800 sm:text-4xl">{{ $company->name }}</h1>
                            <div
                                class="mt-6 space-y-7 text-base text-zinc-600">{{ $company->description }}</div>

                            <dl class="mt-4 max-w-lg divide-y divide-gray-200">
                                @if($company->segments->count() > 0)
                                    <div class="flex flex-col py-1.5 border-t border-gray-200">
                                        <div class="mb-1 text-gray-500 md:text-md ">{{ __('Industry') }}: <span
                                                class="text-sm font-semibold text-black uppercase">{{ $company->segments()->first()->industry->name }}</span>
                                        </div>
                                    </div>
                                    <div class="flex flex-col pt-1.5 pb-2">
                                        <dt class="mb-1 text-gray-500 md:text-md ">{{ __('Segments') }}:</dt>
                                        <ul class="max-w-md space-y-1 list-inside  uppercase">
                                            @foreach($company->segments as $segment)
                                                <li class="flex items-center">
                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                         class="w-3 h-3 me-2 flex-shrink-0"
                                                         xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 512 512"
                                                         fill="#10da39"
                                                         xml:space="preserve">
                                                        <g>
                                                            <path class="st0"
                                                                  d="M469.402,35.492C334.09,110.664,197.114,324.5,197.114,324.5L73.509,184.176L0,254.336l178.732,222.172   l65.15-2.504C327.414,223.414,512,55.539,512,55.539L469.402,35.492z"/>
                                                        </g>
                                                    </svg>
                                                    <dd class="font-semibold text-sm">{{ $segment->name }}</dd>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                @if($company->activities->count() > 0)
                                    <div class="flex flex-col pt-1.5 pb-2">
                                        <dt class="mb-1 text-gray-500 md:text-md ">{{ __('Activities') }}:</dt>
                                        <ul class="max-w-md space-y-1 list-inside  uppercase">
                                            @foreach($company->activities as $activity)
                                                <li class="flex items-center">
                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                         class="w-3 h-3 me-2 flex-shrink-0 stroke-current"
                                                         xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 512 512"
                                                         fill="#10da39"
                                                         xml:space="preserve">
                                                        <g>
                                                            <path class="st0"
                                                                  d="M469.402,35.492C334.09,110.664,197.114,324.5,197.114,324.5L73.509,184.176L0,254.336l178.732,222.172   l65.15-2.504C327.414,223.414,512,55.539,512,55.539L469.402,35.492z"/>
                                                        </g>
                                                    </svg>
                                                    <dd class="font-semibold text-sm">{{ $activity->description }}</dd>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                @if($company->locations->count() > 0)
                                    <div class="flex flex-col pt-1.5 pb-2">
                                        <dt class="mb-1 text-gray-500 md:text-md ">{{ __('Locations') }}:</dt>
                                        <ul class="max-w-md space-y-1 list-inside  uppercase">
                                            @foreach($company->locations as $location)
                                                <li class="flex items-center">
                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                         class="w-3 h-3 me-2 flex-shrink-0 stroke-current"
                                                         xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 512 512"
                                                         fill="#10da39"
                                                         xml:space="preserve">
                                                        <g>
                                                            <path class="st0"
                                                                  d="M469.402,35.492C334.09,110.664,197.114,324.5,197.114,324.5L73.509,184.176L0,254.336l178.732,222.172   l65.15-2.504C327.414,223.414,512,55.539,512,55.539L469.402,35.492z"/>
                                                        </g>
                                                    </svg>
                                                    <dd class="font-semibold text-sm">{{ $location->name }}</dd>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                @if($company->coverages->count() > 0)
                                    <div class="flex flex-col pt-1.5 pb-2">
                                        <dt class="mb-1 text-gray-500 md:text-md ">{{ __('Coverage') }}:</dt>
                                        <ul class="max-w-md space-y-1 list-inside  uppercase">
                                            @foreach($company->coverages as $coverage)
                                                <li class="flex items-center">
                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                         class="w-3 h-3 me-2 flex-shrink-0 stroke-current"
                                                         xmlns:xlink="http://www.w3.org/1999/xlink"
                                                         viewBox="0 0 512 512"
                                                         fill="#10da39"
                                                         xml:space="preserve">
                                                        <g>
                                                            <path class="st0"
                                                                  d="M469.402,35.492C334.09,110.664,197.114,324.5,197.114,324.5L73.509,184.176L0,254.336l178.732,222.172   l65.15-2.504C327.414,223.414,512,55.539,512,55.539L469.402,35.492z"/>
                                                        </g>
                                                    </svg>
                                                    <dd class="font-semibold text-sm">{{ $coverage->getCustomName() }}</dd>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                @if($company->products->count() > 0)
                                    <div class="flex flex-col pt-1.5 pb-2">
                                        <dt class="mb-1 text-gray-500 md:text-md ">{{ __('Products and Services') }}:</dt>
                                        <ul class="max-w-md space-y-1 list-inside  uppercase">
                                            @foreach($company->products as $product)
                                                <li class="flex items-center">
                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                         class="w-3 h-3 me-2 flex-shrink-0 stroke-current"
                                                         xmlns:xlink="http://www.w3.org/1999/xlink"
                                                         viewBox="0 0 512 512"
                                                         fill="#10da39"
                                                         xml:space="preserve">
                                                    <g>
                                                        <path class="st0"
                                                              d="M469.402,35.492C334.09,110.664,197.114,324.5,197.114,324.5L73.509,184.176L0,254.336l178.732,222.172   l65.15-2.504C327.414,223.414,512,55.539,512,55.539L469.402,35.492z"/>
                                                    </g>
                                                </svg>
                                                    <dd class="font-semibold text-sm">{{ $product->description }}</dd>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                @if($company->clients->count() > 0)
                                    <div class="flex flex-col pt-1.5 pb-2">
                                        <dt class="mb-1 text-gray-500 md:text-md ">{{ __('Clients') }}:</dt>
                                        <ul class="max-w-md space-y-1 list-inside  uppercase">
                                            @foreach($company->clients as $client)
                                                <li class="flex items-center">
                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                         class="w-3 h-3 me-2 flex-shrink-0 stroke-current"
                                                         xmlns:xlink="http://www.w3.org/1999/xlink"
                                                         viewBox="0 0 512 512"
                                                         fill="#10da39"
                                                         xml:space="preserve">
                                                    <g>
                                                        <path class="st0"
                                                              d="M469.402,35.492C334.09,110.664,197.114,324.5,197.114,324.5L73.509,184.176L0,254.336l178.732,222.172   l65.15-2.504C327.414,223.414,512,55.539,512,55.539L469.402,35.492z"/>
                                                    </g>
                                                </svg>
                                                    <dd class="font-semibold text-sm">{{ $client->name }}</dd>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                @if($company->certifications->count() > 0)
                                    <div class="flex flex-col pt-1.5 pb-2">
                                        <dt class="mb-1 text-gray-500 md:text-md ">{{ __('Certifications') }}:</dt>
                                        <ul class="max-w-md space-y-1 list-inside  uppercase">
                                            @foreach($company->certifications as $certification)
                                                <li class="flex items-center">
                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                         class="w-3 h-3 me-2 flex-shrink-0 stroke-current"
                                                         xmlns:xlink="http://www.w3.org/1999/xlink"
                                                         viewBox="0 0 512 512"
                                                         fill="#10da39"
                                                         xml:space="preserve">
                                                    <g>
                                                        <path class="st0"
                                                              d="M469.402,35.492C334.09,110.664,197.114,324.5,197.114,324.5L73.509,184.176L0,254.336l178.732,222.172   l65.15-2.504C327.414,223.414,512,55.539,512,55.539L469.402,35.492z"/>
                                                    </g>
                                                </svg>
                                                    <dd class="font-semibold text-sm">{{ $certification->name }}</dd>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                @if($company->payments->count() > 0)
                                    <div class="flex flex-col pt-1.5 pb-2">
                                        <dt class="mb-1 text-gray-500 md:text-md ">{{ __('Payment Terms') }}:</dt>
                                        <ul class="max-w-md space-y-1 list-inside  uppercase">
                                            @foreach($company->payments as $payment)
                                                <li class="flex items-center">
                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                         class="w-3 h-3 me-2 flex-shrink-0 stroke-current"
                                                         xmlns:xlink="http://www.w3.org/1999/xlink"
                                                         viewBox="0 0 512 512"
                                                         fill="#10da39"
                                                         xml:space="preserve">
                                                    <g>
                                                        <path class="st0"
                                                              d="M469.402,35.492C334.09,110.664,197.114,324.5,197.114,324.5L73.509,184.176L0,254.336l178.732,222.172   l65.15-2.504C327.414,223.414,512,55.539,512,55.539L469.402,35.492z"/>
                                                    </g>
                                                </svg>
                                                    <dd class="font-semibold text-sm">{{ $payment->detail }}</dd>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                @if(!empty($company->differential))
                                    <div class="flex flex-col pt-1.5 pb-2">
                                        <dt class="mb-1 text-gray-500 md:text-md ">{{ __('Differential between the company and its competitors') }}:</dt>
                                        <dd class="text-sm font-semibold">{{ $company->differential }}</dd>
                                    </div>
                                @endif
                                <div class="flex flex-col pt-1.5 pb-2">
                                    <div class="mb-1 text-gray-500 md:text-md ">{{ __('Type of Clients') }}: <span
                                            class="font-semibold text-black text-sm">{{ $company->type_clients }}</span>
                                    </div>
                                </div>
                                @if(!empty($company->foundation_year))
                                    <div class="flex flex-col pt-1.5 pb-2">
                                        <div class="mb-1 text-gray-500 md:text-md ">{{ __('Foundation') }}: <span
                                                class="font-semibold text-black text-sm">{{ $company->foundation_year }}</span>
                                        </div>
                                    </div>
                                @endif
                                @if(!empty($company->tax_id))
                                    <div class="flex flex-col pt-1.5 pb-2">
                                        <div class="mb-1 text-gray-500 md:text-md ">{{ __('Tax ID') }}: <span
                                                class="font-semibold text-black text-sm">{{ $company->tax_id }}</span>
                                        </div>
                                    </div>
                                @endif
                                @if(!empty($company->address))
                                    <div class="flex flex-col pt-1.5 pb-2">
                                        <dt class="mb-1 text-gray-500 md:text-md ">{{ __('Address') }}: <span
                                                class="font-semibold text-black text-sm">{{ $company->address }}</span>
                                    </div>
                                @endif
                                @if(!empty($company->sales))
                                    <div class="flex flex-col pt-1.5 pb-2">
                                        <div class="mb-1 text-gray-500 md:text-md ">{{ __('Last year sales (USD)') }}:&nbsp;<span
                                                class="font-semibold text-black text-sm">{{ $company->sales }}</span>
                                        </div>
                                    </div>
                                @endif
                                @if(!empty($company->employees))
                                    <div class="flex flex-col pt-1.5 pb-2">
                                        <div class="mb-1 text-gray-500 md:text-md ">{{ __('Employees') }}: <span
                                                class="font-semibold text-black text-sm">{{ $company->employees }}</span>
                                        </div>
                                    </div>
                                @endif
                                <div class="flex flex-col pt-1.5 pb-2">
                                    <div class="mb-1 text-gray-500 md:text-md ">{{ __('Company Type') }}: <span
                                            class="font-semibold text-black text-sm">{{ $company->public ? __('Public') : __('Private') }}</span>
                                    </div>
                                </div>
                            </dl>
                        </div>
                        <div class="lg:pl-20">
                            <ul role="list">
                                @if(!empty($company->website))
                                    <li class="flex">
                                        <a target="_blank" href="{{ addHttpIfNeeded($company->website) }}"
                                           class="group flex text-sm font-medium text-zinc-800 transition hover:text-teal-500"
                                        >
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" stroke-width="3"
                                                 fill="none"
                                                 class="h-6 w-6 flex-none transition stroke-current text-zinc-500 group-hover:text-teal-500 hover:text-teal-500">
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
                                @if(!empty($company->catalog))
                                    <li class="flex mt-4">
                                        <a target="_blank" href="{{ addHttpIfNeeded($company->catalog) }}"
                                           class="group flex text-sm font-medium text-zinc-800 transition hover:text-teal-500  "
                                        >
                                            <svg
                                                class="h-6 w-6 flex-none transition stroke-current fill-current text-zinc-500 group-hover:text-teal-500 hover:text-teal-500"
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
                                           class="group flex text-sm font-medium text-zinc-800 transition hover:text-teal-500  "
                                        >
                                            <svg
                                                class="h-6 w-6 flex-none transition stroke-current fill-current text-zinc-500 group-hover:text-teal-500 hover:text-teal-500"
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
                            @if(count($similarCompanies) > 0)
                                <div class="mt-10 flex border border-gray-400 rounded p-2 grid grid-cols-1">
                                    <div class="mb-1 text-gray-500 text-lg font-semibold text-center">{{ __('Similar companies') }}
                                    </div>
                                    <div class="w-full">
                                        <ul class="max-w-md space-y-1 list-inside ">
                                            @foreach($similarCompanies as $similarCompany)
                                                <a href="{{ route('company.show', $similarCompany) }}"
                                                   class="inline-flex items-center justify-center p-5 text-base font-medium text-gray-500 rounded-lg bg-transparent hover:text-gray-900 hover:bg-gray-100    ">
                                                    @if($similarCompany->logo)
                                                        <img src="{{ Storage::disk('s3')->url($similarCompany->logo)  }}"
                                                             alt="logo" class="w-5 h-5 me-3"/>
                                                    @endif
                                                    <span class="w-full text-black">{{ $similarCompany->name }}</span>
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
