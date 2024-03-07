<div class="flex mt-4" x-data="" id="serviceSegmentBlock">
    <div class="w-1/2 mr-4">
        <x-label for="industry" value="{{ __('Industry') }}" required="true"/>
        <span wire:ignore>
            <x-simple-combo-with-autocomple :placeholder="__('- Please choose an option -')" name="industry">
                @foreach($industries as $industry)
                    <option value="{{ $industry->id }}">{{ $industry->name }}</option>
                @endforeach
            </x-simple-combo-with-autocomple>
        </span>
        <div>
            @error('industry') <span class="text-red-500">{{ $message }}</span> @enderror
        </div>
    </div>
    <div class="w-1/2">
        <x-label for="segments" value="{{ __('Segments') }}" required="true"/>
        <x-multiple-combo :options="$segmentOptions" name="segments"
                          :selected="auth()->check() ? auth()->user()->company->segments : []"/>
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
        $('input[name=industry]').change(function () {
            $wire.dispatch('change-industry', {industryId: $(this).val()});
        });
    });
</script>
@endscript
