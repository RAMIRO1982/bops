<div
    id="segments"
    wire:ignore
    x-data="{
        value: [
            @foreach($selected as $item)
                {{ $item }},
            @endforeach
        ],
        options: [
            @foreach($options as $option)
                { value: {{ $option['id'] }}, label: '{{ $option['name'] }}' },
            @endforeach
        ],
        init() {
            let bootSelect2 = () => {
                let selections = this.value

                $(this.$refs.segments).select2({
                    multiple: true,
                    language: 'es',
                    data: this.options.map(i => ({
                        id: i.value,
                        text: i.label,
                        selected: selections.map(i => String(i)).includes(String(i.value)),
                    })),
                })
            }

            let refreshSelect2 = () => {
                $(this.$refs.segments).select2('destroy')
                this.$refs.segments.innerHTML = ''
                bootSelect2()
            }

            bootSelect2()

            $(this.$refs.segments).on('change', () => {
                let currentSelection = $(this.$refs.segments).select2('data')

                this.value = currentSelection.map(i => i.id)

                $('input[name=segments]').val('');

                this.value.forEach((item, index) => {
                    let values = $('input[name=segments]').val();

                    if(index !== 0) {
                        values += ',';
                    }

                    $('input[name=segments]').val(values + item);
                });
            })

            this.$watch('value', () => refreshSelect2())
            this.$watch('options', () => refreshSelect2())

            document.addEventListener('update-segments', (event) => {

                $('input[name=segments]').val('');

                this.options = [];
                event.detail[0].forEach((item, index) => {
                    this.options.push({ value: item.id, label: item.name });
                });

                this.value = [];
                refreshSelect2();
            });
        },
    }"
    x-cloak
    class="w-full h-11"
>
    <input type="hidden" name="segments" id="segments" value="{{ implode(',', $selected) }}">
    <select x-ref="segments" class="w-full h-11"></select>

    <style>
        #segments .select2.select2-container.select2-container--default {
            width: 100% !important;
        }

        #segments .select2-container--default .select2-selection--multiple {
            border-color: rgb(214, 218, 223) !important;
        }

        #segments .select2-container--default .select2-selection--multiple {
            min-height: 2.75rem !important;
        }

        #segments .select2-container--default .select2-selection--multiple .select2-selection__choice {
            font-size: 11px !important;
        }

        #companies .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 40px;
            font-size: 14px;
        }
    </style>
</div>
