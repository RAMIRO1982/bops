<x-app-layout>
    <div
        class="relative xs:flex sm:flex md:flex md:overflow-x-auto md:justify-start sm:justify-center min-h-fit bg-center selection:text-white">
        <div class="flex flex-row w-full md:w-9/12 mx-auto border-0 md:border shadow-lg divide-x chat-full"
             x-data="{ showChatList: true }" x-cloak>
            <div class="left w-full md:w-2/5 divide-y md:block" :class="showChatList ? 'block' : 'hidden'">
                <div class="flex flex-col mx-4 my-3 space-y-2">
                    <div class="flex flex-row items-center justify-start space-x-2">
                        <img class="w-11 rounded-full border border-[#7F9CF5]" src="{{ auth()->user()->profile_photo_url }}"
                             alt="{{ auth()->user()->full_name }}">
                        <div class="font-bold capitalize text-[#336699]">{{ __('Received messages') }}</div>
                    </div>
                    <livewire:chat-searcher />
                </div>

                <livewire:chat-list />
            </div>
            <div class="right bg-[#F0EBE4] w-full md:w-3/5 md:block" :class="showChatList ? 'hidden' : 'block'">
                <livewire:chat-box :chat_id="isset($chat) ? $chat->id : null" />
            </div>
        </div>
    </div>
</x-app-layout>
