<div>
    <div class="relative overflow-x-auto shadow-xl rounded-lg">
        <table class="w-full text-sm text-center text-gray-500 table-fixed">
            <thead
                class="bg-[#336699] text-white text-xs uppercase">
            <tr>
                <th scope="col" class="hidden md:table-cell py-3 w-36">{{ __('Publication') }}</th>
                <th scope="col" class="hidden md:table-cell py-3 w-40">{{ __('State') }}</th>
                <th scope="col" class="hidden md:table-cell py-3 pl-6 text-left">{{ __('Segment') }}</th>
                <th scope="col" class="hidden md:table-cell py-3 pl-6 text-left">{{ __('Coverage') }}</th>
                <th scope="col" class="py-3">{{ __('Product/Service') }}</th>
                <th scope="col" class="text-left w-20 md:w-24"><span class="hidden md:block">{{ __('Answers') }}</span>
                </th>
                <th scope="col" class="text-left w-14"></th>
            </tr>
            </thead>
            <tbody>
            @forelse($supplierRequests as $i => $supplierRequest)
                <tr class="border-b border-gray-200 text-[#336699] hover:bg-gray-50"
                    wire:key="{{ $supplierRequest->id }}">
                    <td class="hidden md:table-cell py-2">{{ $supplierRequest->created_at->format('d/m/Y') }}</td>
                    <td class="hidden md:table-cell">
                        <div class="mx-auto w-fit">
                            <x-supplier-request.state :$supplierRequest class="items-center"/>
                        </div>
                    </td>
                    <td class="hidden md:table-cell px-6 py-4 text-left">
                        <ul class="list-disc text-left">
                            @foreach($supplierRequest->segments as $segment)
                                <li>{{ $segment->name }}</li>
                            @endforeach
                        </ul>
                    </td>
                    <td class="hidden md:table-cell px-6 py-4 text-left">
                        <ul class="list-disc text-left">
                            @foreach($supplierRequest->coverages as $coverage)
                                <li>{{ $coverage->getCustomName() }}</li>
                            @endforeach
                        </ul>
                    </td>
                    <td class="px-6 py-4 ml-6 overflow-auto">{{ $supplierRequest->required_product }}</td>
                    <td class="px-6 py-4">
                        <div class="relative cursor-pointer w-fit p-1 rounded-lg hover:bg-blue-200"
                             x-tooltip="{{ $supplierRequest->suggestions_count }} {{ __('Messages') }}"
                             x-on:click="loading = true; $dispatch('show-supplier-suggestions-modal', {id: {{ $supplierRequest->id }} })">
                            <div
                                class="absolute -top-1 -left-1 h-4 w-4 rounded-full ring-2 ring-yellow-500 bg-[#f8d525]">
                                <div class="font-bold text-center ml-[1px] w-4 text-gray-700 text-xs">
                                    {{ $supplierRequest->suggestions_count > 99 ? '99' : $supplierRequest->suggestions_count }}
                                </div>
                            </div>
                            <x-icons.mail width="6"/>
                        </div>
                    </td>
                    <td>
                        @if($supplierRequest->state == 'active')
                            <x-dropdown align="right" width="38" dropdownClasses="!mt-0.5 !border !shadow-md">
                                <x-slot name="trigger">
                                    <x-icons.more.horizontal x-data="{ active: false }" x-on:click="active = true"
                                                             x-on:click.outside="active = false"
                                                             x-bind:class="active ? 'bg-blue-100' : ''"
                                                             class="cursor-pointer !size-8 p-1 rounded-lg hover:bg-blue-100"/>
                                </x-slot>

                                <x-slot name="content">
                                    <div class="w-40">
                                        <div
                                            class="block w-full px-4 py-2 text-left text-sm leading-5 hover:bg-blue-100 focus:outline-none focus:bg-blue-100 transition duration-150 ease-in-out cursor-pointer"
                                            x-on:click="loading = true; $dispatch('show-edit-supplier-request-modal', {id: {{ $supplierRequest->id }}})">
                                            <div class="flex flex-row items-center justify-start space-x-1">
                                                <x-icons.edit class="!size-5"/>
                                                <div>{{ __('Edit') }}</div>
                                            </div>
                                        </div>
                                        <div
                                            class="block w-full px-4 py-2 text-left text-sm leading-5 hover:bg-blue-100 focus:outline-none focus:bg-blue-100 transition duration-150 ease-in-out cursor-pointer"
                                            x-on:click="loading = true; $dispatch('show-supplier-request-close-at-modal', {id: {{ $supplierRequest->id }}})"
                                        >
                                            <div class="flex flex-row items-center justify-start space-x-1">
                                                <x-icons.calendar class="!size-5"/>
                                                <div>{{ __('Closing date') }}</div>
                                            </div>
                                        </div>
                                        <div
                                            class="block w-full px-4 py-2 text-left text-sm leading-5 hover:bg-blue-100 focus:outline-none focus:bg-blue-100 transition duration-150 ease-in-out cursor-pointer"
                                            x-on:click="loading = true; $dispatch('finish-supplier-request', {id: {{ $supplierRequest->id }}})"
                                        >
                                            <div class="flex flex-row items-center justify-start space-x-1">
                                                <x-icons.flag class="!size-5"/>
                                                <div>{{ __('Finish') }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </x-slot>
                            </x-dropdown>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-4 text-center font-bold uppercase">{{ __('No results found.') }}</td>
                </tr>
            @endforelse
            <livewire:edit-supplier-request :coverages="$arrayCoverages" :segments="$arraySegments"/>
            <livewire:edit-supplier-request-close-date/>
            <livewire:supplier-request-suggestions/>
            </tbody>
        </table>
        <div class="px-6 py-8 bg-blue-50 h-28">
            {{ $supplierRequests->links() }}
        </div>
    </div>
    <div wire:loading>
        <x-loading-page/>
    </div>
</div>
