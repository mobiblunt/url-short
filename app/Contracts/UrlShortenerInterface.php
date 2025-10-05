<?php



namespace App\Contracts;

use App\Models\Url;

interface UrlShortenerInterface
{
    /**
     * Generate a unique short code
     */
    public function generateShortCode(int $length = 6): string;

    /**
     * Check if short code exists
     */
    public function shortCodeExists(string $code): bool;

    /**
     * Create a shortened URL
     */
    public function create(string $originalUrl, ?int $expiresInDays = null): Url;

    /**
     * Find URL by short code
     */
    public function findByShortCode(string $code): ?Url;
}