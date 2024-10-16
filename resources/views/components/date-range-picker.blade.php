<div
    x-data="{
        value: ['{{ \Carbon\Carbon::now()->subMonth()->format('d/m/Y') }}', '{{ \Carbon\Carbon::now()->format('d/m/Y') }}'],
        init() {
            $(this.$refs.picker).daterangepicker({
                locale: {
                    format: 'DD/MM/YYYY',
                },
                startDate: this.value[0],
                endDate: this.value[1],
                ranges: {
                    '{{ __('Today') }}': [moment(), moment()],
                    '{{ __('Yesterday') }}': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                    '{{ __('Last 7 Days') }}': [moment().subtract(6, 'days'), moment()],
                    '{{ __('Last 30 Days') }}': [moment().subtract(29, 'days'), moment()],
                    '{{ __('This Month') }}': [moment().startOf('month'), moment().endOf('month')],
                    '{{ __('Last Month') }}': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
                },
            }, (start, end) => {
                this.value[0] = start.format('DD/MM/YYYY')
                this.value[1] = end.format('DD/MM/YYYY')
            })

            this.$watch('value', () => {
                $(this.$refs.picker).data('daterangepicker').setStartDate(this.value[0])
                $(this.$refs.picker).data('daterangepicker').setEndDate(this.value[1])
                $dispatch('add-filter', {id: this.value[0] + ' - ' + this.value[1], filter: 'date_ranges', class: ''});
            })
        },
    }"
    class="max-w-fit w-full"
>
    <div class="relative">
        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
            <flux:icon.calendar-date-range class="text-gray-500 !size-5" />
        </div>

        <input type="text" x-ref="picker" class="w-full rounded-md border pl-10 pr-2 text-xs text-gray-400 font-medium border-gray-300 rounded-md shadow-sm h-10">
    </div>
</div>
