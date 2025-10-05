<?php



namespace Tests\Feature;

use App\Models\Url;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UrlShortenerTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_can_create_a_shortened_url()
    {
        $response = $this->postJson('/api/v1/urls', [
            'url' => 'https://example.com/very-long-url',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'original_url',
                    'short_code',
                    'short_url',
                    'clicks',
                    'expires_at',
                    'created_at',
                ],
            ]);

        $this->assertDatabaseHas('urls', [
            'original_url' => 'https://example.com/very-long-url',
        ]);
    }

    /** @test */
    public function it_validates_url_format()
    {
        $response = $this->postJson('/api/v1/urls', [
            'url' => 'not-a-valid-url',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['url']);
    }

    /** @test */
    public function it_can_create_url_with_expiration()
    {
        $response = $this->postJson('/api/v1/urls', [
            'url' => 'https://example.com/test',
            'expires_in_days' => 7,
        ]);

        $response->assertStatus(201);
        
        $url = Url::first();
        $this->assertNotNull($url->expires_at);
    }

    /** @test */
    public function it_can_retrieve_url_by_short_code()
    {
        $url = Url::factory()->create();

        $response = $this->getJson("/api/v1/urls/{$url->short_code}");

        $response->assertStatus(200)
            ->assertJson([
                'data' => [
                    'short_code' => $url->short_code,
                    'original_url' => $url->original_url,
                ],
            ]);
    }

    /** @test */
    public function it_returns_404_for_non_existent_short_code()
    {
        $response = $this->getJson('/api/v1/urls/invalid');

        $response->assertStatus(404);
    }

    /** @test */
    public function it_redirects_to_original_url()
    {
        $url = Url::factory()->create([
            'original_url' => 'https://example.com',
        ]);

        $response = $this->get("/s/{$url->short_code}");

        $response->assertRedirect('https://example.com');
    }

    /** @test */
    public function it_increments_click_count_on_redirect()
    {
        $url = Url::factory()->create(['clicks' => 0]);

        $this->get("/s/{$url->short_code}");

        $this->assertEquals(1, $url->fresh()->clicks);
    }

    /** @test */
    public function it_can_get_url_statistics()
    {
        $url = Url::factory()->create(['clicks' => 10]);

        $response = $this->getJson("/api/v1/urls/{$url->short_code}/stats");

        $response->assertStatus(200)
            ->assertJson([
                'short_code' => $url->short_code,
                'clicks' => 10,
            ]);
    }

    /** @test */
    public function it_does_not_show_expired_urls()
    {
        $url = Url::factory()->create([
            'expires_at' => now()->subDay(),
        ]);

        $response = $this->getJson("/api/v1/urls/{$url->short_code}");

        $response->assertStatus(404);
    }
}