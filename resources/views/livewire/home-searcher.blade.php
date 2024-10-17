<div>
    <form class="flex-1 w-96 group" autocomplete="off" x-data="{ inputSearch: '' }"
          x-on:submit.prevent="
          let notificationText = (inputSearch == '') ? '{{ __('Write something') }}...' : '{{ __('Select an option') }}';
          $dispatch('notify', { content: notificationText, type: 'info' })">
        <label for="default-search"
               class="mb-2 text-sm font-medium text-gray-900 sr-only">Search</label>
        <div class="relative group">
            <div class="absolute inset-y-0 left-0 flex items-center pl-5 pointer-events-none">
                <flux:icon.magnifying-glass />
            </div>
            <input type="search" id="default-search" wire:model="inputSearch" wire:keydown.debounce="search"
                   @search="$wire.search" x-model="inputSearch"
                   class="block w-full h-14 dark:bg-white/10 p-2.5 pl-16 text-base text-gray-900 border border-gray-300 rounded-full shadow-md focus: strong focus:shadow-none focus:border-[#336699] group-hover:border-[#336699] transition-colors duration-300 placeholder:text-sm"
                   placeholder="{{ __('Search companies by keyword') }}...">
            <div
                class="relative rounded-md focus-within:ring-indigo-500 focus:ring-indigo-500 shadow-sm">
                <div
                    class="absolute left-0 max-w-md w-full max-h-60 mt-1 z-10 origin-top-right overflow-auto bg-white rounded-md shadow-md outline-none">
                    <ul class="divide-y divide-gray-100">
                        @foreach($suggestions as $suggestion)
                            <li wire:click.prevent="setSuggestion({{ $suggestion->id }}, '{{ $suggestion->type }}')"
                                class="flex items-center cursor-pointer justify-between gap-2 w-full px-3 py-2 text-base text-[#336699] hover:bg-blue-50">
                                {{ $suggestion->name }}
                            </li>
                        @endforeach
                        @if(!empty($inputSearch))
                            <li class="flex items-center cursor-default justify-center gap-2 w-full px-3 py-2 text-sm bg-blue-600 text-white font-bold hover:bg-blue-500">
                                <a type="button" href="#"
                                   wire:click="clearSuggestions(); $dispatch('show-supplier-request-modal')"
                                   class="block flex items-center transition easy-in-out duration-100 py-1 text-sm">
                                    <div class="text-center">
                                        <p>{{ __('Can\'t find what you need?') }}</p>
                                        <p>{{ __('Try') }} <span
                                                class="underline font-bold">{{ __('Request a supplier') }}</span>
                                        </p>
                                    </div>
                                </a>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
    </form>
</div>
