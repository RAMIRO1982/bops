<div class="mb-4">
    <div class="flex">
        <div class="relative overflow-x-auto shadow-xl rounded-lg">
            <table class="w-full text-sm text-center text-gray-500 table-fixed">
                <thead
                    class="text-xs bg-[#336699] text-white uppercase">
                <tr>
                    <th scope="col" class="hidden md:table-cell px-6 py-3 w-52 md:w-60">{{ __('Company') }}</th>
                    <th scope="col" class="hidden md:table-cell px-6 py-3">{{ __('Date') }}</th>
                    <th scope="col" class="px-6 py-3 w-full md:w-60">{{ __('Product/Service') }}</th>
                    <th scope="col" class="hidden md:table-cell px-6 py-3">{{ __('Segment') }}</th>
                    <th scope="col" class="hidden md:table-cell px-6 py-3">{{ __('Coverage') }}</th>
                    <th scope="col" class="hidden md:table-cell px-6 py-3">{{ __('Activity') }}</th>
                    <th scope="col" class="hidden md:table-cell px-6 py-3">{{ __('Request Type') }}</th>
                    <th scope="col" class="w-16 md:w-20">{{ __('Apply') }}</th>
                </tr>
                </thead>
                <tbody>
                @forelse($supplierRequests as $i => $supplierRequest)
                    <tr class="border-b border-gray-200 text-[#336699] hover:bg-gray-50" wire:key="{{ $supplierRequest->id }}">
                        <td class="hidden md:table-cell px-2 py-4 mr-5 font-medium text-gray-900 whitespace-nowrap capitalize"
                            title="{{ $supplierRequest->user->company->name }}">
                            <a href="{{ route('company.show', $supplierRequest->user->company) }}"
                               x-on:click="loading = true"
                               class="inline-flex items-center justify-center space-x-1 p-5 text-base font-medium text-[#336699] rounded-lg bg-transparent hover:bg-blue-100 transition-colors duration-300">
                                @if($supplierRequest->user->company->logo)
                                    <img src="{{ Storage::disk('s3')->url($supplierRequest->user->company->logo)  }}"
                                         alt="logo" class="hidden md:block h-8 me-1"/>
                                @endif
                                <span class="max-w-52 w-fit text-pretty text-base">{{ $supplierRequest->user->company->name }}</span>
                            </a>
                        </td>
                        <td class="hidden md:table-cell px-6 py-4 text-center">{{ $supplierRequest->created_at->diffForHumans() }}</td>
                        <td class="px-6 py-4 overflow-auto">{{ $supplierRequest->required_product }}</td>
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
                        <td class="hidden md:table-cell px-6 py-4">
                            @if(!empty($supplierRequest->request_type) && isset(\App\Models\SupplierRequest::REQUEST_TYPE[$supplierRequest->request_type]))
                                {{ __(\App\Models\SupplierRequest::REQUEST_TYPE[$supplierRequest->request_type]) }}
                            @endif
                        </td>
                        <td class="px-5 py-3 w-full">
                            <svg viewBox="0 0 512 512" class="w-8 h-8 cursor-pointer" x-data
                                 x-tooltip="{{ __('Request details') }}"
                                 x-on:click="loading = true; $dispatch('show-supplier-home-suggestion-modal', { id: {{ $supplierRequest->id }} })">
                                <g id="Page-1" stroke="#1E3A8A" stroke-width="1" fill="none" fill-rule="evenodd">
                                    <g id="Combined-Shape" class="fill-[#336699]" transform="translate(64.000000, 64.000000)">
                                        <path d="M384,64 L384,384 L64,384 L64,64 L384,64 Z M341.333333,106.666667 L106.666667,106.666667 L106.666667,341.333333 L341.333333,341.333333 L341.333333,106.666667 Z M320,1.42108547e-14 L320,42.6666667 L42.666,42.666 L42.6666667,320 L1.42108547e-14,320 L1.42108547e-14,1.42108547e-14 L320,1.42108547e-14 Z M298.666667,234.666667 L298.666667,277.333333 L149.333333,277.333333 L149.333333,234.666667 L298.666667,234.666667 Z M298.666667,149.333333 L298.666667,192 L149.333333,192 L149.333333,149.333333 L298.666667,149.333333 Z"></path>
                                    </g>
                                </g>
                            </svg>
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
            <div class="bg-blue-50 px-6 py-5">
                {{ $supplierRequests->links() }}
            </div>
        </div>
        <div wire:loading>
            <x-loading-page/>
        </div>
    </div>
</div>
