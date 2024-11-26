<div>
    <div class="space-y-6">
        <div class="flex md:flex-row md:space-x-2">
            @if(count($suggestions) > 0)
                <div class="text-left w-full">
                    <div class="overflow-x-clip pb-5 space-y-6">
                        @foreach($suggestions as $suggestion)
                            <ul class="list-disc space-y-3 pl-5 h-[20vh] overflow-y-auto">
                                @if(isset($suggestion->company))
                                    <li>
                                        <div class="flex flex-row space-x-3 items-center justify-start">
                                            <flux:subheading class="space-x-1">{{ __('Company') }}:
                                                <span class="font-bold">{{ $suggestion->company->name }}</span>
                                            </flux:subheading>

                                            @if(!$suggestion->contact_supplier)
                                                <flux:button variant="ghost" size="xs"
                                                             icon="chat-bubble-bottom-center-text"
                                                             class="!hidden md:!flex !bg-[#f8d525] dark:text-black hover:!bg-yellow-500 contact-company-button"
                                                             wire:click="contactSupplier({{ $suggestion->id }})"
                                                >{{ __('Contact supplier') }}</flux:button>
                                            @else
                                                <flux:badge as="button" variant="pill" icon="check-circle" size="sm">{{ __('He has already been contacted')  }}</flux:badge>
                                            @endif
                                        </div>
                                    </li>
                                @endif

                                <li>
                                    <flux:subheading class="space-x-1">{{ __('Email') }}:
                                        <span class="font-bold">{{ empty($suggestion->email) ? __('Not provided') : $suggestion->email }}</span>
                                    </flux:subheading>
                                </li>

                                <li>
                                    <flux:subheading class="space-x-1">{{ __('Phone') }}:
                                        <span class="font-bold">{{ empty($suggestion->phone) ? __('Not provided') : $suggestion->phone }}</span>
                                    </flux:subheading>
                                </li>

                                <li>
                                    <flux:subheading class="space-x-1">{{ __('How did you know it?') }}:
                                        <span class="font-bold">{{ empty($suggestion->known) ? __('Not provided') : __($suggestion->known->label()) }}</span>
                                    </flux:subheading>
                                </li>

                                <li>
                                    <flux:subheading class="space-x-1">{{ __('Website') }}:
                                        <span class="font-bold">{{ empty($suggestion->website) ? __('Not provided') : $suggestion->website }}</span>
                                    </flux:subheading>
                                </li>

                                <li>
                                    <flux:subheading class="space-x-1">{{ __('Description') }}:
                                        <span class="font-bold">{{ empty($suggestion->description) ? __('Not provided') : $suggestion->description }}</span>
                                    </flux:subheading>
                                </li>
                            </ul>

                            <div>
                                <flux:subheading class="!text-xs">{{ __('Suggested By') }}</flux:subheading>

                                <div class="flex flex-row justify-between">
                                    <x-user-post-signature :user="$suggestion->user" :email='false' />

                                    <div class="flex flex-row space-x-2 items-start">
                                        @if(isset($suggestion->user_id) && $suggestion->user->isBuyer() && auth()->check() && auth()->user()->id !== $suggestion->user_id)
                                            <flux:button size="xs" variant="ghost" icon="chat-bubble-bottom-center-text"
                                                         class="hidden md:flex !bg-[#f8d525] hover:!bg-yellow-500 !text-gray-800"
                                                         wire:click="contactRecommender({{ $suggestion->id }})">
                                                {{ __('Send message to suggester') }}
                                            </flux:button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                        <flux:separator class="mb-5" />
                        <div class="w-auto ml-2">{{ $suggestions->links() }}</div>
                </div>
            @else
                <flux:card>
                    <flux:heading size="lg">{{ __('There are no suggestions for this request yet') }}.. 😔</flux:heading>
                </flux:card>
            @endif
        </div>
    </div>
</div>
