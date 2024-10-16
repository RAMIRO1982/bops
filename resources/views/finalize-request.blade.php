<x-guest-layout>
    <div class="flex items-center justify-center mx-auto p-5">
        <div class="max-w-sm p-6 bg-white border border-gray-200 rounded-lg shadow dark:bg-gray-800 dark:border-gray-700 space-y-6">
            <h5 class="text-2xl font-semibold tracking-tight text-gray-900 dark:text-white">{{ __('Completion confirmation') }}</h5>
            <p class="font-normal text-gray-500 dark:text-gray-400">{{ __('You have chosen to end the request for this supplier search. From now on, you will not receive any further notifications or emails related to this specific request.') }}</p>
            <p class="font-normal text-gray-500 dark:text-gray-400">{{ __('If this action was an error or you wish to return to your requests, you can manage your supplier searches in') }}:</p>
            <x-button type="button" x-data x-on:click="location.href='{{ route('supplier-requests.index') }}'">Mis Solicitudes</x-button>
            <p class="font-normal text-gray-500 dark:text-gray-400">{{ __('Thank you for using BOPS!') }}</p>
        </div>
    </div>
</x-guest-layout>
