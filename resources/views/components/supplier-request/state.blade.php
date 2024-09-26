@props([
    /** @var \App\Models\SupplierRequest */
    'supplierRequest'
])

<div {{ $attributes->merge(['class' => 'flex flex-col justify-center items-end space-y-0.5']) }}>
    @if($supplierRequest->state == 'active')
        <x-success-pill {{ $attributes->class(['flex flex-row justify-between items-center w-fit py-1']) }}
            x-tooltip="{{ __('Ends') }}: {{ $supplierRequest->closed_at->format('d/m/Y H:m') }}"
        >
            <div class="relative flex items-center w-3.5 h-3.5 !mr-1.5">
                <span
                    class="absolute inline-flex w-full h-full rounded-full opacity-75 bg-green-600 animate-ping"></span>
                <span class="relative inline-flex w-3.5 h-3.5 rounded-full bg-green-600"></span>
            </div>
            {{ Str::ucfirst(__($supplierRequest->state)) }}
        </x-success-pill>
        <div class="hidden md:flex flex-row justify-center items-center space-x-0.5"
             x-data="{
                startTime: {{ $supplierRequest->closed_at->timestamp }},
                countdownDays: '',
                countdownHours: '',
                countdownMinutes: '',
                countdownSeconds: '',

                updateCountdown() {
                    const now = Math.floor(Date.now() / 1000);
                    const timeUntilStart = this.startTime - now;
                    if (timeUntilStart <= 0) {
                        this.countdownText = 'Finished';
                    } else {
                        this.countdownDays = Math.floor(timeUntilStart / 86400) + 'd';
                        this.countdownHours = Math.floor((timeUntilStart % 86400) / 3600) + 'h';
                        this.countdownMinutes = Math.floor((timeUntilStart % 3600) / 60) + 'm';
                        this.countdownSeconds = timeUntilStart % 60 + 's';
                    }
                }
            }"
            x-init="updateCountdown(); setInterval(() => updateCountdown(), 1000);">
            <div class="text-xs text-green-600 w-max font-bold flex flex-row items-end justify-center text-right">
                <div class="mr-1" x-text="countdownDays"></div>
                <div class="mr-1" x-text="countdownHours"></div>
                <div class="mr-1" x-text="countdownMinutes"></div>
                <div class="max-w-[21px]" x-text="countdownSeconds"></div>
            </div>
        </div>
    @else
        <x-info-pill class="flex flex-row justify-between items-center w-fit"
                     x-tooltip="{{ __('Published') }}: {{ $supplierRequest->created_at->format('d/m/Y H:m') }}"
        >
            <x-icons.check class="!size-5 !mr-0.5"/>
            {{ Str::ucfirst(__($supplierRequest->state)) }}
        </x-info-pill>
        <div class="hidden md:flex flex-row justify-center items-center space-x-0.5">
            <x-icons.clock class="text-gray-500 !size-[13px]"/>
            <div class="text-xs text-gray-500 w-max">{{ $supplierRequest->closed_at->format('d/m/Y H:i') }}</div>
        </div>
    @endif
</div>
