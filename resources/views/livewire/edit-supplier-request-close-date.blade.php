<div>
    <x-dialog-modal wire:model.live="showModal">
        <x-slot name="title">
            <div class="flex items-center justify-between">
                <p>{{ __('Supplier Request - Edit Closing Date') }}</p>
                <x-icons.calendar/>
            </div>
        </x-slot>

        <x-slot name="content">
            <div class="mt-8">
                <div class="w-full">
                    <x-label autofocus value="{{ __('Schedule closing of responses') }}"/>
                    <div x-data="{
                            init() {
                                $(this.$refs.datetimepicker).datetimepicker({
                                    format: 'd/m/Y H:i',
                                    minDate: '{{ now()->endOfDay()->format('Y-m-d') }}', formatDate:'Y-m-d',
                                    maxDate: '{{ now()->addDays(21)->endOfDay()->format('Y-m-d') }}', formatDate:'Y-m-d',
                                    onChangeDateTime:function(dp,$input){
                                        $dispatch('set-closed-at', {closedAt: $input.val()});
                                    }
                                })
                            }
                        }"
                    >
                        <input type="text" x-ref="datetimepicker" wire:model="closedAt"
                               class="form-input border border-gray-300 rounded-md">
                    </div>
                    <div>
                        @error('closedAt') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
        </x-slot>

        <x-slot name="footer">
            <x-secondary-button x-on:click="show = false">
                {{ __('Cancel') }}
            </x-secondary-button>

            <x-button class="ml-4" wire:click="save" wire:loading.attr="disabled">
                {{ __('Update Closing Date') }}
                <div wire:loading wire:target="save">
                    <x-icons.spinner class="!size-4" />
                </div>
            </x-button>
        </x-slot>
    </x-dialog-modal>
    @push('js')
        <link rel="stylesheet"
              href="https://cdnjs.cloudflare.com/ajax/libs/jquery-datetimepicker/2.5.20/jquery.datetimepicker.min.css">
        <script
            src="https://cdnjs.cloudflare.com/ajax/libs/jquery-datetimepicker/2.5.20/jquery.datetimepicker.full.min.js"></script>
    @endpush
</div>
