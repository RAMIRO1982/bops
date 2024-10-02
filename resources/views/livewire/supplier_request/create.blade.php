<div>
    <x-dialog-modal wire:model.live="showModal">
        <x-slot name="title">
            <div class="flex items-center justify-between">
                <p>{{ __('Supplier request') }}</p>
                <x-icons.user.plus/>
            </div>
        </x-slot>

        <x-slot name="content">
            @if($successMessage)
                <div class="flex flex-col items-center justify-center">
                    <div class="text-2xl text-[#336699]">{{ __('Your request has been successfully published!') }}</div>
                    <div
                        class="text-base text-[#336699] text-center mt-3">{{ __('You will be receiving recommendations from the community over the course of the next 6 hours.') }}</div>
                </div>
                <div class="mt-12">
                    <div class="w-full">
                        <x-label autofocus value="{{ __('Schedule closing of responses') }}"/>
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
                                <input type="text" x-ref="datetimepicker" wire:model="closedAt"
                                       class="form-input border border-gray-300 rounded-md"
                                       x-on:click="updated = false">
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
                        <div class="text-xs text-[#336699]">
                            *{{ __('If you do not set a specific date, your application will automatically close in 15 days') }}</div>
                    </div>
                </div>

            @else
                @include('livewire.supplier_request.form')
            @endif
        </x-slot>

        <x-slot name="footer">
            @if($successMessage)
                <x-secondary-button
                    x-on:click="{{ $refreshPageOnClose ? 'window.location.reload();' : '' }} show = false; $dispatch('update-supplier-request-table')">
                    {{ __('Close') }}
                </x-secondary-button>
            @else
                <x-secondary-button x-on:click="show = false">
                    {{ __('Cancel') }}
                </x-secondary-button>

                <x-button class="ml-4" wire:click="save" wire:loading.attr="disabled">
                    {{ __('Send request') }}
                    <div wire:loading wire:target="save">
                        <svg aria-hidden="true"
                             class="inline w-4 h-4 text-gray-200 animate-spin fill-blue-600 ml-1"
                             viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z"
                                fill="currentColor"/>
                            <path
                                d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z"
                                fill="currentFill"/>
                        </svg>
                    </div>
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
