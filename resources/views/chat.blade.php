<x-app-layout>
    <div
        class="relative xs:flex sm:flex xs:overflow-x-scroll md:flex md:overflow-x-auto md:justify-start sm:justify-center min-h-fit bg-dots-darker bg-center selection:text-white">
        <div class="flex flex-row w-9/12 mx-auto">
            <div class="left bg-[#F0F2F5] w-2/5 my-0.5 border-l border-gray-200 shadow-lg">
                <div class="flex flex-row items-center px-4 pt-2 bg-white">
                    <div class="flex justify-center items-center w-11">
                        <img class="rounded-full border border-[#7F9CF5]" src="{{ auth()->user()->profile_photo_url }}" alt="profile">
                    </div>
                    <div class="font-bold ml-2 capitalize text-[#336699]">{{ __('Received messages') }}</div>
                </div>
                <livewire:chat-searcher />
                <hr class="h-[0.01px] bg-slate-100">
                <livewire:chat-list />
            </div>
            <div class="right bg-[#F0EBE4] w-3/5 border-r border-gray-200">
                <livewire:chat-box :chat_id="isset($chat) ? $chat->id : null" />
            </div>
        </div>
    </div>
</x-app-layout>
