<div>
    <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
        <table class="w-full text-xs md:text-sm text-center text-gray-500 dark:text-gray-400 table-fixed">
            <thead
                class="text-xs text-gray-700 uppercase bg-gray-300 dark:bg-gray-700 dark:text-gray-400">
            <tr>
                <th scope="col" class="px-6 py-3 w-52 md:w-60">{{ __('Company') }}</th>
                <th scope="col" class="hidden md:table-cell px-6 py-3 w-60">{{ __('Description') }}</th>
                <th scope="col" class="hidden md:table-cell px-6 py-3 text-left">{{ __('Industry') }}</th>
                <th scope="col" class="hidden md:table-cell px-6 py-3 text-left">{{ __('Segment') }}</th>
                <th scope="col" class="hidden md:table-cell px-6 py-3 text-left">{{ __('Location') }}</th>
                <th scope="col" class="hidden md:table-cell px-6 py-3 text-left">{{ __('Coverage') }}</th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            @forelse($suppliers as $i => $supplier)
                <tr class="border-b dark:bg-gray-800 dark:border-gray-700 {{ $i % 2 ? 'bg-white ' : 'bg-gray-50' }}"
                    wire:key="{{ $supplier->id }}">
                    <td class="px-1 md:px-6 py-4 mr-5 font-medium text-gray-900 whitespace-nowrap dark:text-white truncate capitalize"
                        title="{{ $supplier->name }}">
                        <a href="{{ route('company.show', $supplier->id) }}"
                           class="inline-flex items-center justify-center p-2 md:p-5 font-medium text-gray-500 rounded-lg bg-transparent hover:text-gray-900 hover:bg-gray-100 dark:text-gray-400 dark:bg-gray-800 dark:hover:bg-gray-700 dark:hover:text-white">
                            @if($supplier->logo)
                                <img src="{{ Storage::disk('s3')->url($supplier->logo)  }}" alt="logo" class="hidden md:block w-10 h-10 me-3"/>
                            @endif
                            <span class="w-full">{{ $supplier->name }}</span>
                        </a>
                    </td>
                    <td class="hidden md:table-cell px-6 py-4 ml-6 overflow-auto">{!! $supplier->description !!}</td>
                    <td class="hidden md:table-cell px-6 py-4 text-left">
                        @if($supplier->segments->count())
                            {{ $supplier->segments->first()->industry->name }}
                        @endif
                    </td>
                    <td class="hidden md:table-cell px-6 py-4 text-left">
                        <ul class="list-disc">
                            @foreach($supplier->segments as $segment)
                                <li>{{ $segment->name }}</li>
                            @endforeach
                        </ul>
                    </td>
                    <td class="hidden md:table-cell px-6 py-4 text-left">
                        <ul class="list-disc text-left">
                            @foreach($supplier->locations as $city)
                                <li>{{ $city->getNameWithCountry() }}</li>
                            @endforeach
                        </ul>
                    </td>
                    <td class="hidden md:table-cell px-6 py-4 text-left">
                        <ul class="list-disc text-left">
                            @foreach($supplier->coverages as $coverage)
                                @if($coverage->coverage_type == \App\Models\City::class)
                                    <li>{{ $coverage->coverageable->getNameWithCountry() }}</li>
                                @else
                                    <li>{{ $coverage->coverageable->name }}</li>
                                @endif
                            @endforeach
                        </ul>
                    </td>
                    <td class="items-center mr-2">
                        <livewire:company-rating :company="$supplier" wire:key="{{ $supplier->id }}"/>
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
            {{ $suppliers->links() }}
        </div>
    </div>
    <div wire:loading>
        <div class="w-full h-full fixed top-0 left-0 bg-black opacity-50 z-50">
            <div class="flex justify-center items-center mt-[50vh]">
                <svg aria-hidden="true"
                     class="inline w-8 h-8 text-gray-200 animate-spin dark:text-gray-600 fill-blue-600"
                     viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z"
                        fill="currentColor"/>
                    <path
                        d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z"
                        fill="currentFill"/>
                </svg>
            </div>
        </div>
    </div>
</div>
