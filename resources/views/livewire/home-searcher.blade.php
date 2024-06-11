<div>
    <form class="flex-1 w-44 md:w-52 lg:w-52 mt-6 md:mt-5 ml-1 md:ml-2 lg:ml-3 group" autocomplete="off" x-data="{}">
        <label for="default-search"
               class="mb-2 text-sm font-medium text-gray-900 sr-only">Search</label>
        <div class="relative group">
            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                <svg class="w-4 h-4 text-gray-500 group-hover:text-blue-900 transition-colors duration-300" aria-hidden="true"
                     xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                          stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                </svg>
            </div>
            <input type="search" id="default-search" wire:model="inputSearch" wire:keydown.debounce="search" @search="$wire.search"
                   class="block w-full p-2 md:p-2.5 pl-8 md:pl-10 text-sm text-gray-900 border border-gray-300 rounded-full bg-gray-50 focus:ring-blue-800 focus:border-blue-800 group-hover:border-blue-800 transition-colors duration-300"
                   placeholder="{{ __('Search companies') }}...">
            <div
                class="relative rounded-md focus-within:ring-indigo-500 focus:ring-indigo-500 shadow-sm">
                <div
                    class="absolute left-0 max-w-xs w-full max-h-60 mt-1 z-10 origin-top-right overflow-auto bg-white rounded-md shadow-md outline-none">
                    <ul class="divide-y divide-gray-100">
                        @foreach($suggestions as $suggestion)
                            <li class="flex items-center cursor-default justify-between gap-2 w-full px-3 py-2 text-sm text-gray-600 hover:bg-gray-200 hover:text-gray-900">
                                <a href="#"
                                   wire:click.prevent="setSuggestion({{ $suggestion->id }}, '{{ $suggestion->type }}')"
                                   class="block flex items-center transition easy-in-out duration-100 px-3 py-1 text-sm">{{ $suggestion->name }}</a>
                            </li>
                        @endforeach
                        @if(!empty($inputSearch))
                            <li class="flex items-center cursor-default justify-center gap-2 w-full px-3 py-2 text-sm bg-sky-500 text-white font-bold hover:bg-sky-600 hover:text-white">
                                @auth
                                    <a type="button" href="#"
                                       wire:click="clearSuggestions(); $dispatch('show-supplier-request-modal')"
                                       class="block flex items-center transition easy-in-out duration-100 px-3 py-1 text-xs">
                                        <div class="text-center">
                                            <p>{{ __('Can\'t find what you need?') }}</p>
                                            <p>{{ __('Try') }} <span
                                                    class="underline font-bold">{{ __('Request a supplier') }}</span>
                                            </p>
                                        </div>
                                    </a>
                                @else
                                    <x-not-logged-in-modal>
                                        <x-slot:button>
                                            <button type="button"
                                                    class="block flex items-center transition easy-in-out duration-100 px-3 py-1 text-xs">
                                                <div>
                                                    <p>{{ __('Can\'t find what you need?') }}</p>
                                                    <p>{{ __('Try') }} <span
                                                            class="underline font-bold">{{ __('Request a supplier') }}</span>
                                                    </p>
                                                </div>
                                            </button>
                                        </x-slot:button>
                                        <x-slot:message>{{ __('To request a supplier on the platform you must be registered') }}</x-slot:message>
                                    </x-not-logged-in-modal>
                                @endauth
                            </li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
    </form>
</div>
