<div>
    <x-dialog-modal wire:model.live="showModal" maxWidth="4xl">
        <x-slot name="title">
            <div class="flex items-center justify-between">
                <flux:heading size="xl" class="!text-[#336699]">{{ __('Supplier request') }}</flux:heading>
                <flux:icon.user-plus class="!text-[#336699]" />
            </div>
        </x-slot>

        <x-slot name="content">
            @if($successMessage)
                <div class="flex flex-col items-center justify-center">
                    <flux:heading size="xl" class="!text-[#336699]">{{ __('Your request has been successfully published!') }}</flux:heading>
                    <flux:subheading size="lg" class="!text-[#336699] text-center">{{ __('You will be receiving recommendations from the community over the course of the next 6 hours.') }}</flux:subheading>
                </div>

                <div class="mt-12">
                    <div class="w-full">
                        <flux:field>
                            <flux:label autofocus>{{ __('Schedule closing of responses') }}</flux:label>

                            <div class="flex flex-row items-center justify-start space-x-0.5"
                                 x-data="{
                                    updated: false,
                                    init() {
                                        const alpineComponent = this;
                                        $(this.$refs.datetimepicker).datetimepicker({
                                            format: 'd/m/Y H:i',
                                            minDate: '{{ now()->endOfDay()->format('Y-m-d') }}', formatDate:'Y-m-d',
                                            maxDate: '{{ now()->addDays(15)->endOfDay()->format('Y-m-d') }}', formatDate:'Y-m-d',
                                            onChangeDateTime:function(dp,$input){
                                                $dispatch('update-closed-at', {closedAt: $input.val()});
                                                alpineComponent.updated = true;
                                                setTimeout(() => alpineComponent.updated = false, 2000);
                                            }
                                        })
                                    }
                                }"
                            >
                                <div class="flex flex-row items-start justify-center">
                                    <flux:input wire:model="closedAt" x-ref="datetimepicker" x-on:click="updated = false"/>
                                    <div class="flex flex-row items-center justify-center space-x-0.5 mt-3 ml-1"
                                         x-show="updated" x-transition.duration.500ms>
                                        @if ($errors->has('closedAt'))
                                            <span class="text-red-500">{{ $errors->first('closedAt') }}</span>
                                        @else
                                            <x-icons.check-circle class="text-green-600"/>
                                            <div
                                                class="text-xs text-green-600">{{ __('New date saved successfully!') }}</div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <flux:description>*{{ __('If you do not set a specific date, your application will automatically close in 15 days') }}</flux:description>

                            <flux:error name="closedAt" />
                        </flux:field>
                    </div>
                </div>

            @else
                @include('livewire.supplier_request.form')
            @endif
        </x-slot>

        <x-slot name="footer">
            @if($successMessage)
                <x-secondary-button type="button"
                    x-on:click="{{ $refreshPageOnClose ? 'window.location.reload();' : '' }} show = false; $dispatch('update-supplier-request-table')">
                    {{ __('Close') }}
                </x-secondary-button>
            @else
                <x-secondary-button type="button" x-on:click="show = false">
                    {{ __('Cancel') }}
                </x-secondary-button>

                <x-button class="ml-4" type="submit" wire:click="save" wire:loading.attr="disabled">
                    {{ __('Send request') }}
                </x-button>
            @endif
        </x-slot>
    </x-dialog-modal>
    @push('js')
        <link rel="stylesheet"
              href="https://cdnjs.cloudflare.com/ajax/libs/jquery-datetimepicker/2.5.20/jquery.datetimepicker.min.css">
        <script
            src="https://cdnjs.cloudflare.com/ajax/libs/jquery-datetimepicker/2.5.20/jquery.datetimepicker.full.min.js"></script>
    @endpush
</div>
