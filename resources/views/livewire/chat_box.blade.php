<div class="h-full">
    @if(isset($chat))
        @php $recipient = $chat->getRecipient() @endphp
        <div class="right-upper bg-[#F0F2F5] flex justify-between items-center px-4 py-[0.60rem]">
            <div class="flex items-center w-full cursor-pointer">
                <div class="flex justify-between items-center space-x-4">
                    <img src="{{ $recipient->profile_photo_url }}"
                         alt="{{ $recipient->full_name }}" class="rounded-full w-11 border border-[#7F9CF5]">
                    <div class='flex flex-col justify-start'>
                        <h2 class="font-bold text-sm md:text-base text-gray-800 float-left">
                            {{ $recipient->full_name }}
                        </h2>
                        <p class="text-xs text-gray-500">
                            @if(isset($recipient->position))
                                <span class="inline-block">{{ $recipient->position->name }}&nbsp;|&nbsp;</span>
                            @endif
                            @if(isset($recipient->department))
                                <span class="hidden md:inline-block">{{ $recipient->department->name }}&nbsp;|&nbsp;</span>
                            @endif
                            <span>{{ $recipient->company->name }}</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <div class="right-middle chat-messages scroll-smooth" x-data="{}"
            x-init="@if($autoScroll) $nextTick(() => { if($refs.lastMessage !== undefined) { $refs.lastMessage.scrollIntoView() } }) @endif"
            @chat-scroll-to-top.window="$nextTick(() => { if($refs.firstMessage !== undefined) { $refs.firstMessage.scrollIntoView() } })"
            @chat-scroll-to-bottom.window="$nextTick(() => { if($refs.lastMessage !== undefined) { $refs.lastMessage.scrollIntoView() } })"
        >
            <div class="flex flex-col items-start space-y-2 p-4" wire:poll.visible>
                @if(isset($this->chatMessageId) || $messages->hasMorePages())
                    <div
                        class="flex flex-row items-center bg-white hover:bg-blue-50 px-2 py-1 rounded-lg cursor-pointer"
                        wire:click="loadMore">
                        <svg fill="#1E3A8A" class="w-3" id="Layer_1"
                             xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                             viewBox="0 0 511.801 511.801" xml:space="preserve" stroke="#1E3A8A"
                             stroke-width="51.180099999999996"><g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <g>
                                    <g>
                                        <g>
                                            <path
                                                d="M263.535,248.453c-4.16-4.16-10.88-4.16-15.04,0L3.054,493.787c-4.053,4.267-3.947,10.987,0.213,15.04 c4.16,3.947,10.667,3.947,14.827,0l237.867-237.76l237.76,237.76c4.267,4.053,10.987,3.947,15.04-0.213 c3.947-4.16,3.947-10.667,0-14.827L263.535,248.453z"></path>
                                            <path
                                                d="M18.201,263.493l237.76-237.76l237.76,237.76c4.267,4.053,10.987,3.947,15.04-0.213c3.947-4.16,3.947-10.667,0-14.827 L263.535,3.12c-4.16-4.16-10.88-4.16-15.04,0L3.054,248.453c-4.053,4.267-3.947,10.987,0.213,15.04 C7.534,267.547,14.041,267.547,18.201,263.493z"></path>
                                        </g>
                                    </g>
                                </g>
                            </g>
                        </svg>
                        <div class="mx-2 text-[#336699] text-xs">{{ __('Add more messages') }}</div>
                    </div>
                @endif

                @php $sortedMessages = $messages->sortBy('created_at')->values(); @endphp

                @foreach($sortedMessages as $index => $message)
                    @if(!isset($sortedMessages[$index-1]) || !$message->created_at->isSameDay($sortedMessages[$index-1]->created_at))
                        <div class="mx-auto bg-white px-3 py-1 rounded-lg mx-2 text-[#336699] text-sm">{{ $message->created_at->format('d/m/Y') }}</div>
                    @endif
                    @if($message->user_id !== auth()->id() && !isset($message->read_at))
                        @php $message->update(['read_at' => now()]) @endphp
                    @endif
                    <div @class(['w-full flex mt-2 mb-2', 'justify-end' => $message->user_id === auth()->id(),  'justify-start' => $message->user_id !== auth()->id() ])>
                        <div class="flex items-center">
                            <div @if($index === count($messages) - 1) x-ref="lastMessage" @endif @if(isset($chatMessageId) &&  $chatMessageId == $message->id) x-ref="firstMessage" @endif
                                @class(['px-2 py-1.5 rounded-lg shadow-sm text-[#336699] rounded-lg text-sm', 'bg-[#D9FDD3]' => $message->user_id === auth()->id(), 'bg-white' => $message->user_id !== auth()->id()])>
                                {{ $message->message }}
                                <div class="text-xs text-[#336699] text-right">{{ $message->created_at->format('H:i') }}</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        <div
            class="right-bottom w-full top-full sticky flex justify-between items-center px-4 py-4 space-x-2 bg-[#F0F2F5]">
            <x-input wire:model="newMessage" wire:keydown.enter="sendMessage" placeholder="{{ __('Type a message') }}..."
                     class="w-full"></x-input>
        </div>
    @else
        <div class="flex justify-center items-center h-full">
            <div class="text-2xl bg-white text-[#336699] rounded-lg px-5 py-3">{{ __('Select a chat to start talking') }}...</div>
        </div>
    @endif
</div>
