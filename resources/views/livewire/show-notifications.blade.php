<div>
    <flux:modal wire:model.self="showModal" variant="flyout" class="space-y-6">

        <div class="space-y-1">
            <flux:heading size="lg" class="!text-[#336699]">{{ __('Notifications') }}</flux:heading>
            <flux:separator />
        </div>

        <flux:table :paginate="$notifications">
            <flux:rows>
                @forelse ($notifications as $notification)
                    <flux:row :key="$notification->id">

                        @if(in_array($notification->type, [\App\Notifications\SupplierRequestSellerNotification::class, \App\Notifications\SentSupplierRequest::class]))
                            @if(auth()->user()->isBuyer())
                                @php $link = route('buyer-suggestion', $notification->data['supplier_request_id']) @endphp
                            @else
                                @php $link = route('seller-suggestion', $notification->data['supplier_request_id']) @endphp
                            @endif
                        @elseif($notification->type == \App\Notifications\SentRequestSuggestion::class)
                            @php $link = route('supplier-requests.show', $notification->data['supplier_request_id']).'?request_suggestion_id='.$notification->data['request_suggestion_id'] @endphp
                        @elseif($notification->type == \App\Notifications\BuyerPublicationResponse::class)
                            @php $link = route('buyer-communities.index').'?show_publication='.$notification->data['buyer_publication_id'] @endphp
                        @endif

                        <flux:cell>
                            <flux:heading>
                                <div>{{ $notification->data['user'] }}</div>
                                <flux:subheading class="!text-xs">{{ $notification->data['company'] }}</flux:subheading>
                            </flux:heading>
                        </flux:cell>

                        <flux:cell>
                            <flux:button variant="ghost" :href="$link">
                                @if(in_array($notification->type, [\App\Notifications\SupplierRequestSellerNotification::class, \App\Notifications\SentSupplierRequest::class]))
                                    <flux:subheading>🚀 {{ __("New supplier request in your category!") }}</flux:subheading>
                                @elseif($notification->type == \App\Notifications\SentRequestSuggestion::class)
                                    <flux:subheading>🎯 {{ __("New recommendation! Check out a supplier suggestion for your search") }}</flux:subheading>
                                @elseif($notification->type == \App\Notifications\BuyerPublicationResponse::class)
                                    <flux:subheading>{{ __("Someone has commented on your post") }} 💬</flux:subheading>
                                @endif
                            </flux:button>
                        </flux:cell>
                        <flux:cell class="whitespace-nowrap">{{ $notification->created_at->diffForHumans() }}</flux:cell>
                        <flux:cell>
                            <flux:button wire:click="delete('{{$notification->id}}')" variant="ghost" icon="trash" iconVariant="outline"
                                   wire:confirm="Are you sure you want to delete this notification?">
                            </flux:button>
                        </flux:cell>

                    </flux:row>
                @empty
                    <flux:row>
                        <flux:cell class="text-center">{{ __('No Notifications') }}</flux:cell>
                    </flux:row>
                @endforelse
            </flux:rows>
        </flux:table>

        <div class="text-right">
            <x-button type="button" x-on:click="$wire.showModal = false">
                {{ __('Close') }}
            </x-button>
        </div>
    </flux:modal>
</div>
