<div class="col-span-3">
    <x-label for="purchasing_segments" value="{{ __('Interest Categories') }}"/>
    <x-livewire-combobox-multiple :options="$segments" name="purchasing-segments" :selected="$purchasingSegments"/>
</div>
