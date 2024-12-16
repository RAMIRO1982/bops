<?php

use App\Models\Company;
use Illuminate\Support\Collection;
use Livewire\Volt\Component;

new class extends Component {

    public string $search = '';
    public ?Collection $companies = null;

    public function updatedSearch($value): void
    {
        if (empty($value)) {
            $this->companies = null;
            return;
        }

        $this->companies = Company::where('confirmed', true)
            ->where('name', 'like', "%$value%")
            ->orWhere('description', 'like', "%$value%")
            ->orWhere('differential', 'like', "%$value%")
            ->orWhereHas('segments', function ($query) use ($value) {
                $query->where('name', 'like', "%$value%");
            })
            ->orWhereHas('locations', function ($query) use ($value) {
                $query->where('name', 'like', "%$value%");
            })
            ->orWhereHas('activities', function ($query) use ($value) {
                $query->where('description', 'like', "%$value%");
            })
            ->orWhereHas('coverages.coverageable', function ($query) use ($value) {
                $query->where('name', 'like', "%$value%");
            })
            ->orWhereHas('certifications', function ($query) use ($value) {
                $query->where('name', 'like', "%$value%");
            })
            ->orWhereHas('segments.keywords', function ($query) use ($value) {
                $query->where('name', 'like', "%$value%");
            })
            ->orWhereHas('segments.industry', function ($query) use ($value) {
                $query->where('name', 'like', "%$value%");
            })
            ->orderByRaw('ISNULL(logo)')
            ->orderByRaw('LOWER(name)')
            ->get();
    }

    public function closeModal(): void
    {
        Flux::modal('search-companies')->close();
        $this->reset(['search', 'companies']);
    }

    public function selectCompany($id): void
    {
        $this->dispatch('add-filter', $id, 'companies', 'Company');
        $this->closeModal();
    }
}
?>

<div>
    <flux:modal.trigger name="search-companies">
        <div class="relative w-full">
            <div class="absolute flex justify-start items-center inset-0 pl-5">
                <flux:icon.magnifying-glass class="!text-zinc-500"/>
            </div>
            <input type="search"
                   class="block md:w-[490px] h-14 pl-14 border border-gray-300 rounded-full shadow-md placeholder:text-sm"
                   placeholder="{{ __('Company Search:') . ' ' . __('name, services or characteristics') }}...">
        </div>
    </flux:modal.trigger>

    <flux:modal name="search-companies" class="md:w-[32rem] space-y-6" :closable="false">
        <div>
            <flux:input wire:model.live.debounce="search" icon="magnifying-glass" :placeholder="__('Search companies')"/>
        </div>

        <flux:separator/>

        @if($this->companies === null)
            <div class="flex flex-col items-center justify-center space-y-4">
                <div class="text-4xl">🔍</div>
                <flux:icon.loading wire:loading />
                <flux:subheading>{{ __('Search results will appear here.') }}</flux:subheading>
            </div>
        @else
            <div class="space-y-4">
                @foreach($this->companies as $company)

                    <flux:card class="flex flex-row items-center justify-start space-x-4 cursor-pointer !bg-gray-50 hover:!bg-blue-100 shadow-md"
                               x-on:click="$wire.selectCompany({{ $company->id }})">
                            @if($company->logo)
                            <div class="flex items-center justify-center w-12 h-12 rounded-lg">
                                <div class="flex justify-center items-center size-28">
                                    <img src="{{ Storage::disk('s3')->url($company->logo) }}" alt="" />
                                </div>
                            </div>
                            @else
                            <div class="flex items-center justify-center w-12 h-12 rounded-lg bg-gray-200">
                                <div class="flex justify-center items-center size-28 ">
                                    <flux:icon.building-storefront class="!text-zinc-500"/>
                                </div>
                            </div>
                            @endif
                        <div>
                            <flux:heading>{{ $company->name }}</flux:heading>
                            <flux:subheading>{{ Str::limit($company->description, 200, '...') }}</flux:subheading>
                        </div>
                    </flux:card>
                @endforeach
            </div>
        @endif
        <div class="flex items-center cursor-default justify-center gap-2 w-full px-3 py-2 text-sm bg-blue-600 text-white font-bold hover:bg-blue-500">
            <a type="button" href="#"
               wire:click="closeModal; $dispatch('show-supplier-request-modal')"
               class="block flex items-center transition easy-in-out duration-100 py-1 text-sm">
                <div class="text-center">
                    <p>{{ __('Can\'t find what you need?') }}</p>
                    <p>{{ __('Try') }} <span
                            class="underline underline-offset-2 font-bold capitalize">{{ __('Request a supplier') }}</span>
                    </p>
                </div>
            </a>
        </div>
    </flux:modal>
</div>
