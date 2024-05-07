<div class="md:flex mt-4" x-data="" id="serviceSegmentBlock" style="{{ is_null(old('company_id')) ? '' : 'display:none' }}">
    <div class="w-full md:w-1/2 mb-4 md:mb-0 md:mr-4">
        <x-label for="industry_id" value="{{ __('Industry') }}"/>
        <span wire:ignore>
            <x-simple-combo-with-autocomple :placeholder="__('- Please choose an option -')" name="industry_id" :value="old('industry_id')">
                @foreach($industries as $industry)
                    <option value="{{ $industry->id }}">{{ $industry->name }}</option>
                @endforeach
            </x-simple-combo-with-autocomple>
        </span>
        <div>
            @error('industry_id') <span class="text-red-500">{{ $message }}</span> @enderror
        </div>
    </div>
    <div class="w-full md:w-1/2">
        <x-label for="segments" value="{{ __('Segments') }}"/>
        <x-multiple-combo :options="$segmentOptions" name="segments"
                          :selected="is_null(old('segments')) ? [] : explode(',', old('segments'))" />
        <div>
            @error('segments') <span class="text-red-500">{{ $message }}</span> @enderror
        </div>
    </div>
</div>
@script
<script>
    $wire.on('hide-component', () => {
        $('#serviceSegmentBlock').slideUp(150);
    });
    $wire.on('show-component', () => {
        $('#serviceSegmentBlock').slideDown(300);
    });
    $(document).ready(function () {
        $('input[name=industry_id]').change(function () {
            $wire.dispatch('change-industry-id', {industryId: $(this).val()});
        });
    });
</script>
@endscript
