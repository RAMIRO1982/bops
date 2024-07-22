<div class="mb-4">
    <div class="flex">
        <div class="relative overflow-x-auto shadow-xl rounded-lg">
            <table class="w-full text-xs md:text-sm text-center text-gray-500 table-fixed">
                <thead
                    class="text-xs uppercase bg-[#336699] text-white">
                <tr>
                    <th scope="col" class="px-6 py-3 w-52 md:w-60">{{ __('Company') }}</th>
                    <th scope="col" class="hidden lg:table-cell px-6 py-3 w-60">{{ __('Description') }}</th>
                    <th scope="col" class="hidden md:table-cell px-6 py-3">{{ __('Industry') }}</th>
                    <th scope="col" class="hidden md:table-cell px-6 py-3 text-left">{{ __('Segment') }}</th>
                    <th scope="col" class="hidden lg:table-cell px-6 py-3 text-left">{{ __('Location') }}</th>
                    <th scope="col" class="hidden lg:table-cell px-6 py-3 text-left">{{ __('Coverage') }}</th>
                    <th scope="col" class="w-full md:w-fit"></th>
                </tr>
                </thead>
                <tbody>
                @forelse($suppliers as $i => $supplier)
                    <tr class="border-b border-gray-200 text-[#336699] hover:bg-gray-50" wire:key="{{ $supplier->id }}">
                        <td class="px-1 py-1 md:px2 md:py-4 mr-5 font-medium capitalize">
                            <div class="flex flex-col justify-center items-center">
                                <a href="{{ route('company.show', $supplier) }}" x-on:click="loading = true"
                                   class="inline-flex items-center justify-center px-4 py-2 font-medium rounded-lg bg-transparent hover:bg-blue-100 transition-colors duration-300">
                                    @if($supplier->logo)
                                        <img src="{{ Storage::disk('s3')->url($supplier->logo)  }}" alt="logo"
                                             class="hidden lg:block h-8"/>
                                    @endif
                                    <span class="max-w-52 w-fit text-pretty" x-tooltip='{{ $supplier->name }}'>{{ $supplier->name }}</span>
                                </a>
                                @if(auth()->check() && auth()->user()->company_id !== $supplier->id)
                                    <x-button class="bg-[#f8d525] hover:!bg-yellow-500 !text-gray-800 !px-2 !py-1 mt-1.5 contact-company-button space-x-1"
                                              @click="loading = true; $dispatch('show-contact-company', {id: {{ $supplier->id }} })">
                                        <x-icons.chat width="4" textColor="gray-800"/>
                                        <div>{{ __('Contact') }}</div>
                                    </x-button>
                                @endif
                            </div>
                        </td>
                        <td class="hidden lg:table-cell px-6 py-4 ml-6 overflow-auto">{!! $supplier->description !!}</td>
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
                        <td class="hidden lg:table-cell px-6 py-4 text-left">
                            <ul class="list-disc text-left">
                                @foreach($supplier->locations as $city)
                                    <li>{{ $city->getNameWithCountry() }}</li>
                                @endforeach
                            </ul>
                        </td>
                        <td class="hidden lg:table-cell px-6 py-4 text-left">
                            <ul class="list-disc text-left">
                                @foreach($supplier->coverages as $coverage)
                                    <li>{{ $coverage->getCustomName() }}</li>
                                @endforeach
                            </ul>
                        </td>
                        <td class="px-3 py-3" x-data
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
                                @auth
                                    <x-button type="button"
                                              class="bg-sky-500 hover:bg-sky-600 text-white mt-2 !tracking-normal !capitalize !text-sm"
                                              x-data x-on:click="$dispatch('show-supplier-request-modal')">
                                        {{ __('Try to Request a supplier') }}
                                    </x-button>
                                @else
                                    <x-not-logged-in-modal>
                                        <x-slot:button>
                                            <x-button type="button"
                                                      class="bg-sky-500 hover:bg-sky-600 text-white mt-2 !tracking-normal !capitalize !text-sm">
                                                {{ __('Try to Request a supplier') }}
                                            </x-button>
                                        </x-slot:button>
                                        <x-slot:message>{{ __('To request a supplier on the platform you must be registered') }}</x-slot:message>
                                    </x-not-logged-in-modal>
                                @endauth
                            </div>
                        </td>
                        <td colspan="7" class="px-6 py-4 text-center font-bold table-cell md:hidden lg:table-cell">
                            <div class="uppercase text-[#336699]">{{ __('No results found.') }}</div>
                            <div>
                                @auth
                                    <x-button type="button" class="bg-[#f8d525] hover:!bg-yellow-500 !text-gray-800 mt-2 !text-sm !tracking-normal"
                                              x-data x-on:click="loading = true; $dispatch('show-supplier-request-modal')">
                                        {{ __('Try to Request a supplier') }}
                                    </x-button>
                                @else
                                    <x-not-logged-in-modal>
                                        <x-slot:button>
                                            <x-button type="button"
                                                      class="bg-[#f8d525] hover:!bg-yellow-500 !text-gray-800 mt-2 !text-sm !tracking-normal">
                                                {{ __('Try to Request a supplier') }}
                                            </x-button>
                                        </x-slot:button>
                                        <x-slot:message>{{ __('To request a supplier on the platform you must be registered') }}</x-slot:message>
                                    </x-not-logged-in-modal>
                                @endauth
                            </div>
                        </td>
                    </tr>
                @endforelse
                <livewire:contact-company :coverages="$coveragesCollection" lazy />
                <livewire:company-reviews lazy/>
                <livewire:rate-company lazy />
                </tbody>
            </table>
            <div class="bg-blue-50 px-6 py-5">
                {{ $suppliers->links() }}
            </div>
        </div>
        <div wire:loading>
            <x-loading-page/>
        </div>
    </div>
</div>
