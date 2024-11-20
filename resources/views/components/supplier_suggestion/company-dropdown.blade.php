<div
    wire:ignore
    id="companies"
    x-cloak
    x-data="{
        value: '{{ $value ?? '' }}',
        options: [
            { value: '', label: '' },
            @if(isset($options))
                @foreach($options as $option)
                    { value: {{ $option->id }}, label: '{!! htmlspecialchars(addslashes($option->name)) !!}' },
                @endforeach
            @endif
        ],
        init() {
            let bootSelect2 = () => {
                let selections = [this.value]

                $(this.$refs.companies).select2({
                    multiple: false,
                    placeholder: '',
                    tags: true,
                    data: this.options.map(i => ({
                        id: i.value,
                        text: i.label,
                        selected: selections.map(i => String(i)).includes(String(i.value)),
                    })),
                })
            }

            let refreshSelect2 = () => {
                $(this.$refs.companies).select2('destroy')
                this.$refs.companies.innerHTML = ''
                bootSelect2()
                console.log('refreshed')
            }

            bootSelect2()

            $(this.$refs.companies).on('select2:select', function (e) {
                $dispatch('open-company-confirmation-modal', {id: e.params.data.id})
            });

            document.addEventListener('clear-selected-company', (event) => {
                this.value = ''
                console.log('cleared')
                refreshSelect2()
            });

            this.$watch('options', () => refreshSelect2())
        },
    }"
    class="w-full h-11"
>
    <select x-ref="companies" class="w-full" name="company_id"></select>
</div>

<style>
    #companies .select2.select2-container.select2-container--default {
        width: 100% !important;
    }

    #companies .select2-container--default .select2-selection--single {
        border-color: rgb(214, 218, 223) !important;
    }

    #companies .select2-container--default .select2-selection--single {
        min-height: 42px !important;
    }

    #companies .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 40px;
        font-size: 14px;
    }

    #companies .select2-selection__arrow {
        display: none;
    }

    .select2-results__option--selectable {
        font-size: 14px !important;
    }
</style>
