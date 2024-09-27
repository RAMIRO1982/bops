<div class="mb-4">
    <div class="flex">
        <div class="relative overflow-x-auto shadow-xl rounded-lg">
            <table class="w-full text-sm text-center text-gray-500 table-fixed">
                <thead
                    class="text-xs bg-[#336699] text-white uppercase">
                <tr>
                    <th scope="col" class="hidden md:table-cell px-6 py-3 w-52 md:w-60">{{ __('Company') }}</th>
                    <th scope="col" class="pr-6 py-3">{{ __('Product/Service') }}</th>
                    <th scope="col" class="pr-6 py-3">{{ __('State') }}</th>
                    <th scope="col" class="hidden md:table-cell px-6 py-3 text-left">{{ __('Segment') }}</th>
                    <th scope="col" class="hidden md:table-cell px-6 py-3 text-left">{{ __('Coverage') }}</th>
                    <th scope="col" class="hidden md:table-cell px-6 py-3 text-left">{{ __('Activity') }}</th>
                    <th scope="col" class="hidden md:table-cell p-3">{{ __('Request Type') }}</th>
                    <th scope="col" class="w-24"><span class="hidden md:block">{{ __('Apply') }}</span></th>
                </tr>
                </thead>
                <tbody class="divide-y">
                @forelse($supplierRequests as $i => $supplierRequest)
                    <tr @class([
                        'text-[#336699]',
                        'bg-gray-200 shadow-none' => $supplierRequest->state == 'finished',
                        'bg-transparent' => $supplierRequest->state == 'active'
                        ])
                        wire:key="{{ $supplierRequest->id }}">
                        <td class="hidden md:table-cell p-1 md:p-3 mr-5 font-medium">
                            <div @if(isset($supplierRequest->user->company->description)) x-tooltip="{{ $supplierRequest->user->company->description }}" @endif
                               class="flex w-fit items-center mx-auto px-4 py-2 font-medium rounded-lg bg-transparent hover:bg-blue-100 cursor-default">
                                @if($supplierRequest->user->company->logo)
                                    <img src="{{ Storage::disk('s3')->url($supplierRequest->user->company->logo)  }}"
                                         alt="{{ $supplierRequest->user->company->name }}"
                                         x-tooltip="{{ $supplierRequest->user->company->name }}"
                                         class="max-h-40 max-w-40"/>
                                @else
                                    <span class="flex text-base text-wrap justify-center">
                                        {{ $supplierRequest->user->company->name }}
                                    </span>
                                @endif
                            </div>
                        </td>
                        <td class="pr-6 py-4 overflow-auto">{{ $supplierRequest->required_product }}</td>
                        <td class="pr-6 py-4 text-center">
                            <div class="flex flex-col items-center">
                                <div class="w-fit">
                                    <x-supplier-request.state :$supplierRequest class="!items-center"/>
                                </div>
                            </div>
                        </td>
                        <td class="hidden md:table-cell px-6 py-4 text-left">
                            <ul class="list-disc">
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
                        <td class="hidden md:table-cell px-6 py-4 text-left">
                            <ul class="list-disc text-left">
                                @foreach($supplierRequest->activities as $activity)
                                    <li>{{ $activity->description }}</li>
                                @endforeach
                            </ul>
                        </td>
                        <td class="hidden md:table-cell p-4">
                            @if(!empty($supplierRequest->request_type) && isset(\App\Models\SupplierRequest::REQUEST_TYPE[$supplierRequest->request_type]))
                                {{ __(\App\Models\SupplierRequest::REQUEST_TYPE[$supplierRequest->request_type]) }}
                            @endif
                        </td>
                        <td class="mx-auto">
                            @if($supplierRequest->state == 'active')
                                @can('apply', $supplierRequest)
                                    <x-button x-tooltip="{{ __('Request details') }}"
                                              x-on:click="loading = true; $dispatch('open-supplier-suggestion-modal', { id: {{ $supplierRequest->id }} })"
                                              class="bg-[#f8d525] hover:!bg-yellow-500 !text-gray-800 !px-2 !py-1">
                                        <x-icons.paper-airplane class="!size-[22px]"/>
                                    </x-button>
                                @else
                                    <div class="flex flex-row items-center justify-center text-gray-600 bg-gray-200 rounded-xl w-fit mx-auto p-1.5">
                                        <x-icons.check class="!size-5" />
                                        <div class="text-xs font-bold">{{ __('Applied') }}</div>
                                    </div>
                                @endcan
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-6 py-4 font-bold uppercase text-[#336699]">{{ __('No results found.') }}</td>
                    </tr>
                @endforelse
                <livewire:supplier-home-suggestion  />
                </tbody>
            </table>
            @if($supplierRequests->hasMorePages())
                <div x-data x-intersect="$wire.loadMore()"></div>
            @endif
        </div>
        <div wire:loading>
            <x-loading-page/>
        </div>
    </div>
</div>
