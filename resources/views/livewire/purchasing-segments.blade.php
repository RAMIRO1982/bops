<div class="col-span-3">
    <flux:field>
        <flux:label>{{ __('Interest Categories') }}</flux:label>
        <x-livewire-combobox-multiple :options="$segments" name="purchasing-segments" :selected="$purchasingSegments"/>
    </flux:field>
</div>
