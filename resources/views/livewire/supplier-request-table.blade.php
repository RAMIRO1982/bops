<div>
    <div class="relative overflow-x-auto shadow-xl rounded-lg">
        <table class="w-full text-sm text-center text-gray-500 table-fixed">
            <thead
                class="bg-blue-900 text-white text-xs uppercase">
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
                <tr class="border-b border-gray-200 text-blue-900 hover:bg-gray-50"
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
                        <livewire:supplier-request-suggestions :supplierRequest="$supplierRequest" wire:key="{{ $supplierRequest->id }}"/>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-4 text-center font-bold uppercase">{{ __('No results found.') }}</td>
                </tr>
            @endforelse
            </tbody>
        </table>
        <div class="px-6 py-5 bg-gray-200">
            {{ $supplierRequests->links() }}
        </div>
    </div>
    <div wire:loading>
        <x-loading-page/>
    </div>
</div>
