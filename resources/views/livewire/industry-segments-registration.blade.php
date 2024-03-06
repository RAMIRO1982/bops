<div class="flex mt-4"
     x-data="" id="serviceSegmentBlock">
    <div class="w-1/2 mr-4">
        <x-label for="industry" value="{{ __('Industry') }}" required="true"/>
        <span wire:ignore>
            <x-tw-combo-with-autocomple :placeholder="__('- Please choose an option -')" name="industry">
                @foreach($industries as $industry)
                    <option value="{{ $industry->id }}">{{ $industry->name }}</option>
                @endforeach
            </x-tw-combo-with-autocomple>
        </span>
        <div>
            @error('industry') <span class="text-red-500">{{ $message }}</span> @enderror
        </div>
    </div>
    <div class="w-1/2">
        <x-label for="segments" value="{{ __('Segments') }}" required="true"/>
        @include('livewire.partials.company.registration.combobox-multiple', [
            'options' => $segmentOptions,
            'selected' => [],
            'name' => 'segments'
        ])
        <div>
            @error('segments') <span class="text-red-500">{{ $message }}</span> @enderror
        </div>
    </div>
</div>
@script
<script>
    $(document).ready(function () {
        $('input[name=industry]').change(function () {
            $wire.dispatch('change-industry', {industryId: $(this).val()});
        });
    });
</script>
@endscript

@push('js')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"
            integrity="sha512-bLT0Qm9VnAYZDflyKcBaQ2gg0hSYNQrJ8RilYldYQ1FxQYoCLtUjuuRuZo+fjqhx/qtq/1itJ0C2ejDxltZVFg=="
            crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function () {
            $('input[name=company]').change(function () {
                if ($(this).val() === '') {
                    $('#serviceSegmentBlock').slideDown(300);
                } else {
                    $('#serviceSegmentBlock').slideUp(150);
                }
            });
        });
    </script>
@endpush
