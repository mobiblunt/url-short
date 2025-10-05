<?php



namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UrlResource extends JsonResource
{
    /**
     * Transform the resource into an array
     * 
     * DRY Principle: Centralized response formatting
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'original_url' => $this->original_url,
            'short_code' => $this->short_code,
            'short_url' => $this->buildShortUrl(),
            'clicks' => $this->clicks,
            'expires_at' => $this->expires_at?->toIso8601String(),
            'is_expired' => $this->isExpired(),
            'created_at' => $this->created_at->toIso8601String(),
        ];
    }

    /**
     * Build the complete short URL
     * 
     * KISS Principle: Simple URL construction
     */
    private function buildShortUrl(): string
    {
        return url("/s/{$this->short_code}");
    }
}