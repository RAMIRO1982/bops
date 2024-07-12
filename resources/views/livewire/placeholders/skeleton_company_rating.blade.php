<div>
    <div class="flex flex-row-reverse">
        <div class="animate-pulse flex flex-row text-right">
            @for($rating = 0; $rating < 5; $rating++)
                <x-full-star starColor="#d1d5db" :$rating checked="true"
                             starBorderColor="#9ca3af" userRating="false"/>
            @endfor
        </div>
    </div>
</div>
