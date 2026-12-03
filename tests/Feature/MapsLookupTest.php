<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\MapsLookupService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

class MapsLookupTest extends TestCase
{
    use RefreshDatabase;

    public function test_lookup_falls_back_to_openstreetmap_when_google_api_key_is_empty(): void
    {
        config(['services.google_places.key' => '']);

        Http::fake([
            'https://nominatim.openstreetmap.org/reverse*' => Http::response([
                'name' => 'Keraton Kasepuhan',
                'display_name' => 'Jl. Kasepuhan No.43, Kota Cirebon, Jawa Barat',
                'address' => [
                    'city' => 'Kota Cirebon',
                ],
            ], 200),
        ]);

        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->postJson(route('admin.maps.lookup'), [
                'query' => '-6.7261, 108.5709',
                'type' => 'destination',
            ])
            ->assertOk()
            ->assertJsonPath('source', 'openstreetmap')
            ->assertJsonPath('data.title', 'Keraton Kasepuhan')
            ->assertJsonPath('data.region', 'Kota Cirebon');
    }

    public function test_lookup_fetches_place_data_from_google_maps_url_and_saves_webp_image(): void
    {
        Storage::fake('public');
        config(['services.google_places.key' => 'test-google-key']);

        $pngImage = $this->createTinyPngBytes();

        Http::fake([
            'https://maps.googleapis.com/maps/api/place/textsearch/json*' => Http::response([
                'status' => 'OK',
                'results' => [
                    ['place_id' => 'place-kasepuhan-123'],
                ],
            ], 200),
            'https://maps.googleapis.com/maps/api/place/details/json*' => Http::response([
                'status' => 'OK',
                'result' => [
                    'name' => 'Keraton Kasepuhan',
                    'formatted_address' => 'Jl. Kasepuhan No.43, Kesepuhan, Kec. Lemahwungkuk, Kota Cirebon, Jawa Barat 45114',
                    'geometry' => [
                        'location' => [
                            'lat' => -6.726123,
                            'lng' => 108.570912,
                        ],
                    ],
                    'opening_hours' => [
                        'weekday_text' => ['Senin: 08.00–18.00', 'Selasa: 08.00–18.00'],
                    ],
                    'address_components' => [
                        ['long_name' => 'Kota Cirebon', 'types' => ['administrative_area_level_2']],
                    ],
                    'photos' => [
                        ['photo_reference' => 'photo-ref-1'],
                    ],
                ],
            ], 200),
            'https://maps.googleapis.com/maps/api/place/photo*' => Http::response($pngImage, 200, [
                'Content-Type' => 'image/png',
            ]),
        ]);

        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)
            ->postJson(route('admin.maps.lookup'), [
                'query' => 'https://www.google.com/maps/place/Keraton+Kasepuhan/@-6.7261,108.5709,17z/data=!3m1!4b1',
                'type' => 'destination',
            ]);

        $response->assertOk()
            ->assertJsonPath('source', 'google_places')
            ->assertJsonPath('latitude', -6.726123)
            ->assertJsonPath('longitude', 108.570912)
            ->assertJsonPath('data.title', 'Keraton Kasepuhan')
            ->assertJsonPath('data.region', 'Kota Cirebon')
            ->assertJsonPath('data.opening_hours', 'Senin: 08.00–18.00; Selasa: 08.00–18.00');

        $imagePath = $response->json('data.image');
        $this->assertNotNull($imagePath);
        $this->assertStringStartsWith('destinations/', $imagePath);
        $this->assertStringEndsWith('.webp', $imagePath);
        Storage::disk('public')->assertExists($imagePath);
    }

    public function test_parse_input_extracts_coordinates_and_place_query(): void
    {
        $service = app(MapsLookupService::class);

        $fromPlaceUrl = $service->parseInput(
            'https://www.google.com/maps/place/Gua+Sunyaragi/@-6.7361,108.5432,17z'
        );

        $this->assertSame(-6.7361, $fromPlaceUrl['latitude']);
        $this->assertSame(108.5432, $fromPlaceUrl['longitude']);
        $this->assertSame('Gua Sunyaragi', $fromPlaceUrl['place_query']);

        $fromCoords = $service->parseInput('-6.7261, 108.5709');
        $this->assertSame(-6.7261, $fromCoords['latitude']);
        $this->assertSame(108.5709, $fromCoords['longitude']);
        $this->assertNull($fromCoords['place_query']);

        $fromName = $service->parseInput('Keraton Kanoman Cirebon');
        $this->assertNull($fromName['latitude']);
        $this->assertNull($fromName['longitude']);
        $this->assertSame('Keraton Kanoman Cirebon', $fromName['place_query']);
    }

    public function test_parse_input_rejects_empty_query(): void
    {
        $this->expectException(RuntimeException::class);

        app(MapsLookupService::class)->parseInput('   ');
    }

    private function createTinyPngBytes(): string
    {
        $image = imagecreatetruecolor(10, 10);
        ob_start();
        imagepng($image);
        $bytes = ob_get_clean();
        imagedestroy($image);

        return (string) $bytes;
    }
}
