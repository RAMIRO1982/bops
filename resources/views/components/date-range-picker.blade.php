<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css"/>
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
    class="max-w-sm w-full"
>
    <div class="relative">
        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-500" fill="none" viewBox="0 0 24 24"
                 stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
        </div>

        <input type="text" x-ref="picker" class="w-full rounded-md border pl-10 pr-3 text-sm text-gray-500 font-medium border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm h-9">
    </div>
</div>
@push('js')
    <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
@endpush
