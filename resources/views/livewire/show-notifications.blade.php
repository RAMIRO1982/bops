<div>
    <button class="inline-block relative" title="{{ __('Active Notifications') }}" wire:click="openModal">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-700" fill="none"
             viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
        </svg>
        @if(count($unreadNotifications) > 0)
            <span
                class="animate-ping absolute top-1 right-1.5 block h-2 w-2 rounded-full ring-2 ring-red-500 bg-red-600"></span>
        @endif
    </button>

    <x-dialog-modal wire:model.live="showModal">
        <x-slot name="title">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-100 text-center">{{ __('Notifications') }}</h2>
        </x-slot>
        <x-slot name="content">
            <div class="grid grid-rows-2 gap-2">
                <div>
                    <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                        <thead
                            class="text-xs text-gray-700 uppercase bg-gray-100 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th scope="col" class="py-1 text-center">{{ __('Type') }}</th>
                            <th scope="col" class="py-1 text-center">{{ __('User') }}</th>
                            <th scope="col" class="py-1 text-center">{{ __('Company') }}</th>
                            <th scope="col" class="py-1 text-center">{{ __('Product/Service') }}</th>
                            <th scope="col" class="py-1"></th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($unreadNotifications as $supplierRequest)
                            <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 text-center space-x-2">
                                <td>{{ __('Supplier request') }}</td>
                                <td>{{ $supplierRequest->data['user'] }}</td>
                                <td>{{ $supplierRequest->data['company'] }}</td>
                                <td>{{ $supplierRequest->data['required_product'] }}</td>
                                <td class="text-right">
                                    <svg viewBox="0 0 64 64" aria-hidden="true" role="img"
                                        class="iconify iconify--emojione-monotone w-6 h-6 cursor-pointer" preserveAspectRatio="xMidYMid meet">
                                        <path
                                            d="M32 2C15.432 2 2 15.432 2 32c0 16.568 13.432 30 30 30s30-13.432 30-30C62 15.432 48.568 2 32 2zm1.693 46V37.428H15V27.143h18.693V16L49 32L33.693 48z"
                                            fill="#000000"/>
                                    </svg>
                                </td>
                            </tr>
                        @empty
                            <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 text-center space-x-2">
                                <td colspan="5" class="text-center">{{ __('No Notifications') }}</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </x-slot>
        <x-slot name="footer">
            <x-button wire:click="closeModal" class="bg-gray-500 hover:bg-gray-700">{{ __('Close') }}</x-button>
        </x-slot>
    </x-dialog-modal>
</div>
