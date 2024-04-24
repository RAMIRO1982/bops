<div class="col-span-3">
    <x-label for="purchasing_segments" value="{{ __('Purchasing Segments') }}"/>
    <x-livewire-combobox-multiple :options="$segments" name="purchasing-segments"
                                  :selected="$purchasingSegments" />
    <style>
        .select2.select2-container.select2-container--default {
            width: 365px !important;
        }
    </style>
</div>
