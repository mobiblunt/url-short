<?php


namespace App\Services;

use App\Contracts\UrlShortenerInterface;
use App\Models\Url;
use Carbon\Carbon;
use Illuminate\Support\Str;

class UrlShortenerService implements UrlShortenerInterface
{
    private const SHORT_CODE_LENGTH = 6;
    private const MAX_GENERATION_ATTEMPTS = 10;

    /**
     * Generate a unique short code
     * 
     * KISS Principle: Simple random string generation
     */
    public function generateShortCode(int $length = self::SHORT_CODE_LENGTH): string
    {
        $attempts = 0;
        
        do {
            $code = Str::random($length);
            $attempts++;
            
            if ($attempts >= self::MAX_GENERATION_ATTEMPTS) {
                // Increase length if too many collisions
                $length++;
                $attempts = 0;
            }
        } while ($this->shortCodeExists($code));

        return $code;
    }

    /**
     * Check if short code exists
     * 
     * Single Responsibility Principle: One method, one purpose
     */
    public function shortCodeExists(string $code): bool
    {
        return Url::where('short_code', $code)->exists();
    }

    /**
     * Create a shortened URL
     * 
     * DRY Principle: Centralized URL creation logic
     */
    public function create(string $originalUrl, ?int $expiresInDays = null): Url
    {
        $shortCode = $this->generateShortCode();
        
        $data = [
            'original_url' => $originalUrl,
            'short_code' => $shortCode,
        ];

        if ($expiresInDays) {
            $data['expires_at'] = Carbon::now()->addDays($expiresInDays);
        }

        return Url::create($data);
    }

    /**
     * Find URL by short code
     * 
     * Single Responsibility Principle: Retrieval logic separated
     */
    public function findByShortCode(string $code): ?Url
    {
        return Url::where('short_code', $code)->active()->first();
    }
}