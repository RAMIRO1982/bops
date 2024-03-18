<div>
    <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
        <table class="w-full text-sm text-center text-gray-500 dark:text-gray-400 table-fixed">
            <thead
                class="text-xs text-gray-700 uppercase bg-gray-300 dark:bg-gray-700 dark:text-gray-400">
            <tr>
                <th scope="col" class="px-6 py-3 w-60">
                    Nombre Comercial
                </th>
                <th scope="col" class="px-6 py-3 w-60">
                    Descripción
                </th>
                <th scope="col" class="px-6 py-3 text-left">
                    Industría
                </th>
                <th scope="col" class="px-6 py-3 text-left">
                    Segmento
                </th>
                <th scope="col" class="px-6 py-3 text-left">
                    Ubicaciones
                </th>
                <th scope="col" class="px-6 py-3 text-left">
                    Cobertura
                </th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            @forelse($suppliers as $i => $supplier)
                <tr class="border-b dark:bg-gray-800 dark:border-gray-700 {{ $i % 2 ? 'bg-white ' : 'bg-gray-50' }}"
                    wire:key="{{ $supplier->id }}">
                    <td class="px-6 py-4 mr-5 font-medium text-gray-900 whitespace-nowrap dark:text-white truncate capitalize"
                        title="{{ $supplier->name }}">
                        <a href="{{ route('company.show', $supplier->id) }}"
                           class="inline-flex items-center justify-center p-5 text-base font-medium text-gray-500 rounded-lg bg-transparent hover:text-gray-900 hover:bg-gray-100 dark:text-gray-400 dark:bg-gray-800 dark:hover:bg-gray-700 dark:hover:text-white">
                            @if($supplier->logo)
                                <img src="{{ Storage::disk('s3')->url($supplier->logo)  }}" alt="logo" class="w-10 h-10 me-3"/>
                            @endif
                            <span class="w-full">{{ $supplier->name }}</span>
                        </a>
                    </td>
                    <td class="px-6 py-4 ml-6 overflow-auto">{!! $supplier->description !!}</td>
                    <td class="px-6 py-4 text-left">
                        @if($supplier->segments->count())
                            {{ $supplier->segments->first()->industry->name }}
                        @endif
                    </td>
                    <td class="px-6 py-4 text-left">
                        <ul class="list-disc">
                            @foreach($supplier->segments as $segment)
                                <li>{{ $segment->name }}</li>
                            @endforeach
                        </ul>
                    </td>
                    <td class="px-6 py-4 text-left">
                        <ul class="list-disc text-left">
                            @foreach($supplier->locations as $city)
                                <li>{{ $city->getNameWithCountry() }}</li>
                            @endforeach
                        </ul>
                    </td>
                    <td class="px-6 py-4 text-left">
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
                    <td class="items-center">
                        <livewire:company-rating :company="$supplier" wire:key="{{ $supplier->id }}"/>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-4 text-center">No hay resultados</td>
                </tr>
            @endforelse
            </tbody>
        </table>
        <div class="px-6 py-5">
            {{ $suppliers->links() }}
        </div>
    </div>
</div>
