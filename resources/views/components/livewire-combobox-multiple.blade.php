<div
    wire:ignore
    x-data="{
        multiple: true,
        value: [
        @foreach($selected as $selectedId)
            '{{$selectedId}}',
        @endforeach
        ],
        options: [
        @foreach($options as $option)
            { value: {{ $option['id'] }}, label: '{{ htmlspecialchars($option['name']) }}' },
        @endforeach
        ],
        init() {
            let bootSelect2 = () => {
                let selections = this.multiple ? this.value : [this.value]

                $(this.$refs.select).select2({
                    multiple: this.multiple,
                    data: this.options.map(i => ({
                        id: i.value,
                        text: i.label,
                        selected: selections.map(i => String(i)).includes(String(i.value)),
                    })),
                })
            }

            let refreshSelect2 = () => {
                $(this.$refs.select).select2('destroy')
                this.$refs.select.innerHTML = ''
                bootSelect2()
            }

            bootSelect2()

            $(this.$refs.select).on('change', () => {
                let currentSelection = $(this.$refs.select).select2('data')

                this.value = this.multiple
                    ? currentSelection.map(i => i.id)
                    : currentSelection[0].id

                $dispatch('remove-{{ $name }}')

                this.value.forEach((item, index) => {
                    $dispatch('add-{{ $name }}', {id : item});
                });
            })

            this.$watch('value', () => refreshSelect2())
            this.$watch('options', () => refreshSelect2())

            document.addEventListener('update-{{ $name }}', (event) => {
                this.options = [];
                event.detail[0].forEach((item, index) => {
                    this.options.push({ value: item.id, label: item.name });
                });

                this.value = [];
                refreshSelect2();
            });
        },
    }"
    class="w-full h-11 {{ isset($widthMd) ? $name.$widthMd : $name }} {{ isset($widthXs) ? $name.$widthXs : $name }}"
>
    <select x-ref="select" class="w-full h-11" @disabled($disabled ?? false)></select>
</div>
<style>
    .select2-container--default .select2-selection--multiple {
        border-color: rgb(214, 218, 223) !important;
    }

    .select2-container--default .select2-selection--multiple {
        min-height: 2.75rem !important;
    }

    .select2-container {
        margin-top: 3px !important;
    }

    .select2-container--default .select2-selection--multiple .select2-selection__choice {
        font-size: 11px !important;
    }

    @if(isset($widthXs))
        .{{ $name.$widthXs }} .select2.select2-container.select2-container--default {
            width: {{ $widthXs }}px !important;
        }
    @else
        .{{ $name }} .select2.select2-container.select2-container--default {
            width: 100% !important;
        }
    @endif

    @media (min-width: 768px) {
        @if(isset($widthMd))
            .{{ $name.$widthMd }} .select2.select2-container.select2-container--default {
                width: {{ $widthMd }}px !important;
            }
        @else
            .{{ $name }} .select2.select2-container.select2-container--default {
                width: 100% !important;
            }
        @endif
    }
    .select2-selection.select2-selection--multiple {
        max-height: 60px !important;
        overflow-y: scroll;
    }
</style>
