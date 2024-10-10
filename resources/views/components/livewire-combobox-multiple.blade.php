<div
    id="combobox-multiple"
    wire:ignore
    x-data="{
        multiple: true,
        value: [
        @foreach($selected as $selectedId)
            '{{$selectedId}}',
        @endforeach
        ],
        options: [
        @if(isset($options))
            @foreach($options as $option)
                { value: {{ $option['id'] }}, label: '{!! htmlspecialchars(addslashes($option['name'])) !!}' },
            @endforeach
        @endif
        ],
        tags: {{ isset($tags) && $tags ? 'true' : 'false' }},

        init() {
            let bootSelect2 = () => {
                let selections = this.multiple ? this.value : [this.value]

                $(this.$refs.select).select2({
                    multiple: this.multiple,
                    tags: this.tags,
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

            document.addEventListener('new-{{ $name }}', (event) => {

                const item = JSON.parse(event.detail);
                this.options.push({ value: item.id, label: item.name });
                this.value.push(item.id);
            });

        },
    }"
    class="w-full h-11"
>
    <select x-ref="select" class="w-full h-11" @disabled($disabled ?? false)></select>
</div>
<style>
    #combobox-multiple .select2-container--default .select2-selection--multiple {
        border-color: rgb(214, 218, 223) !important;
    }

    #combobox-multiple .select2-container--default .select2-selection--multiple {
        min-height: 2.75rem !important;
    }

    #combobox-multiple .select2-container--default .select2-selection--multiple .select2-selection__choice {
        font-size: 11px !important;
    }

    #combobox-multiple .select2-selection.select2-selection--multiple {
        max-height: 60px !important;
        overflow-y: auto;
    }

    #combobox-multiple .select2.select2-container.select2-container--default {
        width: 100% !important;
    }

    .select2-results__option--selectable {
        font-size: 14px !important;
    }
</style>
