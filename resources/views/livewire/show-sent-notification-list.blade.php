<div>
    @if($sentNotifications->count() > 0)
        <div class="relative border mt-5 overflow-x-auto shadow-md sm:rounded-lg">
            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                <caption
                    class="p-5 text-lg font-semibold text-left text-gray-900 bg-white dark:text-white dark:bg-gray-800">
                    Solicitudes Enviadas
                </caption>
                <thead
                    class="text-xs text-gray-700 uppercase bg-gray-100 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th scope="col" class="px-6 py-3 text-center">
                        Segmento
                    </th>
                    <th scope="col" class="px-6 py-3 text-center">
                        Descripción
                    </th>
                    <th scope="col" class="px-1 py-3"></th>
                </tr>
                </thead>
                <tbody>
                @foreach($sentNotifications as $sentNotification)
                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                        <td class="px-6 py-4 text-center">
                            {{ $sentNotification->data['segment'] }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $sentNotification->data['description'] }}
                            <div
                                class="font-bold">{{ $sentNotification->created_at->format('d/m/Y H:i') }}</div>
                        </td>
                        <td class="px-2" x-data="{ svgColor: '#000000' }">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                 class="h-6 w-6 cursor-pointer delete-notification"
                                 data-notification-id="{{ $sentNotification->id }}"
                                 @mouseenter="svgColor = 'red'"
                                 @mouseleave="svgColor = '#000000'"
                                 wire:click="deleteSupplierRequest('{{ $sentNotification->id }}')">
                                <title>Eliminar Solicitud</title>
                                <path
                                    d="M18 6L17.1991 18.0129C17.129 19.065 17.0939 19.5911 16.8667 19.99C16.6666 20.3412 16.3648 20.6235 16.0011 20.7998C15.588 21 15.0607 21 14.0062 21H9.99377C8.93927 21 8.41202 21 7.99889 20.7998C7.63517 20.6235 7.33339 20.3412 7.13332 19.99C6.90607 19.5911 6.871 19.065 6.80086 18.0129L6 6M4 6H20M16 6L15.7294 5.18807C15.4671 4.40125 15.3359 4.00784 15.0927 3.71698C14.8779 3.46013 14.6021 3.26132 14.2905 3.13878C13.9376 3 13.523 3 12.6936 3H11.3064C10.477 3 10.0624 3 9.70951 3.13878C9.39792 3.26132 9.12208 3.46013 8.90729 3.71698C8.66405 4.00784 8.53292 4.40125 8.27064 5.18807L8 6M14 10V17M10 10V17"
                                    :stroke="svgColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round"/>
                            </svg>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@push('js')
    <script>
        document.addEventListener('livewire:initialized', () => {
            document.getElementById('send-supplier-request').addEventListener('click', (event) => {
                @this.
                updateSentNotifications();
            });
        });
    </script>
@endpush
