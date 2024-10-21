<div class="mb-4">
    <div class="flex">
        <div class="relative overflow-x-auto shadow-xl rounded-lg px-4 pb-2">
            <flux:table class="w-full" :paginate="$suppliers">
                <flux:columns class="!bg-[#336699]">
                    <flux:column class="!text-white">
                        <div class="flex justify-center w-full">{{ __('Company') }}</div>
                    </flux:column>
                    <flux:column class="hidden md:table-cell !text-white">
                        <div class="flex justify-center w-full">{{ __('Description') }}</div>
                    </flux:column>
                    <flux:column class="hidden md:table-cell !text-white">
                        <div class="flex justify-center w-full">{{ __('Industry') }}</div>
                    </flux:column>
                    <flux:column class="hidden md:table-cell text-left !text-white">
                        <div class="flex justify-center w-full">{{ __('Segment') }}</div>
                    </flux:column>
                    <flux:column class="hidden md:table-cell !text-white">
                        <div class="flex justify-center w-full">{{ __('Location') }}</div>
                    </flux:column>
                    <flux:column class="hidden md:table-cell !text-white">
                        <div class="flex justify-center w-full">{{ __('Coverage') }}</div>
                    </flux:column>
                    <flux:column class="w-fit"></flux:column>
                </flux:columns>
                <flux:rows>
                    @forelse($suppliers as $i => $supplier)
                        <flux:row wire:key="{{ $supplier->id }}">
                            <flux:cell>
                                <div class="flex flex-col justify-center items-center">
                                    <flux:button variant="ghost" href="{{ route('company.show', $supplier) }}"
                                                 x-on:click="loading = true"
                                                 class="flex flex-row items-center justify-center py-2 h-fit space-x-0"
                                    >
                                        @if($supplier->logo)
                                            <div class="flex !items-center size-28 rounded">
                                                <img src="{{ Storage::disk('s3')->url($supplier->logo) }}" alt="" />
                                            </div>
                                        @else
                                            <flux:heading class="text-pretty text-center">
                                                {{ $supplier->name }}
                                            </flux:heading>
                                        @endif
                                    </flux:button>
                                    @if(auth()->check() && auth()->user()->company_id !== $supplier->id)
                                        <flux:button variant="ghost" size="xs"
                                                     icon="chat-bubble-bottom-center-text"
                                                     class="!hidden md:!flex !bg-[#f8d525] dark:text-black hover:!bg-yellow-500 contact-company-button"
                                                     @click="loading = true; $dispatch('show-contact-company', {id: {{ $supplier->id }} })"
                                        >{{ __('Contact') }}</flux:button>
                                    @endif
                                </div>
                            </flux:cell>
                            <flux:cell class="hidden md:table-cell text-wrap">
                                    {!! Str::limit($supplier->description, 200) !!}
                                    @if(strlen($supplier->description) > 200)
                                        <flux:button variant="filled" icon="ellipsis-horizontal" size="xs"
                                                     href="{{ route('company.show', $supplier) }}"
                                                     x-on:click="loading = true"
                                                     x-tooltip="{{ __('See more') }}">
                                        </flux:button>
                                    @endif
                            </flux:cell>
                            <flux:cell class="hidden md:table-cell text-center text-wrap">
                                @if($supplier->segments->count())
                                    {{ $supplier->segments->first()->industry->name }}
                                @endif
                            </flux:cell>
                            <flux:cell class="hidden md:table-cell">
                                <div class="flex flex-col justify-center items-center space-y-1.5">
                                    @foreach($supplier->segments as $i => $segment)
                                        @php if ($i > 5) break; @endphp
                                        <flux:badge size="sm" color="blue" class="!text-wrap">{{ $segment->name }}</flux:badge>
                                    @endforeach
                                </div>
                                @if($supplier->segments->count() > 5)
                                    <flux:button variant="filled" icon="ellipsis-horizontal" size="xs"
                                                 href="{{ route('company.show', $supplier) }}"
                                                 x-on:click="loading = true"
                                                 x-tooltip="{{ __('See more') }}">
                                    </flux:button>
                                @endif
                            </flux:cell>
                            <flux:cell class="hidden md:table-cell">
                                <div class="flex flex-col justify-center items-center space-y-1.5">
                                    @foreach($supplier->locations as $i => $city)
                                        @php if ($i > 5) break; @endphp
                                        <flux:badge size="sm" icon="map-pin" color="blue" class="!text-wrap">{{ $city->getNameWithCountry() }}</flux:badge>
                                    @endforeach
                                </div>
                                @if($supplier->locations->count() > 5)
                                    <flux:button variant="filled" icon="ellipsis-horizontal" size="xs"
                                                 href="{{ route('company.show', $supplier) }}"
                                                 x-on:click="loading = true"
                                                 x-tooltip="{{ __('See more') }}">
                                    </flux:button>
                                @endif
                            </flux:cell>
                            <flux:cell class="hidden md:table-cell">
                                <div class="flex flex-col justify-center items-center space-y-1.5">
                                    @foreach($supplier->coverages as $i => $coverage)
                                        @php if ($i > 5) break; @endphp
                                        <flux:badge size="sm" icon="map-pin" color="blue" class="!text-wrap">{{ $coverage->getCustomName() }}</flux:badge>
                                    @endforeach
                                </div>
                                @if($supplier->coverages->count() > 5)
                                    <flux:button variant="filled" icon="ellipsis-horizontal" size="xs"
                                                 href="{{ route('company.show', $supplier) }}"
                                                 x-on:click="loading = true"
                                                 x-tooltip="{{ __('See more') }}">
                                    </flux:button>
                                @endif
                            </flux:cell>
                            <flux:cell x-data
                                x-on:click="loading = true; $dispatch('show-reviews', { companyId: {{ $supplier->id }} })">
                                <div class="mr-2">
                                    <livewire:company-rating :company="$supplier" :rating="$supplier->getRating()"
                                                             :reviews="$supplier->reviews()->count()" :static="false"
                                                             :showUserRating="true" wire:key="{{ $supplier->id }}" lazy/>
                                </div>
                            </flux:cell>
                        </flux:row>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-4 text-center font-bold hidden md:table-cell lg:hidden">
                                <div class="uppercase">{{ __('No results found.') }}</div>
                                <div>
                                    <x-button type="button"
                                              class="bg-sky-500 hover:bg-sky-600 text-white mt-2 !tracking-normal !capitalize !text-sm"
                                              x-data x-on:click="$dispatch('show-supplier-request-modal')">
                                        <x-icons.user.plus class="stroke-gray-800"/>
                                        <div>{{ __('Try to Request a supplier') }}</div>
                                    </x-button>
                                </div>
                            </td>
                            <td colspan="7" class="px-6 py-4 text-center font-bold table-cell md:hidden lg:table-cell">
                                <div class="uppercase text-[#336699]">{{ __('No results found.') }}</div>
                                <div>
                                    <flux:button type="button" variant="ghost" icon="user-plus" icon-variant="outline"
                                                 class="!bg-[#f8d525] hover:!bg-yellow-500 !text-gray-800 mt-2"
                                              x-data x-on:click="loading = true; $dispatch('show-supplier-request-modal')">
                                        {{ __('Post a Supplier Request') }}
                                    </flux:button>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </flux:rows>
                <livewire:contact-company :coverages="$coveragesCollection" lazy />
                <livewire:company-reviews lazy/>
                <livewire:rate-company lazy />
                </tbody>
            </flux:table>
        </div>
        <div wire:loading>
            <x-loading-page/>
        </div>
    </div>
</div>
