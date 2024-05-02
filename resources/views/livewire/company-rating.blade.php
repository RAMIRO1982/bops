<div class="flex flex flex-row-reverse" x-data="{ open: false }">
    @php
        $rating = 1;
    @endphp
    <div class="flex flex-col">
        <div class="flex flex-row">
            <div
                class="text-xs mr-1 font-bold mt-1 {{ is_int($companyRating) ? 'ml-3' : '' }}">{{ is_int($companyRating) ? $companyRating : number_format($companyRating, 1, '.') }}</div>
            <div class="flex flex-row text-right">
                @while($rating <= $stars)
                    <x-full-star :starColor="$starColor" :starBorderColor="$starBorderColor" :rating="$rating"
                                 :checked="true" :userRating="isset($userRating)"/>
                    @php $rating++ @endphp
                @endwhile

                @if($rating <= 5 && ($stars - ($rating - 1)) >= 0.5)
                    <x-half-star :starColor="$starColor" :starBorderColor="$starBorderColor" :rating="$rating"
                                 :checked="true" :userRating="isset($userRating)"/>
                    @php $rating++ @endphp
                @endif

                @while($rating <= 5)
                    <x-full-star :rating="$rating" :checked="false" :userRating="isset($userRating)"/>
                    @php $rating++ @endphp
                @endwhile
            </div>
        </div>
        <div class="text-xs font-bold mt-1 text-right">{{ $this->company->ratings->count() }} {{ __('reviews') }}</div>
    </div>
</div>
