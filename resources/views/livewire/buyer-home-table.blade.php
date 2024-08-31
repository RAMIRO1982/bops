<div class="mb-4">
    <div class="flex">
        <div class="relative overflow-x-auto shadow-xl rounded-lg">
            <table class="w-full text-xs md:text-sm text-center text-gray-500 table-fixed">
                <thead
                    class="text-xs uppercase bg-[#336699] text-white">
                <tr>
                    <th scope="col" class="px-6 py-3 w-52 md:w-60">{{ __('Company') }}</th>
                    <th scope="col" class="hidden lg:table-cell pr-6 py-3 w-60">{{ __('Description') }}</th>
                    <th scope="col" class="hidden md:table-cell px-6 py-3">{{ __('Industry') }}</th>
                    <th scope="col" class="hidden md:table-cell px-6 py-3 text-left">{{ __('Segment') }}</th>
                    <th scope="col" class="hidden lg:table-cell px-6 py-3 text-left">{{ __('Location') }}</th>
                    <th scope="col" class="hidden lg:table-cell pl-6 py-3 text-left">{{ __('Coverage') }}</th>
                    <th scope="col" class="w-full md:w-fit"></th>
                </tr>
                </thead>
                <tbody>
                @forelse($suppliers as $i => $supplier)
                    <tr class="border-b border-gray-200 text-[#336699] hover:bg-gray-50" wire:key="{{ $supplier->id }}">
                        <td class="p-1 md:p-3 mr-5 font-medium">
                            <div class="flex flex-col justify-center items-center">
                                <a href="{{ route('company.show', $supplier) }}" x-on:click="loading = true"
                                   class="flex items-center justify-center px-4 py-2 font-medium rounded-lg bg-transparent hover:bg-blue-100 transition-colors duration-300"
                                >
                                    @if($supplier->logo)
                                        <img src="{{ Storage::disk('s3')->url($supplier->logo)  }}"
                                             alt="{{ $supplier->name }}"
                                             x-tooltip="{{ $supplier->name }}"
                                             class="max-h-40 max-w-40"/>
                                    @else
                                        <span class="flex text-base text-wrap justify-center">
                                            {{ $supplier->name }}
                                        </span>
                                    @endif
                                </a>
                                @if(auth()->check() && auth()->user()->company_id !== $supplier->id)
                                    <x-button class="hidden md:inline-flex bg-[#f8d525] hover:!bg-yellow-500 !text-gray-800 !px-2 !py-1 mt-0 contact-company-button space-x-1"
                                              @click="loading = true; $dispatch('show-contact-company', {id: {{ $supplier->id }} })">
                                        <x-icons.chat class="size-4 text-gray-800"/>
                                        <div>{{ __('Contact') }}</div>
                                    </x-button>
                                @endif
                            </div>
                        </td>
                        <td class="hidden lg:table-cell p-3 ml-6 overflow-auto text-left">
                                {!! Str::limit($supplier->description, 400) !!}
                                @if(strlen($supplier->description) > 400)
                                    <div x-on:click="document.location.href='{{ route('company.show', $supplier) }}'; loading = true"
                                         x-tooltip="{{ __('See more') }}"
                                         class="mx-auto w-fit px-2 rounded bg-blue-100 hover:bg-blue-300 cursor-pointer">
                                        <x-icons.more.horizontal />
                                    </div>
                                @endif
                        </td>
                        <td class="hidden md:table-cell p-3 text-center">
                            @if($supplier->segments->count())
                                {{ $supplier->segments->first()->industry->name }}
                            @endif
                        </td>
                        <td class="hidden md:table-cell px-6 py-4 text-left">
                            <ul class="list-disc mb-2">
                                @foreach($supplier->segments as $i => $segment)
                                    @php if ($i > 5) break; @endphp
                                    <li>{{ $segment->name }}</li>
                                @endforeach
                            </ul>
                            @if($supplier->segments->count() > 5)
                                <div x-on:click="document.location.href='{{ route('company.show', $supplier) }}'; loading = true"
                                    x-tooltip="{{ __('See more') }}"
                                    class="w-fit px-2 rounded bg-blue-100 hover:bg-blue-300 cursor-pointer">
                                    <x-icons.more.horizontal />
                                </div>
                            @endif
                        </td>
                        <td class="hidden lg:table-cell px-6 py-4 text-left">
                            <ul class="list-disc text-left mb-2">
                                @foreach($supplier->locations as $i => $city)
                                    @php if ($i > 5) break; @endphp
                                    <li>{{ $city->getNameWithCountry() }}</li>
                                @endforeach
                            </ul>
                            @if($supplier->locations->count() > 5)
                                <div x-on:click="document.location.href='{{ route('company.show', $supplier) }}'; loading = true"
                                     x-tooltip="{{ __('See more') }}"
                                     class="w-fit px-2 rounded bg-blue-100 hover:bg-blue-300 cursor-pointer">
                                    <x-icons.more.horizontal />
                                </div>
                            @endif
                        </td>
                        <td class="hidden lg:table-cell pl-6 py-4 text-left">
                            <ul class="list-disc text-left mb-2">
                                @foreach($supplier->coverages as $i => $coverage)
                                    @php if ($i > 5) break; @endphp
                                    <li>{{ $coverage->getCustomName() }}</li>
                                @endforeach
                            </ul>
                            @if($supplier->coverages->count() > 5)
                                <div x-on:click="document.location.href='{{ route('company.show', $supplier) }}'; loading = true"
                                     x-tooltip="{{ __('See more') }}"
                                     class="w-fit px-2 rounded bg-blue-100 hover:bg-blue-300 cursor-pointer">
                                    <x-icons.more.horizontal />
                                </div>
                            @endif
                        </td>
                        <td class="pr-3 py-3" x-data
                            x-on:click="loading = true; $dispatch('show-reviews', { companyId: {{ $supplier->id }} })">
                            <livewire:company-rating :company="$supplier" :rating="$supplier->getRating()"
                                                     :reviews="$supplier->reviews()->count()" :static="false"
                                                     :showUserRating="true" wire:key="{{ $supplier->id }}" lazy/>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-center font-bold hidden md:table-cell lg:hidden">
                            <div class="uppercase">{{ __('No results found.') }}</div>
                            <div>
                                <x-button type="button"
                                          class="bg-sky-500 hover:bg-sky-600 text-white mt-2 !tracking-normal !capitalize !text-sm"
                                          x-data x-on:click="$dispatch('show-supplier-request-modal')">
                                    <x-icons.user.plus class="stroke-gray-800"/>
                                    <div>{{ __('Try to Request a supplier') }}</div>
                                </x-button>
                            </div>
                        </td>
                        <td colspan="7" class="px-6 py-4 text-center font-bold table-cell md:hidden lg:table-cell">
                            <div class="uppercase text-[#336699]">{{ __('No results found.') }}</div>
                            <div>
                                <x-button type="button" class="flex flex-row space-x-1 bg-[#f8d525] hover:!bg-yellow-500 !text-gray-800 mt-2 !text-sm !tracking-normal"
                                          x-data x-on:click="loading = true; $dispatch('show-supplier-request-modal')">
                                    <x-icons.user.plus class="stroke-gray-800"/>
                                    <div class="text-xs md:text-base">{{ __('Post a Supplier Request') }}</div>
                                </x-button>
                            </div>
                        </td>
                    </tr>
                @endforelse
                <livewire:contact-company :coverages="$coveragesCollection" lazy />
                <livewire:company-reviews lazy/>
                <livewire:rate-company lazy />
                </tbody>
            </table>
            @if($suppliers->hasMorePages())
                <div x-data="" x-intersect="$wire.loadMore()"></div>
            @endif
        </div>
        <div wire:loading>
            <x-loading-page/>
        </div>
    </div>
</div>
