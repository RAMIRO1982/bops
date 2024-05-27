<div>
    <div class="chat-list overflow-y-scroll">
        @foreach ($chats as $chat)
            <div class="flex items-center w-full hover:bg-gray-50 cursor-pointer" wire:click="selectChat({{ $chat->id }})">
                <div class="p-3">
                    <img src="{{ $chat->getRecipient()->profile_photo_url }}" alt=""
                         class="rounded-full w-10 border border-[#7F9CF5]">
                </div>
                <div class="flex justify-between w-[80%]">
                    <div class="flex flex-col">
                        <h3 class="text-md text-gray-700 font-sans font-normal">{{ $chat->getRecipient()->name }}</h3>
                        @if($chat->messages->last())
                            <p class="text-md text-gray-500 font-sans font-normal flex items-center">
                                <svg viewBox="0 0 18 18" width="18" height="18" class="">
                                    <path fill="#7BCCEE"
                                          d="m17.394 5.035-.57-.444a.434.434 0 0 0-.609.076l-6.39 8.198a.38.38 0 0 1-.577.039l-.427-.388a.381.381 0 0 0-.578.038l-.451.576a.497.497 0 0 0 .043.645l1.575 1.51a.38.38 0 0 0 .577-.039l7.483-9.602a.436.436 0 0 0-.076-.609zm-4.892 0-.57-.444a.434.434 0 0 0-.609.076l-6.39 8.198a.38.38 0 0 1-.577.039l-2.614-2.556a.435.435 0 0 0-.614.007l-.505.516a.435.435 0 0 0 .007.614l3.887 3.8a.38.38 0 0 0 .577-.039l7.483-9.602a.435.435 0 0 0-.075-.609z"></path>
                                </svg>
                                <span class="inline-block">{{ Str::substr($chat->messages->last()->message, 0, 20).'...' }}</span>
                            </p>
                        @endif
                    </div>
                    @if($chat->messages->last())
                        <div class="last-chat">
                            <p class="text-xs font-sans text-gray-500 font-light">{{ $chat->messages->last()->created_at->diffForHumans() }}</p>
                        </div>
                    @endif
                </div>
            </div>
            <hr class="w-[85%] float-right">
        @endforeach
    </div>
</div>
