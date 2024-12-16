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
        if (!$tokenData || now()->greaterThan($tokenData->expires_at)) {
            // Manejar el caso donde el token es inválido o ha expirado
            return;
        }

        // Publicar usando el access token
        $organizationId = env('LINKEDIN_COMPANY_ID'); // Asegúrate de usar tu propio ID de organización
        $response = \Http::withToken($tokenData->access_token)->post('https://api.linkedin.com/v2/ugcPosts', [
            'author' => 'urn:li:organization:' . $organizationId,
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
            // Manejar errores aquí, por ejemplo, registrar
            \Log::error('Error al publicar en LinkedIn: ' . $response->body());
        }
    }
}
