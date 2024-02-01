<div
    wire:ignore
    x-cloak
    x-data="{
        multiple: true,
        value: [
        @foreach($selected as $selectedId)
            '{{$selectedId}}',
        @endforeach
        ],
        options: [
        @foreach($segments as $segment)
            { value: {{ $segment->id }}, label: '{{ $segment->name }}' },
        @endforeach
        ],
        init() {
            let bootSelect2 = () => {
                let selections = this.multiple ? this.value : [this.value]

                $(this.$refs.select).select2({
                    multiple: this.multiple,
                    placeholder: 'Segments',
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

                $dispatch('remove-selected-segments');
                this.value.forEach((item, index) => {
                    $dispatch('add-selected-segment', {id: item})
                });
            })
            this.$watch('value', () => refreshSelect2())
            this.$watch('options', () => refreshSelect2())

            document.addEventListener('update-segments', (event) => {
                this.options = [];
                event.detail[0].forEach((item, index) => {
                    this.options.push({ value: item.id, label: item.name });
                });
                this.value = [];
                refreshSelect2();
            });

            window.addEventListener('segment-selected', (e) => {
                this.value.push(e.detail[0].toString());
            });

            window.addEventListener('clear-filters', () => {
                this.value = [];
            });
        },
    }"
    class="relative h-auto mr-5"
>
    <select x-ref="select" class="w-40"></select>
</div>
<style>
    .select2-container--default .select2-selection--multiple {
        border-color: rgb(214, 218, 223) !important;
    }

    .select2-container--default .select2-selection--multiple {
        min-height: 36px !important;
    }

    .select2-search__field {
        min-height: 22px;
        margin-top: 6px !important;
        margin-left: 10px !important;
    }

    .select2-dropdown.select2-dropdown--below {
        width: max-content !important;
        min-width: 160px;
    }
</style>
