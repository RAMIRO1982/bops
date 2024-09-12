<div
    wire:ignore
    class="mt-1"
    id="companies"
    x-cloak
    x-data="{
        value: null,
        options: [
            @foreach($companies as $company)
                { value: {{ $company->id }}, label: '{{ htmlentities($company->name) }}' },
            @endforeach
        ],
        init() {
            this.$nextTick(() => {
                let choices = new Choices(this.$refs.companies, {
                    removeItemButton: true,
                    allowHTML: true,
                    addChoices: true,
                    addItemText: (value) => '{{ __('Press Enter to add') }} <b>' + value + '</b>',
                    itemSelectText: '',
                    shouldSort: false,
                    searchFn: function(searchString, key) {
                        return key.label.toLowerCase().includes(searchString.toLowerCase());
                    },
                })

                let refreshChoices = () => {
                    let selection = [this.value]

                    choices.clearStore()
                    choices.setChoices(this.options.map(({ value, label }) => ({
                        value,
                        label,
                        selected: selection.includes(value),
                    })))
                }

                refreshChoices()

                this.$refs.companies.addEventListener('change', () => {

                    // is a number or undefined
                    if(!isNaN(choices.getValue(true)) || choices.getValue(true) == undefined) {
                        this.value = choices.getValue(true)
                    }

                    if(choices.getValue(true) != undefined) {
                        $dispatch('open-company-confirmation-modal', {id: choices.getValue(true)})
                    } else {
                        $dispatch('remove-confirm-company')
                    }
                })

                document.addEventListener('clear_company_dropdown', (event) => {
                    this.value = null;
                    $dispatch('remove-confirm-company')
                });

                this.$watch('value', () => refreshChoices())
                this.$watch('options', () => refreshChoices())
            })
        }
    }"
    class="max-w-sm w-full"
>
    <select x-ref="companies"></select>
    <style>
        #companies .choices {
            margin-bottom: 0;
        }
        #companies .choices__inner {
            min-height: 42px;
            border-color: rgb(214, 218, 223);
            border-radius: 0.375rem;
        }
    </style>
</div>
