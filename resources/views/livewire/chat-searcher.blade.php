<div>
    <form class="flex-1 px-4 py-2 group bg-white" autocomplete="off" x-data="{}">
        <label for="default-search"
               class="mb-2 text-sm font-medium text-gray-900 sr-only">Search</label>
        <div class="relative group">
            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                <svg class="w-4 h-4 text-gray-500 group-hover:text-cyan-600 transition-colors duration-300" aria-hidden="true"
                     xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                          stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                </svg>
            </div>
            <input type="search" id="default-search" wire:model="inputSearch" wire:keydown.debounce="search" @search="$wire.search"
                   class="block w-full p-2 md:p-2.5 pl-8 md:pl-10 text-sm text-gray-900 border border-gray-300 rounded-full bg-gray-50 focus:ring-cyan-600 focus:border-cyan-600 group-hover:border-cyan-600 transition-colors duration-300"
                   placeholder="{{ __('Search') }}...">
            <div
                class="relative rounded-md focus-within:ring-indigo-500 focus:ring-indigo-500 shadow-sm">
                <div
                    class="absolute left-0 w-full max-h-60 mt-2 z-10 origin-top-right overflow-auto bg-white rounded-md shadow-md outline-none">
                    <ul class="divide-y divide-gray-300">
                        @foreach($messages as $message)
                            @if($message->chat->getRecipient() != null)
                                <li class="flex items-center cursor-default justify-between gap-2 w-full px-3 py-2 text-sm text-[#336699] hover:bg-blue-50"
                                    wire:click.prevent="setMessage({{ $message->id }})">
                                    <a href="#"
                                       class="flex flex-col transition easy-in-out duration-100 px-3 py-1 text-sm w-full">
                                        <div class="flex justify-between mb-1">
                                            <div class="font-bold">{{ $message->chat->getRecipient()->name }}</div>
                                            <div class="text-xs text-[#336699]">{{ $message->created_at->format('d/m/Y H:i') }}</div>
                                        </div>
                                        <div>{!! "<p>".str_ireplace($inputSearch, "<span class='bg-green-400 font-extrabold'>".$inputSearch."</span>", $message->message)."</p>" !!}</div>
                                    </a>
                                </li>
                            @endif
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </form>
</div>
