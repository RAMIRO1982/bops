<div>
    <div class="flex flex-col items-start justify-start chat-list overflow-y-auto bg-white dark:bg-black divide-y border-b">
        @foreach ($chats as $chat)
            @php
                $lastMessage = $chat->messages->last();
                $recipient = $chat->getRecipient();
                $newMessagesCount = 0;
                if($lastMessage->user_id != auth()->id()) {
                    $newMessagesCount = $chat->messages->where('read_at', null)->where('user_id', $recipient->id)->count();
                }
            @endphp

            <div class="flex justify-start hover:bg-blue-50 cursor-pointer w-full px-4 py-3"
                 x-on:click="loading = true; $dispatch('select-chat', { id: {{ $chat->id }} }); showChatList = false">
                <div class="flex justify-start w-full">
                    <div class="flex flex-col w-full space-y-1">
                        <div class="flex flex-row justify-between items-start w-full">
                            <div class="flex items-center text-left">
                                <img src="{{ $recipient->profile_photo_url }}"
                                     alt="{{ $recipient->full_name }}" class="hidden md:block rounded-full mr-2 size-8 border border-[#7F9CF5]">
                                <div>
                                    <h2 class="font-bold text-sm md:text-base text-gray-800 dark:text-gray-400">
                                        {{ $recipient->full_name }}
                                    </h2>
                                    <p class="text-xs text-gray-500">{{ $recipient->company->name }}</p>
                                </div>
                            </div>
                            <p @class(['text-xs font-sans text-[#336699] font-light w-24 text-right', '!font-extrabold !text-green-500' => $newMessagesCount > 0])>
                                {{ $lastMessage->created_at->diffForHumans() }}
                            </p>
                        </div>

                        <div class="flex flex-row justify-start w-fit items-center space-x-1 ml-8">
                            @if($lastMessage->user_id == auth()->id())
                                <div class="w-6">
                                    @if(isset($lastMessage->read_at))
                                        <x-icons.doble-check class="!size-5 fill-[#7BCCEE]"/>
                                    @else
                                        <x-icons.check class="!size-5 !stroke-2 text-gray-500"/>
                                    @endif
                                </div>
                            @elseif($newMessagesCount > 0)
                                <div class="w-6">
                                    <div class="h-4 w-4 rounded-full ring-2 ring-green-500 bg-green-500">
                                        <div class="text-center w-4 text-white text-xs font-bold">{{ $newMessagesCount }}</div>
                                    </div>
                                </div>
                            @endif
                            <flux:subheading @class(['mr-3', 'font-extrabold' => $newMessagesCount > 0])>
                                {{ Str::limit($lastMessage->message, 150, '...') }}
                            </flux:subheading>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
