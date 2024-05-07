<div>
    <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
        <table class="w-full text-sm text-center text-gray-500 dark:text-gray-400 table-fixed">
            <thead
                class="text-xs text-gray-700 uppercase bg-gray-300 dark:bg-gray-700 dark:text-gray-400">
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
                <tr class="border-b dark:bg-gray-800 dark:border-gray-700 {{ $i % 2 ? 'bg-white ' : 'bg-gray-50' }}"
                    wire:key="{{ $supplierRequest->id }}">
                    <td class="hidden md:table-cell py-2 font-medium text-gray-900">{{ $supplierRequest->id }}</td>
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
                    <td colspan="6" class="px-6 py-4 text-center">{{ __('No results found.') }}</td>
                </tr>
            @endforelse
            </tbody>
        </table>
        <div class="px-6 py-5">
            {{ $supplierRequests->links() }}
        </div>
    </div>
    <div wire:loading>
        <x-loading-page/>
    </div>
</div>
