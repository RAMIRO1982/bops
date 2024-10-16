
<div
    class="segment-filter"
    x-data="{
        multiple: false,
        value: '',
        options: [
            @foreach($options as $option)
                { value: '{{ $option->id }}', label: '{{ $option->name }}' },
            @endforeach
        ],
        init() {
            let bootSelect2 = () => {
                let selections = this.multiple ? this.value : [this.value]

                $(this.$refs.select).select2({
                    multiple: this.multiple,
                    placeholder: '{{ __('Segments') }}',
                    allowClear: true,
                    data: this.options.map(i => ({
                        id: i.value,
                        text: i.label,
                    })),
                })
                $(this.$refs.select).val(null).trigger('change')
            }

            let refreshSelect2 = () => {
                $(this.$refs.select).select2('destroy')
                this.$refs.select.innerHTML = ''
                bootSelect2()
            }

            bootSelect2()

            $(this.$refs.select).on('change', () => {
                let currentSelection = $(this.$refs.select).select2('data')

                if (currentSelection[0] !== undefined && currentSelection[0].id !== null) {
                    $dispatch('add-filter', {id: currentSelection[0].id, filter: 'segments', class: 'Segment'})
                    $(this.$refs.select).select2('close');
                    $(this.$refs.select).val(null).trigger('change')
                }
            })

            this.$watch('value', () => refreshSelect2())
            this.$watch('options', () => refreshSelect2())

            window.addEventListener('segments-updated', (e) => {
                this.options = [];
                let newSegments = e.detail[0];

                for(const key in newSegments){
                    this.options.push({value: key, label: newSegments[key]});
                }
            });
        },
    }"
>
    <select x-ref="select" class="w-32"></select>
    <style>
        .segment-filter .select2-selection__arrow {
            /*display: none;*/
        }
        .segment-filter .select2.select2-container.select2-container--default {
            width: 160px !important;
            margin-right: 16px;
            margin-top: 0 !important;
        }
        .segment-filter .select2-container--default .select2-selection--single {
            height: 33px !important;
            border: 1px solid #D4D4D4 !important;
        }
        .segment-filter .select2-selection__placeholder {
            color: #6B7280 !important;
        }
        .segment-filter .select2-selection__rendered {
            line-height: 31px !important;
        }
        .segment-filter .select2-selection__placeholder {
            font-size: 14px !important;
        }
    </style>
</div>
