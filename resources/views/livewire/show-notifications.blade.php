<div>
    <x-dialog-modal wire:model.live="showModal" max-width="4xl">
        <x-slot name="title">
            <div class="flex items-center justify-between">
                <p class="uppercase">{{ __('Notifications') }}</p>
                <x-icons.bell height="7" />
            </div>
        </x-slot>
        <x-slot name="content">
            <table class="w-full text-sm text-left text-[#336699] mb-5">
                <tbody class="divide-y">
                @forelse($notifications as $notification)
                    <tr x-data class="flex items-center bg-white text-center hover:bg-blue-50 cursor-pointer">
                        @if($notification->type == \App\Notifications\SentSupplierRequest::class)
                            @if(auth()->user()->isBuyer())
                                @php $link = route('buyer-communities.index').'?request_numbers[0]='.$notification->data['supplier_request_id'] @endphp
                            @else
                                @php $link = route('seller-opportunities.index').'?request_numbers[0]='.$notification->data['supplier_request_id'] @endphp
                            @endif
                        @elseif($notification->type == \App\Notifications\SentRequestSuggestion::class)
                            @php $link = route('supplier-requests.index').'?request_numbers[0]='.$notification->data['supplier_request_id'].'&request_suggestion_id='.$notification->data['request_suggestion_id'] @endphp
                        @endif
                        <td @click="window.location='{{$link}}'" class="text-left pt-2 pb-1 w-4/12 truncate">
                            <p class="">{{ $notification->data['user'] }}</p>
                            <p class="text-wrap">{{ $notification->data['company'] }}</p>
                        </td>
                        <td @click="window.location='{{$link}}'" class="text-left pl-3 w-6/12 pt-2 pb-1">
                            @if($notification->type == \App\Notifications\SentSupplierRequest::class)
                                <p class="ml-2">🚀 {{ __("New supplier request in your category!") }}</p>
                            @elseif($notification->type == \App\Notifications\SentRequestSuggestion::class)
                                <p class="ml-2">🎯 {{ __("New recommendation! Check out a supplier suggestion for your search") }}</p>
                            @endif
                        </td>
                        <td @click="window.location='{{$link}}'"
                            class="text-center w-2/12 hidden md:table-cell">{{ $notification->created_at->diffForHumans() }}</td>
                        <td class="pl-3 w-1/12"
                            wire:click="delete('{{$notification->id}}')"
                            wire:confirm="Are you sure you want to delete this notification?">
                            <div class="cursor-pointer p-1 rounded-lg hover:bg-red-200 w-fit">
                                <x-icons.garbage />
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr class="bg-white border-b text-center space-x-2">
                        <td colspan="5" class="text-center">{{ __('No Notifications') }}</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
            {{ $notifications->links() }}
        </x-slot>
        <x-slot name="footer">
            <x-secondary-button x-on:click="show = false">
                {{ __('Close') }}
            </x-secondary-button>
        </x-slot>
    </x-dialog-modal>
</div>
