<div
    wire:ignore class="mt-1 max-w-sm w-full" id="companies" x-cloak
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
                })

                let refreshChoices = () => {
                    let selection = [this.value];

                    choices.clearStore()
                    choices.setChoices(this.options.map(({ value, label }) => ({
                        value,
                        label,
                        selected: selection.includes(value),
                    })))
                }

                refreshChoices()

                this.$refs.companies.addEventListener('change', () => {

                    $dispatch('remove-confirm-company')

                    // is a number or undefined
                    if(!isNaN(choices.getValue(true)) || choices.getValue(true) == undefined) {
                        this.value = choices.getValue(true)
                    }

                    // if the value is not undefined, then open the confirmation modal
                    if(choices.getValue(true) != undefined) {
                        $dispatch('open-company-confirmation-modal', {id: choices.getValue(true)})
                    }
                })

                document.addEventListener('clear-selected-company', (event) => {
                    this.value = null
                });

                document.addEventListener('select-company', (event) => {
                    this.value = event.detail[0];
                });

                this.$watch('value', () => refreshChoices())
                this.$watch('options', () => refreshChoices())
            })
        }
    }"
>
    <select x-ref="companies"></select>
    <style>
        #companies .choices {
            margin-bottom: 0;
        }
        #companies .choices__inner {
            min-height: 42px;
            max-height: 42px;
            border-color: rgb(214, 218, 223);
            border-radius: 0.375rem;
        }
    </style>
</div>
