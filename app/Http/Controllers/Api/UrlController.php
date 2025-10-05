<?php


namespace App\Http\Controllers\Api;

use App\Contracts\UrlShortenerInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\ShortenUrlRequest;
use App\Http\Resources\UrlResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class UrlController extends Controller
{
    /**
     * Dependency Injection (SOLID - Dependency Inversion Principle)
     * Controller depends on abstraction, not concrete implementation
     */
    public function __construct(
        private UrlShortenerInterface $urlShortener
    ) {}

    /**
     * Create a shortened URL
     * 
     * Single Responsibility: Only handles HTTP logic
     */
    public function store(ShortenUrlRequest $request): JsonResponse
    {
        $url = $this->urlShortener->create(
            $request->input('url'),
            $request->input('expires_in_days')
        );

        return (new UrlResource($url))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * Get URL details by short code
     */
    public function show(string $code): JsonResponse
    {
        $url = $this->urlShortener->findByShortCode($code);

        if (!$url) {
            return response()->json([
                'message' => 'URL not found or has expired',
            ], Response::HTTP_NOT_FOUND);
        }

        return (new UrlResource($url))
            ->response();
    }

    /**
     * Redirect to original URL and track click
     */
    public function redirect(string $code)
    {
        $url = $this->urlShortener->findByShortCode($code);

        if (!$url) {
            abort(Response::HTTP_NOT_FOUND, 'URL not found or has expired');
        }

        // Track the click
        $url->incrementClicks();

        return redirect($url->original_url);
    }

    /**
     * Get URL statistics
     */
    public function stats(string $code): JsonResponse
    {
        $url = $this->urlShortener->findByShortCode($code);

        if (!$url) {
            return response()->json([
                'message' => 'URL not found',
            ], Response::HTTP_NOT_FOUND);
        }

        return response()->json([
            'short_code' => $url->short_code,
            'clicks' => $url->clicks,
            'created_at' => $url->created_at->toIso8601String(),
            'expires_at' => $url->expires_at?->toIso8601String(),
            'is_expired' => $url->isExpired(),
        ]);
    }
}