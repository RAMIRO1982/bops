<?php

namespace App\Jobs;

use App\Models\SupplierRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class PostToLinkedInJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public SupplierRequest $supplierRequest;

    public $linkedinCompanyId;

    public function __construct(SupplierRequest $supplierRequest, $linkedinCompanyId)
    {
        $this->supplierRequest = $supplierRequest;
        $this->linkedinCompanyId = $linkedinCompanyId;
    }

    public function handle(): void
    {
        $tokenData = \DB::table('linkedin_tokens')->first();

        // Verificar si el token es válido
        if (! $tokenData || now()->greaterThan($tokenData->expires_at)) {
            \Log::error('No se encontró un token de LinkedIn válido.');

            return;
        }

        $title = SupplierRequest::toBold($this->supplierRequest->required_product);
        if ($this->supplierRequest->coverages->count() > 0) {
            $title .= ' '.__('in').' '.implode(', ', $this->supplierRequest->coverages->map(fn ($coverage) => SupplierRequest::toBold($coverage->coverageable->name))->toArray());
        }

        $activity = '';
        if ($this->supplierRequest->activities->count() > 0) {
            $activity = "\n📌 ".__('Seeking').': ';
            $activity .= implode(', ', $this->supplierRequest->activities->map(fn ($activity) => SupplierRequest::toBold($activity->description))->toArray());
        }

        $segments = '';
        if ($this->supplierRequest->segments->count() > 0) {
            $segments = "\n🔖 ".__('Categories').': ';
            $segments .= implode(', ', $this->supplierRequest->segments->map(fn ($segment) => SupplierRequest::toBold($segment->name))->toArray());
        }

        $deadline = '⏳ '.__('Ends').': '.SupplierRequest::toBold($this->supplierRequest->closed_at->format('d/m/Y'));

        $hashtags = '';
        if ($this->supplierRequest->coverages->count() > 0) {
            $hashtags .= '#'.implode(' #', $this->supplierRequest->coverages->map(fn ($coverage) => ucfirst(\Str::camel(\Str::replace(' ', '', ucwords($coverage->coverageable->name)))))->toArray());
        }

        if ($this->supplierRequest->segments->count() > 0) {
            $hashtags .= ' #'.implode(' #', $this->supplierRequest->segments->map(fn ($segment) => ucfirst(\Str::camel(\Str::replace(' ', '', ucwords($segment->name)))))->toArray());
        }

        if ($this->supplierRequest->activities->count() > 0) {
            $hashtags .= ' #'.implode(' #', $this->supplierRequest->activities->map(fn ($activity) => ucfirst(\Str::camel(\Str::replace(' ', '', ucwords($activity->description)))))->toArray());
        }

        $message = "
                🔍 {$title}
                {$activity}
                {$segments}

                {$deadline}

                🚀 ".__('Apply now').": {$this->supplierRequest->sellerCommunityShortUrl->default_short_url}

                {$hashtags}
            ";

        $response = \Http::withToken($tokenData->access_token)->post('https://api.linkedin.com/v2/ugcPosts', [
            'author' => 'urn:li:organization:'.$this->linkedinCompanyId,
            'lifecycleState' => 'PUBLISHED',
            'specificContent' => [
                'com.linkedin.ugc.ShareContent' => [
                    'shareCommentary' => [
                        'text' => $message,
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
