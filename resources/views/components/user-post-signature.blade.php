<div {{ $attributes->merge(['class' => 'flex items-center text-left']) }}>
    <img src="{{ $user->profile_photo_url }}"
         alt="{{ $user->full_name }}" class="hidden md:block rounded-full mr-2 w-10 h-10 border border-[#7F9CF5]">
    <div>
        <div @class(['flex space-x-4' => isset($company)])>
            <h2 class="font-bold text-sm md:text-base text-gray-800">
                {{ $user->full_name }}
                @if(!isset($company) && (!isset($email) || $email))
                    <span class="font-thin text-xs">{{ '<'.$user->email.'>' }}</span>
                @endif
            </h2>
            @if(isset($company))
                <livewire:company-rating :$company :static="true" :review="false" :$user :wire:key="$user->id" />
            @endif
        </div>
        <p class="text-xs text-gray-500">
            <span>{{ $user->company->name }}</span>
            @if(isset($user->department))
                <span class="hidden md:inline-block">&nbsp;|&nbsp;&nbsp;{{ $user->department->name }}</span>
            @endif
            @if(isset($user->position))
                <span class="inline-block">&nbsp;|&nbsp;&nbsp;{{ $user->position->name }}</span>
            @endif
        </p>
    </div>
</div>
