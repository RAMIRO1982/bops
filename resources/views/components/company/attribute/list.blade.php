<div class="flex flex-col pt-1.5 pb-2">
    <dt class="mb-1 text-[#336699] md:text-md ">{{ __($attributeName) }}:</dt>
    <ul class="max-w-md space-y-1 list-inside uppercase">
        @foreach($elements as $element)
            <li class="flex items-center space-x-1">
                <x-icons.check-circle class="text-[#336699]"/>
                <dd class="font-semibold text-sm text-[#336699]">{{ $element['name'] }}</dd>
            </li>
        @endforeach
    </ul>
</div>
