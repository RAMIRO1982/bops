<div>
    <form class="flex-1 w-52 mt-5 ml-3" autocomplete="off" x-data>
        <label for="default-search"
               class="mb-2 text-sm font-medium text-gray-900 sr-only dark:text-white">Search</label>
        <div class="relative">
            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true"
                     xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                          stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                </svg>
            </div>
            <input type="text" id="default-search" wire:model="inputSearch" wire:keydown="search"
                   class="block w-full p-3 pl-10 text-sm text-gray-900 border border-gray-300 rounded-full bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                   placeholder="Search any company">
            <div class="absolute z-50 bg-gray-500 text-xs rounded w-64 mt-2">
                <ul class="max-h-96 overflow-y-auto">
                    {{--                    <ul class="max-h-96 overflow-y-auto" x-on:click.away="$wire.clearSuggestions()">--}}
                    @foreach($suggestions as $suggestion)
                        <li class="border-b border-gray-700">
                            <a href="#"
                               wire:click.prevent="setSuggestion({{ $suggestion->id }}, '{{ $suggestion->type }}')"
                               class="block hover:bg-gray-700 flex items-center transition easy-in-out duration-100 px-3 py-1 text-white">{{ $suggestion->name }}</a>
                        </li>
                    @endforeach
                    @if(!empty($inputSearch))
                        <li class="border-b border-gray-700">
                            <a type="button" href="@auth # @else {{ route('login') }} @endauth"
                               data-te-toggle="modal"
                               data-te-target="#createSupplierRequestModal"
                               class="request-supplier-option block bg-blue-600 hover:bg-blue-500 flex items-center
                            transition easy-in-out duration-100 px-3 py-1 text-white supplier-option text-center
                            text-[14px] cursor-pointer">
                                <div>Can't find what you need? Try <span class="underline font-bold">Request
                                        Suppliers</span>
                                </div>
                            </a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </form>
</div>
