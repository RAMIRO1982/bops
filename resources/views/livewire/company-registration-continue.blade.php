<div>
    @if($showModal === true)
        @include('livewire.partials.company.registration.reminder')
    @endif
    @if($showModal === 2)
        @livewire('company-registration2')
    @endif
    @if($showModal === 3)
        @include('livewire.partials.company.registration.form-3')
    @endif
    @if($showModal === 4)
        @include('livewire.partials.company.registration.form-4')
    @endif
    @if($showModal === 5)
        @include('livewire.partials.company.registration.form-5')
    @endif
</div>
