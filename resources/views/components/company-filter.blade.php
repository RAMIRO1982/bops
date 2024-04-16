@props([
    'placeholder' => '',
    'filter' => '',
    'class' => '',
    'autocomplete' => false,
])

<div
    x-cloak
    x-data="{
        init() {
            let filter = new Select(this.$refs.filter, {
                selectPlaceholder: '{{ $placeholder }}',
                {{ $autocomplete  ? 'selectFilter: true,' : '' }}
                selectClearButton: true,
            });

            $el.querySelector('[data-te-select-clear-btn-ref]').classList.remove('text-black')
            $el.querySelector('[data-te-select-clear-btn-ref]').classList.add('text-transparent')

            this.$refs.filter.addEventListener('valueChange.te.select', (e) => {
                if (e.value !== null) {
                    $dispatch('add-filter', {id: e.value, filter: '{{ $filter }}', class: '{{ $class }}'})
                    $el.querySelector('[data-te-select-clear-btn-ref]').click()
                    filter._resetFilterState()
                    filter._updateSelections()
                }
            })

{{--            @if ($class === 'Segment')--}}
{{--                window.addEventListener('segments-updated', (e) => {--}}
{{--                    while (this.$refs.filter.options.length > 0) {--}}
{{--                        this.$refs.filter.remove(0);--}}
{{--                    }--}}

{{--                    let newSegments = e.detail[0];--}}

{{--                    let newOption = new Option('Segment', null);--}}
{{--                    this.$refs.filter.add(newOption, undefined);--}}
{{--                    this.$refs.filter.options[0].disabled = true;--}}
{{--                    for(const key in newSegments){--}}
{{--                        let newOption = new Option(newSegments[key], key);--}}
{{--                        this.$refs.filter.add(newOption, undefined);--}}
{{--                    }--}}
{{--                });--}}
{{--            @endif--}}
        },
    }"
>
    <select
        x-ref="filter"
        data-te-class-select-arrow="absolute right-3 text-[0.8rem] cursor-pointer peer-focus:text-primary peer-data-[te-input-focused]:text-primary group-data-[te-was-validated]/validation:peer-valid:text-green-600 group-data-[te-was-validated]/validation:peer-invalid:text-[rgb(220,76,100)] w-5 h-5 hidden"
        data-te-class-form-outline="relative bg-white w-40 mr-4 rounded-lg"
        data-te-class-form-check-input="relative float-left mt-2 h-4 w-4 cursor-pointer appearance-none rounded-sm border border-gray-300 bg-white bg-contain bg-center bg-no-repeat align-top transition duration-200 motion-reduce:transition-none checked:border-blue-600 checked:bg-blue-600 checked:after:absolute checked:after:ml-[5px] checked:after:mt-px checked:after:block checked:after:h-[9px] checked:after:w-[5px] checked:after:rotate-45 checked:after:border-2 checked:after:border-t-0 checked:after:border-l-0 checked:after:border-solid checked:after:border-white checked:after:bg-transparent checked:after:content-[''] focus:outline-none group-data-[te-select-option-text-ref]:mr-2.5 dark:bg-zinc-700 dark:checked:bg-blue-500"
        data-te-class-select-option-group-label="underline underline-offset-1 font-bold uppercase text-xs flex flex-row items-center w-max px-4 truncate bg-transparent text-black select-none dark:text-gray-300"
        data-te-class-select-dropdown-container="min-w-max"
        {{ $attributes }}>
        {{ $slot }}
    </select>
</div>
