<div>
    <div class="chat-list overflow-y-scroll border-b-2 border-gray-300 bg-white" wire:poll.visible>
        @foreach ($chats as $chat)
            @php
                $lastMessage = $chat->messages->last();
                $hasNewMessages = $lastMessage->user_id != auth()->id() && $chat->messages->where('read_at', null)->count() > 0;
            @endphp

            @if($chat->getRecipient() != null)
                <div class="flex justify-start hover:bg-blue-50 cursor-pointer w-full"
                     x-on:click="loading= true; $dispatch('select-chat', { id: {{ $chat->id }} })">
                    <img src="{{ $chat->getRecipient()->profile_photo_url }}" alt=""
                         class="ml-4 mr-2 mt-4 rounded-full w-10 h-10 border border-[#7F9CF5]">
                    <div class="flex justify-start border-b border-gray-200 w-full py-2">
                        <div class="flex flex-col w-full" wire:poll.visible>
                            <div class="flex justify-between items-center w-full mt-1">
                                <h3 class="text-md text-gray-700 font-sans font-normal">
                                    <p @class(['font-extrabold' => $hasNewMessages])>{{ $chat->getRecipient()->name }}</p>
                                    <p @class(['text-xs text-gray-500', 'font-extrabold !text-black' => $hasNewMessages ])>
                                        @if(isset($chat->getRecipient()->position))
                                            <span>{{ $chat->getRecipient()->position->name }}</span>
                                        @endif
                                        <span>{{ __('from') }} {{ $chat->getRecipient()->company->name }}</span>
                                    </p>
                                </h3>
                                @if($lastMessage)
                                    <p @class(['text-xs font-sans text-[#336699] font-light mr-2', '!font-extrabold !text-green-500' => $hasNewMessages])>
                                        {{ $lastMessage->created_at->diffForHumans() }}
                                    </p>
                                @endif
                            </div>

                            @if($lastMessage)
                                <div class="flex flex-row justify-start w-full text-md text-gray-500 font-sans font-normal items-center mt-1">
                                    @if($lastMessage->user_id == auth()->id())
                                        <div class="w-6">
                                            @if(isset($lastMessage->read_at))
                                                <svg viewBox="0 0 18 18" class="w-5 h-5">
                                                    <path fill="#7BCCEE"
                                                          d="m17.394 5.035-.57-.444a.434.434 0 0 0-.609.076l-6.39 8.198a.38.38 0 0 1-.577.039l-.427-.388a.381.381 0 0 0-.578.038l-.451.576a.497.497 0 0 0 .043.645l1.575 1.51a.38.38 0 0 0 .577-.039l7.483-9.602a.436.436 0 0 0-.076-.609zm-4.892 0-.57-.444a.434.434 0 0 0-.609.076l-6.39 8.198a.38.38 0 0 1-.577.039l-2.614-2.556a.435.435 0 0 0-.614.007l-.505.516a.435.435 0 0 0 .007.614l3.887 3.8a.38.38 0 0 0 .577-.039l7.483-9.602a.435.435 0 0 0-.075-.609z"></path>
                                                </svg>
                                            @else
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none">
                                                    <path d="M4 12.6111L8.92308 17.5L20 6.5" class="stroke-2" stroke="#8696A0" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            @endif
                                        </div>
                                    @elseif($chat->messages->where('read_at', null)->count() > 0)
                                        <div class="w-6">
                                            <div class="h-4 w-4 rounded-full ring-2 ring-green-500 bg-green-500">
                                                <div class="text-center w-4 text-white text-xs font-bold">{{ $chat->messages->where('read_at', null)->count() }}</div>
                                            </div>
                                        </div>
                                    @endif
                                    <div @class(['mr-3 text-[#336699] text-sm', 'font-extrabold' => $hasNewMessages])>
                                        {{ Str::limit($lastMessage->message, 150, '...') }}
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endif
        @endforeach
    </div>
</div>
