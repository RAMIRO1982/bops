@props(['id' => null, 'maxWidth' => null])

<x-modal :id="$id" :maxWidth="$maxWidth" {{ $attributes }}>
    <div class="px-6 py-4">
        @if(isset($title))
            <div class="text-lg font-medium text-[#336699] border-b-2 border-[#336699]">
                {{ $title }}
            </div>
        @endif

        <div class="mt-5 text-sm text-gray-600">
            {{ $content }}
        </div>
    </div>

    @if(isset($footer))
        <div class="flex flex-row justify-end px-6 py-4 bg-blue-50 dark:bg-black text-right">
            {{ $footer }}
        </div>
    @endif
</x-modal>
