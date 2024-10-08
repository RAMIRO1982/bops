<div
    id="companies"
    x-cloak
    x-data="{
        company_id: '{{ old('company_id') }}',
        company_name: '{{ old('company_name') }}',
        init() {
            let bootSelect2 = () => {
                let selections = [this.value]
                $(this.$refs.companies).select2({
                    tags: true,
                    ajax: {
                        url: '{{ config('app.url') }}/api/companies',
                        dataType: 'json',
                        delay: 250,
                        data: function (params) {
                            return {
                                name: params.term,
                            };
                        },
                        processResults: function (data) {
                            return {
                                results: data,
                            };
                        },
                        cache: true,
                    }
                });

                if (this.company_id && this.company_name) {
                    let option = new Option(this.company_name, this.company_id, true, true);
                    $(this.$refs.companies).append(option).trigger('change');
                }
            }

            let refreshSelect2 = () => {
                $(this.$refs.companies).select2('destroy')
                this.$refs.companies.innerHTML = ''
                bootSelect2()
            }

            bootSelect2()

            $(this.$refs.companies).on('change', () => {
                let currentSelection = $(this.$refs.companies).select2('data')
                this.company_id = currentSelection[0].id
                $('input[name=company_name]').val(currentSelection[0].text);

                if(isNaN(this.company_id)) {
                    $dispatch('choose-industry');
                } else {
                    $dispatch('hide-industry');
                }
            })

            this.$watch('this.company_id', () => refreshSelect2())
        },
    }"
    class="w-full h-11"
>
    <select x-ref="companies" class="w-full" name="company_id"></select>
    <input type="hidden" name="company_name" value="{{ old('company_name') }}">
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
