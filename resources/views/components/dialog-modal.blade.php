@props(['id' => null, 'maxWidth' => null])

<x-modal :id="$id" :maxWidth="$maxWidth" {{ $attributes }}>
    <div class="px-6 py-4">
        @if(isset($title))
            <div class="text-lg font-medium bg-blue-900 text-white px-3 py-2 rounded-lg">
                {{ $title }}
            </div>
        @endif

        <div class="mt-5 text-sm text-gray-600">
            {{ $content }}
        </div>
    </div>

    @if(isset($footer))
        <div class="flex flex-row justify-end px-6 py-4 bg-gray-200 text-right">
            {{ $footer }}
        </div>
    @endif
</x-modal>
