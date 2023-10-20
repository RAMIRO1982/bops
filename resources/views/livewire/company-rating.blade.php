<div class="flex" x-data="{ open: false }">
    @php
        $rating = 1;
        $stars = isset($userRating) ? $userRating : $companyRating
    @endphp
    <div class="flex flex-col">
        <div class="flex flex-row text-right">
            <div
                class="text-xs mr-1 font-bold mt-1 {{ is_int($stars) ? 'ml-3' : '' }}">{{ is_int($stars) ? $stars : number_format($stars, 2, ',') }}</div>
            <div class="flex flex-row text-right">
                @while($rating <= $stars)
                    <x-full-star :starColor="$starColor" :starBorderColor="$starBorderColor" :rating="$rating"
                                 :checked="true" :userRating="isset($userRating)"/>
                    @php $rating++ @endphp
                @endwhile

                @if($rating <= 5 && ($stars - ($rating - 1)) > 0.5)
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
        <div class="text-xs font-bold mt-1 text-right">{{ $this->company->ratings->count() }} valoraciones</div>
    </div>
</div>
<script>
    function rateCompany(e) {
        @auth
        let rating = e.target.getAttribute('data-rating');
        let company = e.target.getAttribute('data-company');
        let user = e.target.getAttribute('data-user');

        @endauth
    }
</script>

