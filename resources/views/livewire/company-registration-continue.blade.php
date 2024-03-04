<div>
    @if($showModal === true)
        @include('livewire.partials.company.registration.reminder')
    @endif
    @if($showModal === 2)
        @include('livewire.partials.company.registration.form-2')
    @endif
    @if($showModal === 3)
        @include('livewire.partials.company.registration.form-3')
    @endif
</div>
