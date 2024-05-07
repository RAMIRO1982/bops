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
            { value: {{ $option['id'] }}, label: '{{ $option['name'] }}' },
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

                $('input[name={{$name}}]').val('');

                this.value.forEach((item, index) => {
                    let values = $('input[name={{$name}}]').val();

                    if(index !== 0) {
                        values += ',';
                    }

                    $('input[name={{$name}}]').val(values + item);
                });
            })

            this.$watch('value', () => refreshSelect2())
            this.$watch('options', () => refreshSelect2())

            document.addEventListener('update-{{ $name }}', (event) => {

                $('input[name={{$name}}]').val('');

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
    class="max-w-sm w-full h-11"
>
    <input type="hidden" name="{{ $name }}" id="{{ $name }}" value="{{ implode(',', $selected) }}">
    <select x-ref="select" class="w-full h-11"></select>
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

    .select2.select2-container.select2-container--default {
        width: 100% !important;
    }

    @media (min-width: 768px) {
        .select2.select2-container.select2-container--default {
            width: 304px !important;
        }
    }
</style>
@push('js')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"
            integrity="sha512-bLT0Qm9VnAYZDflyKcBaQ2gg0hSYNQrJ8RilYldYQ1FxQYoCLtUjuuRuZo+fjqhx/qtq/1itJ0C2ejDxltZVFg=="
            crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
@endpush
