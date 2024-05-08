<div>
    <x-dialog-modal id="supplier-request" wire:model.live="showModal">
        <x-slot name="title">
            <div class="flex items-center justify-between">
                <p>{{ __('How can we help?') }}</p>
                <svg class="w-7 md:w-10 mb-1 fill-sky-500 group-hover:fill-sky-500" id="Capa_1" viewBox="0 0 611.999 611.999" xml:space="preserve">
                    <g>
                        <g>
                            <path
                                d="M570.416,562.822c-5.758-109.379-104.063-154.627-104.063-154.627c-23.487-10.982-66.07-32.48-93.989-46.691    c35.77-39.134,46.335-102.939,47.98-112.018c7.465-41.08,3.708-91.926,3.708-91.926C417.226,58.685,317.399,57.132,306.945,57.236    c-0.577,0-0.952,0.006-0.952,0.006s-0.319-0.006-0.792,0c-9.478-0.123-110.404,0.878-117.267,100.318    c0,0-3.757,50.84,3.708,91.926c0.485,2.646,1.75,10.018,4.15,19.987c18.803,24.684,47.832,36.789,71.657,42.713    c2.996-2.91,7.078-4.721,11.602-4.721h43.425c9.19,0,16.63,7.446,16.63,16.636c0,9.196-7.44,16.648-16.63,16.648h-43.425    c-6.857,0-12.719-4.137-15.279-10.037c-17.771-4.322-38.336-11.848-56.691-24.794c7.323,19.011,17.759,39.404,32.553,55.592    c-27.919,14.211-70.484,35.702-93.989,46.685c0,0-98.292,45.248-104.063,154.627c0,0-1.707,18.189,32.762,25.076    c0,0,105.597,24.1,231.661,24.1c126.076,0,231.673-24.1,231.673-24.1C572.141,581.011,570.416,562.822,570.416,562.822z"/>
                            <path
                                d="M154.147,284.944h10.491V161.722c0.025-0.307,0.098-0.602,0.098-0.915v-18.195c0-32.437,10.012-58.729,29.76-78.151    c40.847-40.19,110.619-39.643,111.797-39.478c0.829-0.061,70.018-1.056,111.048,39.103c19.883,19.46,29.969,45.874,29.969,78.526    v19.239c0,0.19,0.049,0.362,0.049,0.546v122.546h10.491c25.819,0,46.746-20.927,46.746-46.74v-44.923    c0-20.767-13.56-38.348-32.308-44.432v-6.231c0-39.619-12.615-72.043-37.47-96.377C386.361-1.186,308.958,0.042,306.251,0.005    c-3.253-0.031-80.73-0.982-129.164,46.531c-24.769,24.309-37.335,56.635-37.335,96.076v6.206    c-18.772,6.083-32.345,23.677-32.345,44.456v44.923C107.408,264.017,128.34,284.944,154.147,284.944z"/>
                        </g>
                    </g>
                </svg>
            </div>
        </x-slot>
        <x-slot name="content">
            <div class="md:flex">
                <div class="w-full md:w-1/2 md:mr-4">
                    <x-label for="subject" value="{{ __('I want to talk to BOPS to notify that:') }}" required="true"/>
                    <x-combo id="subject" name="subject" wire:model="subject"
                             class="w-full mt-1 h-auto md:h-11">
                        <option value="">{{ __('- Please choose an option -') }}</option>
                        @foreach(\App\Models\Feedback::SUBJECTS as $value => $subject)
                            <option value="{{$value}}">{{ __($subject) }}</option>
                        @endforeach
                    </x-combo>
                    <div>
                        @error('subject')<span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="w-full md:w-1/2 mt-6 md:mt-0">
                    <x-label for="email" value="{{ __('Contact mail') }}" required="true"/>
                    <x-input type="email" id="email" name="email"
                             wire:model="email" class="block mt-1 w-full"/>
                    <div>
                        @error('email') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
            <div class="flex mt-6">
                <div class="w-full">
                    <x-label for="description" value="{{ __('Description') }}" required="true"/>
                    <x-textarea id="description" name="description" wire:model="description"
                                class="block mt-1 w-full" rows="2"/>
                    <div>
                        @error('description') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
        </x-slot>

        <x-slot name="footer">
            <x-secondary-button wire:click="$dispatch('hide-feedback-modal')" wire:loading.attr="disabled">
                {{ __('Cancel') }}
            </x-secondary-button>

            <x-button class="ml-4" wire:click="save" wire:loading.attr="disabled">
                {{ __('Send to BOPS') }}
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
        </x-slot>
    </x-dialog-modal>
</div>
