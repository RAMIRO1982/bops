<div class="col-span-3">
    <x-label for="purchasing_segments" value="{{ __('Purchasing Segments') }}"/>
    <x-livewire-combobox-multiple :options="$segments" name="purchasing-segments" :selected="$purchasingSegments" :widthXs="187" :widthMd="365"/>
</div>
