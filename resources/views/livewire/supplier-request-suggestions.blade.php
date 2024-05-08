<div>
    <button type="button" wire:click="openModal"
            class="inline-flex items-center px-5 py-2.5 text-sm font-medium text-center text-gray-800 bg-gray-300 hover:bg-gray-400 rounded-lg">
        {{ __('Messages') }}
        <span
            class="inline-flex items-center justify-center w-4 h-4 ms-2 text-xs font-semibold text-gray-800 bg-white rounded-full">
            {{ $this->suggestionCount }}
        </span>
    </button>
    <x-dialog-modal :id="$supplierRequest->id" wire:model.live="showModal" max-width="4xl">
        <x-slot name="title">
            <div class="flex justify-end">
                <svg viewBox="0 0 24 24" fill="none" class="w-6 h-6 m-2 cursor-pointer" wire:click="hideModal('{{ !is_null(request('request_suggestion_id')) }}')">
                    <g clip-path="url(#clip0_429_11081)">
                        <circle cx="12" cy="11.9999" r="9" stroke="#292929" stroke-width="2.5" stroke-linecap="round"
                                stroke-linejoin="round"/>
                        <path d="M14 10.0001L10 14.0001" stroke="#292929" stroke-width="2.5" stroke-linecap="round"
                              stroke-linejoin="round"/>
                        <path d="M10 10.0001L14 14.0001" stroke="#292929" stroke-width="2.5" stroke-linecap="round"
                              stroke-linejoin="round"/>
                    </g>
                    <defs>
                        <clipPath id="clip0_429_11081">
                            <rect width="24" height="24" fill="white"/>
                        </clipPath>
                    </defs>
                </svg>
            </div>
        </x-slot>

        <x-slot name="content">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                <div class="hidden md:block">
                    <p class="text-lg text-gray-600 font-bold text-center mb-3 bg-gray-300">{{ __('Request Details') }}</p>
                    <div class="pr-2 text-left overflow-y-auto h-96">
                        <p class="text-base text-gray-600 font-bold text-center mt-2">{{ auth()->user()->name }}
                            - {{ auth()->user()->company->name }}</p>
                        <ul class="list-disc mt-3 space-y-3 pl-5">
                            @if(!empty($supplierRequest->required_product))
                                <li>{{ __('Product/Service') }}:<span
                                        class="font-bold ml-1">{{ $supplierRequest->required_product }}</span></li>
                            @endif
                            @if($supplierRequest->coverages->count() > 0)
                                <li>{{ __('Coverage') }}:<span
                                        class="font-bold ml-1">{{ implode(', ', $supplierRequest->coverages->map(fn($coverage) => ['name' => $coverage->coverageable->name ])->pluck('name')->toArray()) }}</span>
                                </li>
                            @endif
                            @if(!empty($supplierRequest->purchase_email))
                                <li>{{ __('Email') }}:<span
                                        class="font-bold ml-1">{{ $supplierRequest->purchase_email }}</span></li>
                            @endif
                            @if($supplierRequest->activities->count() > 0)
                                <li>{{ __('Supplier activities') }}:<span
                                        class="font-bold ml-1">{{ implode(', ', $supplierRequest->activities->map(fn($activity) => ['name' => $activity->description ])->pluck('name')->toArray()) }}</span>
                                </li>
                            @endif
                            @if(!empty($supplierRequest->request_type) && isset(\App\Models\SupplierRequest::getRequestTypes()[$supplierRequest->request_type]))
                                <li>{{ __('Request Type') }}:<span
                                        class="font-bold ml-1">{{ \App\Models\SupplierRequest::getRequestTypes()[$supplierRequest->request_type] }}</span>
                                </li>
                            @endif
                            @if(!empty($supplierRequest->description))
                                <li>{{ __('Description') }}:<span
                                        class="font-bold ml-1">{{ $supplierRequest->description }}</span></li>
                            @endif
                        </ul>
                    </div>
                </div>
                <div class="text-left border-l-0 md:border-l pl-0 md:pl-2">
                    <p class="text-lg text-gray-600 font-bold text-center mb-3 bg-gray-300">{{ __('Supplier information') }}</p>
                    <div class="overflow-y-auto h-96 overflow-x-clip">
                        @foreach($suggestions as $suggestion)
                            <ul class="list-disc my-3 space-y-3 pl-5">
                                @if(!empty($suggestion->company))
                                    <li>{{ __('Company') }}:<span
                                            class="font-bold ml-1">{{ $suggestion->company }}</span></li>
                                @endif
                                @if(!empty($suggestion->email))
                                    <li>{{ __('Email') }}:<span class="font-bold ml-1">{{ $suggestion->email }}</span>
                                    </li>
                                @endif
                                @if(!empty($suggestion->phone))
                                    <li>{{ __('Phone') }}:<span class="font-bold ml-1">{{ $suggestion->phone }}</span>
                                    </li>
                                @endif
                                @if(!empty($suggestion->known) && isset(\App\Models\RequestSuggestion::getKnowTypes()[$suggestion->known]))
                                    <li>{{ __('How did you know it?') }}:<span
                                            class="font-bold ml-1">{{ __(\App\Models\RequestSuggestion::getKnowTypes()[$suggestion->known]) }}</span>
                                    </li>
                                @endif
                                @if(!empty($suggestion->website))
                                    <li>{{ __('Website') }}:<span
                                            class="font-bold ml-1">{{ $suggestion->website }}</span></li>
                                @endif
                                @if(!empty($suggestion->description))
                                    <li>{{ __('Description') }}:<span
                                            class="font-bold ml-1">{{ $suggestion->description }}</span></li>
                                @endif
                                <div class="mt-3">
                                    <p class="text-sm text-gray-600">{{ __('Suggested By') }}</p>
                                    <div class="flex items">
                                        <div class="flex items">
                                            <img src="{{ $suggestion->user->profile_photo_url }}"
                                                 class="w-8 h-8 rounded-full object-cover"
                                                 alt="{{ $suggestion->user->name }}">

                                            <div class="ml-2">
                                                <p class="text-sm font-semibold text-gray-900">{{ $suggestion->user->name }}</p>
                                                <p class="text-xs text-gray-500">
                                                    <span>{{ $suggestion->user->company->name }}&nbsp;|&nbsp;</span>
                                                    @if(isset($suggestion->user->department))
                                                        <span class="hidden md:inline-block">{{ $suggestion->user->department->name }}&nbsp;|&nbsp;</span>
                                                    @endif
                                                    @if(isset($suggestion->user->position))
                                                        <span class="hidden md:inline-block">{{ $suggestion->user->position->name }}&nbsp;|&nbsp;</span>
                                                    @endif
                                                    <span class="inline-block">{{ $suggestion->created_at->diffForHumans() }}</span>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </ul>
                        @endforeach
                    </div>
                    @if(count($suggestions) > 0)
                        <div class="w-auto ml-2">{{ $suggestions->links() }}</div>
                    @endif

                </div>
            </div>
        </x-slot>
        <x-slot name="footer">
            @if($supplierRequest->sos === 0)
                <div wire:click="askForHelp"
                    class="group block max-w-xl mx-auto rounded-lg pt-2 pr-4 pb-2 pl-4 bg-white ring-1 ring-slate-900/5 shadow-lg space-y-3 hover:bg-sky-500 hover:ring-sky-500 cursor-pointer">
                    <div class="flex items-center space-x-3">
                        <svg id="Layer_1" viewBox="0 0 512 512" xml:space="preserve"
                             class="w-10 stroke-sky-500 group-hover:stroke-white hidden md:flex">
                            <path style="fill:#C3E678;"
                                  d="M469.779,109.899H42.221c-18.891,0-34.205,15.314-34.205,34.205v171.023  c0,18.891,15.314,34.205,34.205,34.205h153.936l-0.003,0.003l47.757,47.757c6.678,6.68,17.507,6.68,24.186,0l47.757-47.757  l-0.003-0.003h153.928c18.891,0,34.205-15.314,34.205-34.205V144.103C503.983,125.213,488.669,109.899,469.779,109.899z"/>
                            <path
                                d="M469.779,101.882H42.221C18.941,101.882,0,120.823,0,144.103v171.023c0,23.28,18.941,42.221,42.221,42.221h150.608  l45.412,45.413c4.744,4.744,11.052,7.357,17.762,7.357c6.709,0,13.018-2.612,17.762-7.357l45.413-45.413h150.601  c23.28,0,42.221-18.941,42.221-42.221V144.103C512,120.823,493.059,101.882,469.779,101.882z M495.967,315.126  c0,14.44-11.748,26.188-26.188,26.188H315.851c-2.25,0-4.345,0.942-5.832,2.518l-47.59,47.59c-1.716,1.716-3.998,2.662-6.425,2.662  s-4.708-0.945-6.424-2.662l-47.549-47.549c-1.49-1.603-3.603-2.561-5.874-2.561H42.221c-14.44,0-26.188-11.748-26.188-26.188  V144.102c0-14.44,11.748-26.188,26.188-26.188h427.557c14.44,0,26.188,11.748,26.188,26.188V315.126z"/>
                            <path
                                d="M153.386,170.292c-4.427,0-8.017,3.589-8.017,8.017v43.29H92.994v-43.29c0-4.427-3.589-8.017-8.017-8.017  c-4.427,0-8.017,3.589-8.017,8.017v102.614c0,4.427,3.589,8.017,8.017,8.017c4.427,0,8.017-3.589,8.017-8.017v-43.29h52.376v43.29  c0,4.427,3.589,8.017,8.017,8.017c4.427,0,8.017-3.589,8.017-8.017V178.309C161.403,173.882,157.815,170.292,153.386,170.292z"/>
                            <path
                                d="M341.511,272.905h-51.307c-0.295,0-0.534-0.239-0.534-0.534v-94.063c0-4.427-3.589-8.017-8.017-8.017  c-4.427,0-8.017,3.589-8.017,8.017v94.063c0,9.136,7.432,16.568,16.568,16.568h51.307c4.427,0,8.017-3.589,8.017-8.017  C349.528,276.494,345.939,272.905,341.511,272.905z"/>
                            <path
                                d="M196.142,186.325h51.307c4.427,0,8.017-3.589,8.017-8.017s-3.589-8.017-8.017-8.017h-51.307  c-9.136,0-16.568,7.432-16.568,16.568v85.512c0,9.136,7.432,16.568,16.568,16.568h51.307c4.427,0,8.017-3.589,8.017-8.017  c0-4.427-3.589-8.017-8.017-8.017h-51.307c-0.295,0-0.534-0.239-0.534-0.534v-34.739h34.739c4.427,0,8.017-3.589,8.017-8.017  s-3.589-8.017-8.017-8.017h-34.739v-34.739C195.608,186.565,195.847,186.325,196.142,186.325z"/>
                            <path
                                d="M401.37,170.291h-25.653c-9.136,0-16.568,7.432-16.568,16.568v94.063c0,4.427,3.589,8.017,8.017,8.017  c4.427,0,8.017-3.589,8.017-8.017v-26.188h26.188c23.28,0,42.221-18.941,42.221-42.221S424.65,170.291,401.37,170.291z   M401.37,238.701h-26.188v-51.841c0-0.295,0.239-0.534,0.534-0.534h25.653c14.44,0,26.188,11.748,26.188,26.188  C427.557,226.952,415.809,238.701,401.37,238.701z"/>
                        </svg>
                        <div class="text-center">
                            <p class="text-slate-500 group-hover:text-white text-xs md:text-sm">{{ __('Still can\'t find the provider you need?') }}</p>
                            <p class="text-slate-500 group-hover:text-white text-xs md:text-sm">{{ __('Send your request to our advisors to receive extra help') }}</p>
                        </div>
                        <x-button
                            class="text-slate-900 group-hover:text-white text-sm font-semibold uppercase">{{ __('Click here') }}</x-button>
                    </div>
                </div>
            @else
                <div
                    class="group block max-w-xl mx-auto rounded-lg pt-2 pr-4 pb-2 pl-4 bg-white ring-1 ring-slate-900/5 shadow-lg space-y-3">
                    <div class="flex items-center space-x-2">
                        <svg fill="#37bf12" class="w-10 stroke-sky-500 group-hover:stroke-white" id="Capa_1"
                             viewBox="0 0 496.124 496.124" xml:space="preserve" stroke="#37bf12"><g
                                id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <g>
                                    <path
                                        d="M420.001,219.7c3.666,14.313,5.811,29.238,5.811,44.676c0,99.828-81.199,181.024-181.022,181.024 c-99.821,0-181.039-81.195-181.039-181.024c0-99.824,81.218-181.041,181.039-181.041c25.442,0,49.633,5.338,71.623,14.848 l26.912-43.26c-29.949-14.15-63.27-22.307-98.535-22.307c-127.793,0-231.764,103.971-231.764,231.76 c0,127.779,103.971,231.748,231.764,231.748c127.774,0,231.743-103.969,231.743-231.748c0-35.516-8.271-69.062-22.599-99.178 L420.001,219.7z"></path>
                                    <path
                                        d="M463.159,6.385c-19.811-12.32-45.882-6.279-58.217,13.533L236.88,289.985l-56.299-80.289 c-13.389-19.104-39.775-23.729-58.879-10.338c-19.1,13.408-23.742,39.756-10.336,58.877l93.002,132.633 c7.93,11.291,20.855,17.996,34.609,17.996c0.379,0,0.777,0,1.157-0.018c14.181-0.396,27.229-7.871,34.72-19.914L476.702,64.6 C489.05,44.766,482.972,18.713,463.159,6.385z"></path>
                                </g>
                            </g>
                        </svg>
                        <div class="text-center">
                            <p class="text-black text-sm">{{ __('One of our advisors will contact you shortly to provide you with support') }}</p>
                        </div>
                    </div>
                </div>
            @endif
        </x-slot>
    </x-dialog-modal>
</div>
