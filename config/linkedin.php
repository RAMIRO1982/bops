<?php

return [
    'client_id' => env('LINKEDIN_CLIENT_ID'),
    'client_secret' => env('LINKEDIN_CLIENT_SECRET'),
    'redirect_uri' => config('app.url').'/auth/linkedin/callback',
    'company_id' => env('LINKEDIN_COMPANY_ID'),
];
