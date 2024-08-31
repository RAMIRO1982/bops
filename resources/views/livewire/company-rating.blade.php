<div @class(['flex flex-row-reverse', 'cursor-default' => $static, 'cursor-pointer' => !$static])>
    <div class="flex flex-col">
        <div @class(['flex', 'flex-row' => $widget === 'small', 'flex-col' => $widget === 'big' ])>
            @if($companyRating > 0)
                <div
                    @class([
                        'font-bold text-[#336699]',
                        'text-xs mr-1.5 mt-1' => $widget === 'small',
                        'text-7xl text-center' => $widget === 'big',
                    ])>{{ number_format($companyRating, 1, '.') }}</div>
            @endif
            <div @class(['flex flex-row', 'text-right' => $widget === 'small', 'text-center' => $widget === 'big' ])>
                @for($rating = 0; $rating < 5; $rating++)
                    @if(($stars - $rating) >= 1)
                        <x-full-star :starColor="isset($userRating) ? '#38BDF8' : '#f7da47'" :$rating checked="true"
                                     :starBorderColor="isset($userRating) ? '#1095ce' : '#938d13'"
                                     :userRating="isset($userRating)" wire:key="{{ $rating }}-full"/>
                    @elseif(($stars - $rating) >= 0.5)
                        <x-half-star :starColor="isset($userRating) ? '#38BDF8' : '#f7da47'" :$rating checked="true"
                                     :starBorderColor="isset($userRating) ? '#1095ce' : '#938d13'"
                                     :userRating="isset($userRating)" wire:key="{{ $rating }}-half"/>
                    @else
                        <x-full-star starColor="none" :$rating checked="false" :starBorderColor="isset($userRating) ? '#1095ce' : '#938d13'"
                                     :userRating="isset($userRating)" wire:key="{{ $rating }}-full"/>
                    @endif
                @endfor
            </div>
        </div>
        @if(isset($this->company) && $type == 'general' && $review)
            <div class="text-xs font-bold mt-1 text-right text-[#336699]">{{ $this->company->reviews()->count() }} {{ __('reviews') }}</div>
        @endif
    </div>
</div>
