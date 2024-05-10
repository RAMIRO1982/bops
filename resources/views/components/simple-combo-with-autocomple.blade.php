@props([
    'placeholder' => '',
    'name' => '',
    'value' => '',
])

<div
    x-cloak
    x-data="{
        init() {
            let filter = new Select(this.$refs.filter, {
                selectPlaceholder: '{{ $placeholder }}',
                selectFilter: true,
                selectClearButton: true,
            });

            filter.setValue('{{ $value }}');

            $el.querySelector('[data-te-select-input-ref]').classList.add('leading-[1.9]')
            $el.querySelector('[data-te-select-input-ref]').classList.add('hover:border-0')
            $el.querySelector('[data-te-select-input-ref]').classList.add('text-xs')
            $el.querySelector('[data-te-select-input-ref]').classList.add('md:text-base')
            $el.querySelector('[data-te-select-input-ref]').classList.add('md:h-10')
            $el.querySelector('[data-te-select-input-ref]').classList.add('border-gray-300')
            $el.querySelector('[data-te-select-input-ref]').classList.add('dark:placeholder:text-gray-300')
            $el.querySelector('[data-te-select-input-ref]').classList.add('dark:text-gray-300')

            $el.querySelector('[data-te-select-clear-btn-ref]').classList.remove('right-9')
            $el.querySelector('[data-te-select-clear-btn-ref]').classList.add('right-3')
            $el.querySelector('[data-te-select-clear-btn-ref]').classList.add('h-10.5')
            $el.querySelector('[data-te-select-clear-btn-ref]').style.display = 'none'



            this.$refs.filter.addEventListener('valueChange.te.select', (e) => {
                $('input[name={{$name}}]').val(e.value);
                $('input[name={{$name}}]').trigger('change');
                if (e.value === '') {
                    $el.querySelector('[data-te-select-clear-btn-ref]').style.display = (e.value === '') ? 'none' : 'block'
                }
            })
        },
    }"
>
    <input type="hidden" name="{{$name}}" value="{{$value}}">
    <select
        x-ref="filter"
        data-te-class-select-arrow="absolute right-3 text-[0.8rem] cursor-pointer peer-focus:text-primary peer-data-[te-input-focused]:text-primary group-data-[te-was-validated]/validation:peer-valid:text-green-600 group-data-[te-was-validated]/validation:peer-invalid:text-[rgb(220,76,100)] w-5 h-5 hidden"
        data-te-class-form-outline="relative bg-white rounded-lg mt-1"
        data-te-class-form-check-input="border-gray-300 shadow-sm rounded-md shadow-sm w-full block"
        data-te-class-select-option-group-label="underline underline-offset-1 font-bold uppercase text-xs flex flex-row items-center w-max px-4 truncate bg-transparent text-black select-none"
        data-te-class-select-dropdown-container="min-w-max"
    >
        {{ $slot }}
    </select>
</div>
