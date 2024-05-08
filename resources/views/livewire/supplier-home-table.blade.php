<div class="mb-4">
    <div class="flex">
        <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
            <table class="w-full text-sm text-center text-gray-500 dark:text-gray-400 table-fixed">
                <thead
                    class="text-xs text-gray-700 uppercase bg-gray-300 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th scope="col" class="hidden md:table-cell px-6 py-3 w-52 md:w-60">{{ __('Company') }}</th>
                    <th scope="col" class="hidden md:table-cell px-6 py-3">{{ __('Date') }}</th>
                    <th scope="col" class="px-6 py-3 w-52 md:w-60">{{ __('Product/Service') }}</th>
                    <th scope="col" class="hidden md:table-cell px-6 py-3">{{ __('Segment') }}</th>
                    <th scope="col" class="hidden md:table-cell px-6 py-3">{{ __('Coverage') }}</th>
                    <th scope="col" class="hidden md:table-cell px-6 py-3">{{ __('Activity') }}</th>
                    <th scope="col" class="hidden md:table-cell px-6 py-3">{{ __('Request Type') }}</th>
                    <th scope="col" class="w-14 md:w-20">{{ __('Apply') }}</th>
                </tr>
                </thead>
                <tbody>
                @forelse($supplierRequests as $i => $supplierRequest)
                    <tr class="border-b dark:bg-gray-800 dark:border-gray-700 {{ $i % 2 ? 'bg-white ' : 'bg-gray-50' }}"
                        wire:key="{{ $supplierRequest->id }}">
                        <td class="hidden md:table-cell px-6 py-4 mr-5 font-medium text-gray-900 whitespace-nowrap dark:text-white truncate capitalize"
                            title="{{ $supplierRequest->user->company->name }}">
                            <a href="{{ route('company.show', $supplierRequest->user->company_id) }}"
                               class="inline-flex items-center justify-center p-5 text-base font-medium text-gray-500 rounded-lg bg-transparent hover:text-gray-900 hover:bg-gray-100 dark:text-gray-400 dark:bg-gray-800 dark:hover:bg-gray-700 dark:hover:text-white">
                                @if($supplierRequest->user->company->logo)
                                    <img src="{{ Storage::disk('s3')->url($supplierRequest->user->company->logo)  }}"
                                         alt="logo" class="hidden md:block h-10 me-3"/>
                                @endif
                                <span class="w-full">{{ $supplierRequest->user->company->name }}</span>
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
                        <td class="px-5 py-3">
                            <livewire:supplier-home-suggestion :supplierRequest="$supplierRequest" :key="$supplierRequest->id" />
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-4">{{ __('No results found.') }}</td>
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
</div>
