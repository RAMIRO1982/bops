<div {{ $attributes->merge(['class' => 'flex items-center text-left']) }}>
    <img src="{{ $user->profile_photo_url }}"
         alt="{{ $user->full_name }}" class="hidden md:block rounded-full mr-2 size-8 border border-[#7F9CF5]">
    <div>
        <div @class(['flex space-x-4' => isset($company)])>
            <flux:heading>
                {{ $user->full_name }}
                @if(!isset($company) && (!isset($email) || $email))
                    <span class="font-thin text-xs">{{ '<'.$user->email.'>' }}</span>
                @endif
            </flux:heading>
            @if(isset($company))
                <livewire:company-rating :$company :static="true" :review="false" :$user :wire:key="$user->id" />
            @endif
        </div>
        <flux:subheading class="text-xs">
            <span>{{ $user->company->name }}</span>
            @if(isset($user->department))
                <span class="hidden md:inline-block">&nbsp;|&nbsp;&nbsp;{{ $user->department->name }}</span>
            @endif
            @if(isset($user->position))
                <span class="inline-block">&nbsp;|&nbsp;&nbsp;{{ $user->position->name }}</span>
            @endif
        </flux:subheading>
    </div>
</div>
