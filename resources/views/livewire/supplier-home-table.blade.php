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
                               class="items-center justify-center px-4 py-2 text-base font-medium text-[#336699] rounded-lg bg-transparent hover:bg-blue-100 transition-colors duration-300">
                                @if($supplierRequest->user->company->logo)
                                    <img src="{{ Storage::disk('s3')->url($supplierRequest->user->company->logo)  }}"
                                         alt="{{ $supplierRequest->user->company->name }}"
                                         x-tooltip="{{ $supplierRequest->user->company->name }}"
                                         class="hidden lg:block max-h-40 max-w-40"/>
                                @else
                                    <span class="text-base"
                                          x-tooltip="{{ $supplierRequest->user->company->name }}">
                                        {{ Str::limit($supplierRequest->user->company->name, 25) }}
                                    </span>
                                @endif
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
                            <x-icons.paper-airplane class="cursor-pointer" x-data
                                                    x-tooltip="{{ __('Request details') }}"
                                                    x-on:click="loading = true; $dispatch('show-supplier-home-suggestion-modal', { id: {{ $supplierRequest->id }} })"
                            />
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
