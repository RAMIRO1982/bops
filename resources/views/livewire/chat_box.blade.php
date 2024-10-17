<div class="flex flex-col h-full divide-y">
    @if(isset($this->chat))
        @php $recipient = $this->chat->getRecipient() @endphp
        <div class="bg-gray-100 dark:bg-white/10 px-4 py-3">
            <div class="flex flex-row items-center justify-start space-x-2">
                <x-icons.arrow-left class="block md:hidden !stroke-2 !size-5 cursor-pointer"
                                    x-on:click="showChatList = true" />
                <x-user-post-signature :user="$recipient" :email="false"/>
            </div>
        </div>
        <div class="chat-messages scroll-smooth" x-data
             x-init="@if($autoScroll) $nextTick(() => { if($refs.lastMessage !== undefined) { $refs.lastMessage.scrollIntoView() } }) @endif"
             @chat-scroll-to-top.window="$nextTick(() => { if($refs.firstMessage !== undefined) { $refs.firstMessage.scrollIntoView() } })"
             @chat-scroll-to-bottom.window="$nextTick(() => { if($refs.lastMessage !== undefined) { $refs.lastMessage.scrollIntoView() } })"
        >
            <div class="flex flex-col items-start space-y-2 p-4">
                @if(isset($this->chatMessageId) || $messages->hasMorePages())
                    <div
                        class="flex flex-row items-center bg-white hover:bg-blue-50 px-2 py-1 rounded-lg cursor-pointer"
                        wire:click="loadMore">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 18.75 7.5-7.5 7.5 7.5" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 7.5-7.5 7.5 7.5" />
                        </svg>

                        <div class="mx-2 text-[#336699] text-xs">{{ __('Add more messages') }}</div>
                    </div>
                @endif

                @php $sortedMessages = $messages->sortBy('created_at')->values(); @endphp

                @foreach($sortedMessages as $index => $message)
                    @if(!isset($sortedMessages[$index-1]) || !$message->created_at->isSameDay($sortedMessages[$index-1]->created_at))
                        <div
                            class="mx-auto bg-white px-3 py-1 rounded-lg mx-2 text-[#336699] text-sm">{{ $message->created_at->format('d/m/Y') }}</div>
                    @endif
                    @if($message->user_id !== auth()->id() && !isset($message->read_at))
                        @php $message->update(['read_at' => now()]) @endphp
                    @endif
                    <div @class(['w-full flex mt-2 mb-2', 'justify-end' => $message->user_id === auth()->id(),  'justify-start' => $message->user_id !== auth()->id() ])>
                        <div class="flex items-center">
                            <div @if($index === count($messages) - 1) x-ref="lastMessage"
                                 @endif @if(isset($chatMessageId) &&  $chatMessageId == $message->id) x-ref="firstMessage" @endif
                                @class(['px-2 py-1.5 rounded-lg shadow-sm text-[#336699] rounded-lg text-sm', 'bg-[#D9FDD3]' => $message->user_id === auth()->id(), 'bg-white' => $message->user_id !== auth()->id()])>
                                {{ $message->message }}
                                <div
                                    class="text-xs text-[#336699] text-right">{{ $message->created_at->format('H:i') }}</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="flex flex-row items-center justify-center space-x-2 w-full p-4 bg-gray-100 dark:bg-white/10">
            <flux:input wire:model="newMessage" wire:keydown.enter="sendMessage"
                        placeholder="{{ __('Type a message') }}..."/>
            <flux:button variant="primary" icon="paper-airplane" icon-variant="outline" class="text-[#336699]" wire:click="sendMessage"/>
        </div>
    @else
        <div class="hidden md:flex justify-center items-center h-full">
            <flux:heading size="lg" class="bg-white dark:bg-white/10 rounded-lg px-5 py-3">
                {{ __('Select a chat to start talking') }}...
            </flux:heading>
        </div>
    @endif
</div>
