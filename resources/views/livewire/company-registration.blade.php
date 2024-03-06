<div x-data="" @click.outside="$wire.clearCompanies()" @keydown.escape.prevent.stop="$wire.clearCompanies()">
    <x-input id="company" class="block mt-1 w-full" type="text" name="company" :value="old('company')"
             wire:keyup.debounce="search" wire:model="companyName" autofocus autocomplete="off"
        @class([
           'border-red-500 rounded-md shadow-sm w-full mt-1' => $errors->has('industry_id'),
           'border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full mt-1 block' => !$errors->has('industry_id'),
        ]) />
    <x-input type="hidden" name="company_id" :value="old('company_id') ?? $companyId"
             wire:model="companyId"/>
    <div
        class="relative rounded-md focus-within:ring-indigo-500 focus:ring-indigo-500 shadow-sm">
        @if(count($companies) > 0)
            <div
                class="absolute left-0 max-w-xs w-full max-h-60 mt-2 z-10 origin-top-right overflow-auto bg-white border border-gray-200 rounded-md shadow-md outline-none">
                <ul class="divide-y divide-gray-100">
                    @foreach($companies as $company)
                        <li class="flex items-center cursor-default justify-between gap-2 w-full px-4 py-2 text-sm text-gray-600 hover:bg-cyan-500/10 hover:text-gray-900">
                            <a href="#"
                               wire:click.prevent="$dispatch('set-company-id', { id: '{{ $company->id }}', name: '{{ $company->name }}' });"
                               wire:keydown.enter="$dispatch('set-company-id', { id: '{{ $company->id }}', name: '{{ $company->name }}' })"
                               class="block flex items-center transition easy-in-out duration-100 px-3 py-1 text-sm">{{ $company->name }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
</div>
