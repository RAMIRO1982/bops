<div class="mt-4" id="serviceSegmentBlock" x-data @hide-industry.window="$('#serviceSegmentBlock').slideUp(150)"
     @choose-industry.window="$('#serviceSegmentBlock').slideDown(300)"
     style="{{ is_null(old('company_id')) ? '' : 'display:none' }}">
    <div class="w-full">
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
    <div class="w-full mt-4">
        <x-label for="segments" value="{{ __('Segments') }}"/>
        <x-multiple-combo :options="$segmentOptions" name="segments"
                          :selected="is_null(old('segments')) ? [] : explode(',', old('segments'))" />
        <div>
            @error('segments') <span class="text-red-500">{{ $message }}</span> @enderror
        </div>
    </div>
</div>
