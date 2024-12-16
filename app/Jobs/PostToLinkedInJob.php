<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class PostToLinkedInJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(): void
    {
        $tokenData = \DB::table('linkedin_tokens')->first();

        // Verificar si el token es válido
        if (! $tokenData || now()->greaterThan($tokenData->expires_at)) {
            \Log::error('No se encontró un token de LinkedIn válido.');

            return;
        }

        \Log::info('urn:li:organization:'.config('linkedin.company_id'));

        $response = \Http::withToken($tokenData->access_token)->post('https://api.linkedin.com/v2/ugcPosts', [
            'author' => 'urn:li:organization:'.config('linkedin.company_id'),
            'lifecycleState' => 'PUBLISHED',
            'specificContent' => [
                'com.linkedin.ugc.ShareContent' => [
                    'shareCommentary' => [
                        'text' => '¡Tu mensaje automatizado aquí!',
                    ],
                    'shareMediaCategory' => 'NONE',
                ],
            ],
            'visibility' => [
                'com.linkedin.ugc.MemberNetworkVisibility' => 'PUBLIC',
            ],
        ]);

        if ($response->failed()) {
            \Log::error('Error al publicar en LinkedIn: '.$response->body());
        }
    }
}
