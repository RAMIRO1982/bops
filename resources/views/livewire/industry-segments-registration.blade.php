<div>
    <div class="w-full">
        <x-label for="industry_id" value="{{ __('Industry') }}"/>
        <select class="border-gray-300 rounded-md shadow-sm text-xs md:text-base w-full" wire:model.live="industry_id"
                id="industry_id" name="industry_id">
            <option value="">{{ __('- Please choose an option -') }}</option>
            @foreach($industries as $industry)
                <option value="{{ $industry->id }}">
                    {{ $industry->name }}
                </option>
            @endforeach
        </select>
        <div>
            @error('industry_id') <span class="text-red-500">{{ $message }}</span> @enderror
        </div>
    </div>
    <div class="w-full mt-4">
        <x-label for="segments" value="{{ __('Segments') }}"/>
        <x-registration.segment-dropdown :options="$segmentOptions"
                                         :selected="is_null(old('segments')) ? [] : explode(',', old('segments'))"/>
        <div>
            @error('segments') <span class="text-red-500">{{ $message }}</span> @enderror
        </div>
    </div>
</div>
