<?php

if (! function_exists('addHttpIfNeeded')) {
    function addHttpIfNeeded($url)
    {
        if (! str_starts_with($url, 'http://') && ! str_starts_with($url, 'https://')) {
            return 'http://'.$url;
        }

        return $url;
    }
}
