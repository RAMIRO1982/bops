<div class="flex flex-col justify-center space-y-1 pt-3">
    <flux:heading>{{ __($attributeName) }}:</flux:heading>
    <ul class="max-w-md space-y-1 list-inside">
        @foreach($elements as $element)
            <li class="flex items-center space-x-1">
                <flux:icon.check-circle/>
                <flux:subheading>{{ $element['name'] }}</flux:subheading>
            </li>
        @endforeach
    </ul>
</div>
