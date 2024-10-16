<div>
    <flux:modal wire:model.self="showModal" class="space-y-6 max-w-6xl max-h-fit">
        <div class="mt-6 space-y-6">
            <div class="flex md:flex-row md:space-x-2">
                <div @class(['hidden md:block ', 'md:w-full' => count($suggestions) == 0, 'md:w-1/2' => count($suggestions) > 0 ])>
                    <flux:heading size="lg" class="!bg-[#336699] !text-white text-center">{{ __('Request Details') }}</flux:heading>
                    <div class="text-left">
                        @if(isset($supplierRequest))
                            <ul class="list-disc mt-3 space-y-3 pl-5">
                                @if(!empty($supplierRequest->required_product))
                                    <li>
                                        <flux:subheading class="space-x-1">{{ __('Product/Service') }}:
                                            <span class="font-bold">{{ $supplierRequest->required_product }}</span>
                                        </flux:subheading>
                                    </li>
                                @endif
                                @if($supplierRequest->coverages->count() > 0)
                                    <li>
                                        <flux:subheading class="space-x-1">{{ __('Coverage') }}:
                                            <span class="font-bold">{{ implode(', ', $supplierRequest->coverages->map(fn($coverage) => ['name' => $coverage->coverageable->name ])->pluck('name')->toArray()) }}</span>
                                        </flux:subheading>
                                    </li>
                                @endif
                                @if(!empty($supplierRequest->purchase_email))
                                    <li>
                                        <flux:subheading class="space-x-1">{{ __('Email') }}:
                                            <span class="font-bold">{{ $supplierRequest->purchase_email }}</span>
                                        </flux:subheading>
                                    </li>
                                @endif
                                @if($supplierRequest->activities->count() > 0)
                                    <li>
                                        <flux:subheading class="space-x-1">{{ __('Supplier activities') }}:
                                            <span class="font-bold">{{ implode(', ', $supplierRequest->activities->map(fn($activity) => ['name' => $activity->description ])->pluck('name')->toArray()) }}</span>
                                        </flux:subheading>
                                    </li>
                                @endif
                                @if(!empty($supplierRequest->request_type) && isset(\App\Models\SupplierRequest::REQUEST_TYPE[$supplierRequest->request_type]))
                                    <li>
                                        <flux:subheading class="space-x-1">{{ __('Request Type') }}:
                                            <span class="font-bold">{{ \App\Models\SupplierRequest::REQUEST_TYPE[$supplierRequest->request_type] }}</span>
                                        </flux:subheading>
                                    </li>
                                @endif
                                @if(!empty($supplierRequest->description))
                                    <li>
                                        <flux:subheading class="space-x-1">{{ __('Description') }}:
                                            <span class="font-bold">{{ $supplierRequest->description }}</span>
                                        </flux:subheading>
                                    </li>
                                @endif
                            </ul>
                        @endif
                    </div>
                </div>

                @if(count($suggestions) > 0)

                <flux:separator variant="subtle" vertical class="hidden md:block" />

                <div class="block text-left md:w-1/2 h-[500px] overflow-y-auto">
                    <flux:heading size="lg" class="!bg-[#336699] !text-white text-center">{{ __('Supplier information') }}</flux:heading>
                    <div class="overflow-x-clip pb-5">
                        @foreach($suggestions as $suggestion)
                            <ul class="list-disc mt-3 space-y-3 pl-5">
                                @if(isset($suggestion->company))
                                    <li>
                                        <flux:subheading class="space-x-1">{{ __('Company') }}:
                                            <span class="font-bold">{{ $suggestion->company->name }}</span>
                                        </flux:subheading>
                                    </li>
                                @endif

                                @if(!empty($suggestion->email))
                                    <li>
                                        <flux:subheading class="space-x-1">{{ __('Email') }}:
                                            <span class="font-bold">{{ $suggestion->email }}</span>
                                        </flux:subheading>
                                    </li>
                                @endif

                                @if(!empty($suggestion->phone))
                                    <li>
                                        <flux:subheading class="space-x-1">{{ __('Phone') }}:
                                            <span class="font-bold">{{ $suggestion->phone }}</span>
                                        </flux:subheading>
                                    </li>
                                @endif

                                @if(!empty($suggestion->known) && isset(\App\Models\RequestSuggestion::KNOWN_TYPES[$suggestion->known]))
                                    <li>
                                        <flux:subheading class="space-x-1">{{ __('How did you know it?') }}:
                                            <span class="font-bold">{{ __(\App\Models\RequestSuggestion::KNOWN_TYPES[$suggestion->known]) }}</span>
                                        </flux:subheading>
                                    </li>
                                @endif

                                @if(!empty($suggestion->website))
                                    <li>
                                        <flux:subheading class="space-x-1">{{ __('Website') }}:
                                            <span class="font-bold">{{ $suggestion->website }}</span>
                                        </flux:subheading>
                                    </li>
                                @endif

                                @if(!empty($suggestion->description))
                                    <li>
                                        <flux:subheading class="space-x-1">{{ __('Description') }}:
                                            <span class="font-bold">{{ $suggestion->description }}</span>
                                        </flux:subheading>
                                    </li>
                                @endif
                            </ul>

                            <flux:separator class="!my-4" />

                            <div>
                                <flux:subheading class="!text-xs">{{ __('Suggested By') }}</flux:subheading>

                                <x-user-post-signature :user="$suggestion->user" :email='false' />

                                <div class="flex flex-row space-x-2 items-end">
                                    @if(isset($suggestion->user_id) && $suggestion->user->isBuyer() && auth()->check() && auth()->user()->id !== $suggestion->user_id)
                                        <flux:button type="submit" size="xs" variant="ghost"
                                                     class="hidden md:block !bg-[#f8d525] hover:!bg-yellow-500 !text-gray-800 mt-1.5 ml-1"
                                                     wire:click="contactRecommender({{ $suggestion->id }})">
                                            {{ __('Send message to suggester') }}
                                        </flux:button>
                                    @endif

                                    @if(!$suggestion->contact_supplier)
                                        <flux:button type="submit" size="xs"
                                                     wire:click="contactSupplier({{ $suggestion->id }})"
                                                     class="hidden md:block mt-1.5 ml-1 !text-[#336699] !border-[#336699]"
                                        >
                                            {{ __('Contact supplier') }}
                                        </flux:button>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if(count($suggestions) > 0)
                        <div class="w-auto ml-2 mt-3">{{ $suggestions->links() }}</div>
                    @endif

                </div>
                @endif
            </div>
        </div>
        <div name="footer">
            @if(isset($supplierRequest) && $supplierRequest->sos === 0)
                <div wire:click="askForHelp"
                    class="group block max-w-xl mx-auto rounded-lg pt-2 pr-4 pb-2 pl-4 bg-white ring-1 ring-slate-900/5 shadow-lg space-y-3 cursor-pointer">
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
                            <p class="text-slate-500 text-xs md:text-sm">{{ __('Still can\'t find the provider you need?') }}</p>
                            <p class="text-slate-500 text-xs md:text-sm">{{ __('Send your request to our advisors to receive extra help') }}</p>
                        </div>
                        <x-button type="button">{{ __('Click here') }}</x-button>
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
        </div>
    </flux:modal>
</div>
