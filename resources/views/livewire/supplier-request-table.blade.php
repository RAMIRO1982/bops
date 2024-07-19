<div>
    <div class="relative overflow-x-auto shadow-xl rounded-lg">
        <table class="w-full text-sm text-center text-gray-500 table-fixed">
            <thead
                class="bg-[#336699] text-white text-xs uppercase">
            <tr>
                <th scope="col" class="hidden md:table-cell py-3 w-36">{{ __('Request Number') }}</th>
                <th scope="col" class="hidden md:table-cell py-3 w-36">{{ __('Date') }}</th>
                <th scope="col" class="hidden md:table-cell py-3 pl-6 text-left">{{ __('Segment') }}</th>
                <th scope="col" class="hidden md:table-cell py-3 pl-6 text-left">{{ __('Coverage') }}</th>
                <th scope="col" class="py-3">{{ __('Product/Service') }}</th>
                <th scope="col" class="py-3 w-36">{{ __('Answers') }}</th>
            </tr>
            </thead>
            <tbody>
            @forelse($supplierRequests as $i => $supplierRequest)
                <tr class="border-b border-gray-200 text-[#336699] hover:bg-gray-50"
                    wire:key="{{ $supplierRequest->id }}">
                    <td class="hidden md:table-cell py-2 font-medium">{{ $supplierRequest->id }}</td>
                    <td class="hidden md:table-cell py-2">{{ $supplierRequest->created_at->format('d/m/Y') }}</td>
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
                    <td>
                        <x-button type="button" x-data
                                  x-on:click="loading = true; $dispatch('show-supplier-suggestions-modal', {id: {{ $supplierRequest->id }} })"
                                  class="bg-[#f8d525] hover:!bg-yellow-500 !text-gray-800 !px-2 !py-1">
                            <span
                                class="inline-flex items-center justify-center w-5 h-5 text-xs font-bold text-gray-800 bg-white rounded-full mr-1">
                                {{ $supplierRequest->suggestions_count > 99 ? '99' : $supplierRequest->suggestions_count }}
                            </span>
                            <div class="font-bold text-sm tracking-wider normal-case">{{ __('Messages') }}</div>
                        </x-button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-4 text-center font-bold uppercase">{{ __('No results found.') }}</td>
                </tr>
            @endforelse
            <livewire:supplier-request-suggestions />
            </tbody>
        </table>
        <div class="px-6 py-5 bg-blue-50">
            {{ $supplierRequests->links() }}
        </div>
    </div>
    <div wire:loading>
        <x-loading-page/>
    </div>
</div>
