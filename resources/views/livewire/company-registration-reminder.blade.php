<div>
    @if($activeForm === 1)
        <livewire:company-registration1 :reminder="$showReminder" :purchasingSegments="$segments"/>
    @endif
    @if($activeForm === 2)
        @livewire('company-registration2', ['reminder' => $showReminder])
    @endif
    @if($activeForm === 3)
        <livewire:company-registration3 :reminder="$showReminder" :$coverages/>
    @endif
    @if($activeForm === 4)
        @livewire('company-registration4', ['reminder' => $showReminder])
    @endif
    @if($activeForm === 5)
        @livewire('company-registration5', ['reminder' => $showReminder])
    @endif
    @if($activeForm === 6)
        @livewire('company-registration6', ['reminder' => $showReminder])
    @endif
</div>
