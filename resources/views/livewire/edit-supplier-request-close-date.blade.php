<div>
    <x-dialog-modal wire:model.live="showModal">
        <x-slot name="title">
            <div class="flex flex-row items-center justify-between">
                <flux:heading size="lg" autofocus class="!text-[#336699]">{{ __('Supplier Request - Edit Closing Date') }}</flux:heading>
                <flux:icon.calendar-days class="!text-[#336699]" />
            </div>
        </x-slot>

        <x-slot name="content">
            <div class="mt-8">
                <div class="w-fit">
                    @if($showModal)
                    <flux:field autofocus>
                        <flux:label>{{ __('Schedule closing of responses') }}</flux:label>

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
                            <flux:input wire:model="closedAt" x-ref="datetimepicker" x-on:click="updated = false"/>
                            <flux:error name="closedAt" />
                        </div>
                    </flux:field>
                    @endif
                </div>
            </div>
        </x-slot>

        <x-slot name="footer">
            <x-secondary-button type="button" x-on:click="show = false">
                {{ __('Cancel') }}
            </x-secondary-button>

            <x-button type="submit" class="ml-4" wire:click="save" wire:loading.attr="disabled">
                {{ __('Update Closing Date') }}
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
