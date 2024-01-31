<div>
    @if($showModal === true)
        @include('livewire.registration-reminder')
    @endif
    @if($showModal === 2)
        @include('livewire.registration-form-2')
    @endif
</div>
