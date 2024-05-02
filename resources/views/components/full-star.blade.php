@props([
    'starColor' => 'none',
    'starBorderColor' => '#b2ad29',
    'userRating',
    'checked',
    'rating'
])

@auth
    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
         fill="{{ $starColor }}" {{ $attributes->class(['w-5 h-5 cursor-pointer']) }} viewBox="0 0 36 36"
         checked="{{ $checked }}" user-rating="{{ $userRating }}"
         preserveAspectRatio="xMidYMid meet" @mouseenter="hoverStars" @mouseleave="restoreStars"
         wire:click="rate({{ $rating }})"
    >
        <path class=" clr-i-solid clr-i-solid-path-1"
              d="M34,16.78a2.22,2.22,0,0,0-1.29-4l-9-.34a.23.23,0,0,1-.2-.15L20.4,3.89a2.22,2.22,0,0,0-4.17,0l-3.1,8.43a.23.23,0,0,1-.2.15l-9,.34a2.22,2.22,0,0,0-1.29,4l7.06,5.55a.23.23,0,0,1,.08.24L7.35,31.21a2.22,2.22,0,0,0,3.38,2.45l7.46-5a.22.22,0,0,1,.25,0l7.46,5a2.2,2.2,0,0,0,2.55,0,2.2,2.2,0,0,0,.83-2.4l-2.45-8.64a.22.22,0,0,1,.08-.24Z"
              stroke="{{ $starBorderColor }}" stroke-width="2"/>
        <rect x="0" y="0" width="36" height="36" fill-opacity="0"/>
    </svg>
@else
    <x-not-logged-in-modal>
        <x-slot:button>
            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                 fill="{{ $starColor }}" {{ $attributes->class(['w-5 h-5 cursor-pointer']) }} viewBox="0 0 36 36"
                 checked="{{ $checked }}" user-rating="{{ $userRating }}"
                 preserveAspectRatio="xMidYMid meet" @mouseenter="hoverStars" @mouseleave="restoreStars"
            >
                <path class=" clr-i-solid clr-i-solid-path-1"
                      d="M34,16.78a2.22,2.22,0,0,0-1.29-4l-9-.34a.23.23,0,0,1-.2-.15L20.4,3.89a2.22,2.22,0,0,0-4.17,0l-3.1,8.43a.23.23,0,0,1-.2.15l-9,.34a2.22,2.22,0,0,0-1.29,4l7.06,5.55a.23.23,0,0,1,.08.24L7.35,31.21a2.22,2.22,0,0,0,3.38,2.45l7.46-5a.22.22,0,0,1,.25,0l7.46,5a2.2,2.2,0,0,0,2.55,0,2.2,2.2,0,0,0,.83-2.4l-2.45-8.64a.22.22,0,0,1,.08-.24Z"
                      stroke="{{ $starBorderColor }}" stroke-width="2"/>
                <rect x="0" y="0" width="36" height="36" fill-opacity="0"/>
            </svg>
        </x-slot:button>
        <x-slot:message>{{ __('To rate a company on the platform you must be registered') }}</x-slot:message>
    </x-not-logged-in-modal>
@endauth


