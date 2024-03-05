<div class="flex mt-4" @company-id-updated.window="serviceSegmentsBlock($event.detail.value)"
     x-data="" id="serviceSegmentBlock">
    <div class="w-1/2 mr-4">
        <x-label for="industry" value="{{ __('Industry') }}" required="true"/>
        <x-combo id="industry" name="industry" wire:model="industry_id" wire:change="updateSegments"
                 :value="old('industry')"
            @class([
               'border-red-500 rounded-md shadow-sm w-full mt-1' => $errors->has('industry'),
               'border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full mt-1 block' => !$errors->has('industry'),
            ])>
            <option value="">{{ __('- Please choose an option -') }}</option>
            @foreach($industries as $industry)
                <option value="{{ $industry->id }}">{{ $industry->name }}</option>
            @endforeach
        </x-combo>
        <div>
            @error('industry') <span class="text-red-500">{{ $message }}</span> @enderror
        </div>
    </div>
    <div class="w-1/2">
        <x-label for="segments" value="{{ __('Segments') }}" required="true"/>
        <input type="text" name="segments[]" id="segments[]" wire:model="segments" class="hidden">
        @include('livewire.partials.company.registration.combobox-multiple', [
            'options' => $segmentOptions,
            'selected' => [],
            'elementsName' => 'segments'
        ])
        <div>
            @error('segments') <span class="text-red-500">{{ $message }}</span> @enderror
        </div>
    </div>
</div>
@push('js')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"
            integrity="sha512-bLT0Qm9VnAYZDflyKcBaQ2gg0hSYNQrJ8RilYldYQ1FxQYoCLtUjuuRuZo+fjqhx/qtq/1itJ0C2ejDxltZVFg=="
            crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        function serviceSegmentsBlock(companyId) {
            let serviceSegmentBlock = document.getElementById('serviceSegmentBlock');
            if ((companyId === '')) {
                serviceSegmentBlock.classList.remove('hidden');
            } else {
                serviceSegmentBlock.classList.add('hidden');
            }
        }
    </script>
@endpush
