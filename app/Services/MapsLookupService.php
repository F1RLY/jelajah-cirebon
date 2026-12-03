<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class MapsLookupService
{
    public function __construct(
        private readonly ImageOptimizationService $imageService,
    ) {}

    /**
     * Resolve Google Maps URLs, coordinates, or place names and fetch place metadata from Google Places API.
     *
     * @return array{
     *     latitude: float,
     *     longitude: float,
     *     source: string,
     *     data: array{
     *         title: ?string,
     *         address: ?string,
     *         region: ?string,
     *         opening_hours: ?string,
     *         image: ?string,
     *     },
     *     missing_fields: array<int, string>,
     * }
     */
    public function lookup(string $input, string $imageDirectory = 'destinations'): array
    {
        $parsed = $this->parseInput($input);
        $googleKey = trim((string) config('services.google_places.key', ''));

        if ($googleKey !== '') {
            return $this->lookupViaGooglePlaces(
                $parsed['latitude'],
                $parsed['longitude'],
                $parsed['place_query'],
                $googleKey,
                $imageDirectory,
            );
        }

        return $this->lookupViaNominatim(
            $parsed['latitude'],
            $parsed['longitude'],
            $parsed['place_query'],
        );
    }

    /**
     * Extract latitude, longitude, and/or place query from coordinates, Google Maps URLs, or plain text.
     *
     * @return array{latitude: ?float, longitude: ?float, place_query: ?string}
     */
    public function parseInput(string $input): array
    {
        $trimmed = trim($input);

        if ($trimmed === '') {
            throw new RuntimeException('Masukkan tautan Google Maps, nama tempat, atau koordinat terlebih dahulu.');
        }

        if ($this->isUrl($trimmed)) {
            $trimmed = $this->resolveShortMapsUrl($trimmed);
        }

        $coords = $this->extractCoordinates($trimmed);
        $placeQuery = $this->extractPlaceQuery($trimmed);

        if ($coords === null && $placeQuery === null) {
            if ($this->isUrl($trimmed)) {
                throw new RuntimeException('Tautan Google Maps tidak mengandung koordinat atau nama tempat yang dapat dibaca.');
            }

            // Treat plain text as a Google Maps place search query.
            $placeQuery = $trimmed;
        }

        return [
            'latitude' => $coords[0] ?? null,
            'longitude' => $coords[1] ?? null,
            'place_query' => $placeQuery,
        ];
    }

    /**
     * @return array{0: float, 1: float}|null
     */
    private function extractCoordinates(string $text): ?array
    {
        // Pattern 1: Google Maps "@lat,lng" or "!3dlat!4dlng"
        if (preg_match('/@(-?\d{1,2}\.\d+),\s*(-?\d{1,3}\.\d+)/', $text, $matches)) {
            return $this->validateCoordinates((float) $matches[1], (float) $matches[2]);
        }

        if (preg_match('/!3d(-?\d{1,2}\.\d+)!4d(-?\d{1,3}\.\d+)/', $text, $matches)) {
            return $this->validateCoordinates((float) $matches[1], (float) $matches[2]);
        }

        // Pattern 2: Query parameter q=lat,lng or ll=lat,lng
        if (preg_match('/[?&](?:q|ll)=(-?\d{1,2}\.\d+)(?:,|%2C)\s*(-?\d{1,3}\.\d+)/i', $text, $matches)) {
            return $this->validateCoordinates((float) $matches[1], (float) $matches[2]);
        }

        // Pattern 3: Plain "lat, lng" or "lat lng"
        if (preg_match('/^\s*(-?\d{1,2}(?:\.\d+)?)\s*[,;\s]\s*(-?\d{1,3}(?:\.\d+)?)\s*$/', $text, $matches)) {
            return $this->validateCoordinates((float) $matches[1], (float) $matches[2]);
        }

        return null;
    }

    private function extractPlaceQuery(string $text): ?string
    {
        if (! $this->isUrl($text)) {
            return null;
        }

        // Pattern 1: /maps/place/<Place+Name>/
        if (preg_match('#/maps/place/([^/]+)#i', $text, $matches)) {
            $decoded = trim(urldecode(str_replace('+', ' ', $matches[1])));
            if ($decoded !== '' && $this->extractCoordinates($decoded) === null) {
                return $decoded;
            }
        }

        // Pattern 2: ?q=<Place+Name> or ?query=<Place+Name> when not coordinates
        $queryString = parse_url($text, PHP_URL_QUERY);
        if (is_string($queryString)) {
            parse_str($queryString, $params);
            foreach (['q', 'query'] as $key) {
                if (! empty($params[$key]) && is_string($params[$key])) {
                    $candidate = trim($params[$key]);
                    if ($candidate !== '' && $this->extractCoordinates($candidate) === null) {
                        return $candidate;
                    }
                }
            }
        }

        return null;
    }

    private function isUrl(string $value): bool
    {
        return (bool) preg_match('#^https?://#i', $value);
    }

    private function resolveShortMapsUrl(string $url): string
    {
        $host = strtolower((string) parse_url($url, PHP_URL_HOST));
        $shortHosts = ['maps.app.goo.gl', 'goo.gl', 'g.co'];

        if (! in_array($host, $shortHosts, true)) {
            return $url;
        }

        try {
            $redirectHistory = [];
            $response = Http::timeout(8)
                ->withHeaders([
                    'User-Agent' => 'JelajahCirebon/1.0',
                ])
                ->withOptions([
                    'allow_redirects' => [
                        'max' => 5,
                        'track_redirects' => true,
                    ],
                ])
                ->get($url);

            $historyHeader = $response->header('X-Guzzle-Redirect-History');
            if ($historyHeader !== '') {
                $redirectHistory = array_filter(array_map('trim', explode(',', $historyHeader)));
            }

            $effectiveUri = $response->effectiveUri()?->__toString();
            if (is_string($effectiveUri) && $effectiveUri !== '') {
                return $effectiveUri;
            }

            if ($redirectHistory !== []) {
                return (string) end($redirectHistory);
            }
        } catch (\Throwable) {
            // Fall through to return original URL if redirect resolution fails.
        }

        return $url;
    }

    /**
     * @return array{0: float, 1: float}
     */
    private function validateCoordinates(float $lat, float $lng): array
    {
        if ($lat < -90 || $lat > 90 || $lng < -180 || $lng > 180) {
            throw new RuntimeException('Koordinat di luar jangkauan valid (latitude -90..90, longitude -180..180).');
        }

        return [round($lat, 7), round($lng, 7)];
    }

    /**
     * @return array{
     *     latitude: float,
     *     longitude: float,
     *     source: string,
     *     data: array{title: ?string, address: ?string, region: ?string, opening_hours: ?string, image: ?string},
     *     missing_fields: array<int, string>,
     * }
     */
    private function lookupViaGooglePlaces(
        ?float $latitude,
        ?float $longitude,
        ?string $placeQuery,
        string $apiKey,
        string $imageDirectory,
    ): array {
        $placeId = $this->findGooglePlaceId($latitude, $longitude, $placeQuery, $apiKey);

        $details = Http::timeout(8)->get('https://maps.googleapis.com/maps/api/place/details/json', [
            'place_id' => $placeId,
            'fields' => 'name,formatted_address,opening_hours,photos,address_components,geometry',
            'language' => 'id',
            'key' => $apiKey,
        ]);

        if (! $details->successful()) {
            throw new RuntimeException('Gagal menghubungi Google Places Details API.');
        }

        $detailsStatus = (string) $details->json('status', '');
        if ($detailsStatus !== 'OK' || empty($details->json('result'))) {
            $errorDetail = $details->json('error_message') ?: $detailsStatus;
            throw new RuntimeException('Google Maps gagal memuat detail lokasi: '.$errorDetail);
        }

        $result = $details->json('result');
        $resolvedLat = isset($result['geometry']['location']['lat'])
            ? round((float) $result['geometry']['location']['lat'], 7)
            : $latitude;
        $resolvedLng = isset($result['geometry']['location']['lng'])
            ? round((float) $result['geometry']['location']['lng'], 7)
            : $longitude;

        if ($resolvedLat === null || $resolvedLng === null) {
            throw new RuntimeException('Koordinat lokasi tidak ditemukan pada hasil Google Maps.');
        }

        $title = $this->firstNonEmpty([$result['name'] ?? null]);
        $address = $this->firstNonEmpty([$result['formatted_address'] ?? null]);
        $addressComponents = is_array($result['address_components'] ?? null) ? $result['address_components'] : [];
        $region = $this->detectCirebonRegionFromGoogle($addressComponents, $address);

        $openingHours = null;
        if (! empty($result['opening_hours']['weekday_text']) && is_array($result['opening_hours']['weekday_text'])) {
            $openingHours = implode('; ', $result['opening_hours']['weekday_text']);
        }

        $imagePath = null;
        $photoRef = $result['photos'][0]['photo_reference'] ?? null;
        if (is_string($photoRef) && $photoRef !== '') {
            $photoResponse = Http::timeout(10)->get('https://maps.googleapis.com/maps/api/place/photo', [
                'maxwidth' => 1280,
                'photo_reference' => $photoRef,
                'key' => $apiKey,
            ]);

            if ($photoResponse->successful() && $photoResponse->body() !== '') {
                $imagePath = $this->imageService->storeBytesAsWebp($photoResponse->body(), $imageDirectory);
            }
        }

        $data = [
            'title' => $title,
            'address' => $address,
            'region' => $region,
            'opening_hours' => $openingHours,
            'image' => $imagePath,
        ];

        return [
            'latitude' => $resolvedLat,
            'longitude' => $resolvedLng,
            'source' => 'google_places',
            'data' => $data,
            'missing_fields' => $this->collectMissingFields($data),
        ];
    }

    private function findGooglePlaceId(?float $latitude, ?float $longitude, ?string $placeQuery, string $apiKey): string
    {
        if ($placeQuery !== null) {
            $params = [
                'query' => $placeQuery,
                'language' => 'id',
                'region' => 'id',
                'key' => $apiKey,
            ];

            if ($latitude !== null && $longitude !== null) {
                $params['location'] = "{$latitude},{$longitude}";
                $params['radius'] = 500;
            }

            $textSearch = Http::timeout(8)->get('https://maps.googleapis.com/maps/api/place/textsearch/json', $params);

            if (! $textSearch->successful()) {
                throw new RuntimeException('Gagal menghubungi Google Places Text Search API.');
            }

            $status = (string) $textSearch->json('status', '');
            if ($status === 'OK' && ! empty($textSearch->json('results.0.place_id'))) {
                return (string) $textSearch->json('results.0.place_id');
            }

            if ($status !== 'ZERO_RESULTS') {
                $errorDetail = $textSearch->json('error_message') ?: $status;
                throw new RuntimeException('Google Maps menolak permintaan pencarian: '.$errorDetail);
            }
        }

        if ($latitude !== null && $longitude !== null) {
            $nearby = Http::timeout(8)->get('https://maps.googleapis.com/maps/api/place/nearbysearch/json', [
                'location' => "{$latitude},{$longitude}",
                'radius' => 120,
                'language' => 'id',
                'key' => $apiKey,
            ]);

            if (! $nearby->successful()) {
                throw new RuntimeException('Gagal menghubungi Google Places Nearby Search API.');
            }

            $status = (string) $nearby->json('status', '');
            if ($status === 'OK' && ! empty($nearby->json('results.0.place_id'))) {
                return (string) $nearby->json('results.0.place_id');
            }

            if ($status !== 'ZERO_RESULTS') {
                $errorDetail = $nearby->json('error_message') ?: $status;
                throw new RuntimeException('Google Maps menolak permintaan lokasi: '.$errorDetail);
            }
        }

        throw new RuntimeException('Tempat tidak ditemukan di Google Maps. Coba gunakan tautan Google Maps atau nama tempat yang lebih spesifik.');
    }

    /**
     * @param  array<int, array<string, mixed>>  $addressComponents
     */
    private function detectCirebonRegionFromGoogle(array $addressComponents, ?string $fullAddress): ?string
    {
        $parts = [];
        foreach ($addressComponents as $component) {
            if (! empty($component['long_name']) && is_string($component['long_name'])) {
                $parts[] = $component['long_name'];
            }
        }

        if ($fullAddress !== null) {
            $parts[] = $fullAddress;
        }

        $haystack = strtolower(implode(' ', $parts));

        if (str_contains($haystack, 'kabupaten cirebon') || str_contains($haystack, 'cirebon regency')) {
            return 'Kabupaten Cirebon';
        }

        if (str_contains($haystack, 'kota cirebon') || str_contains($haystack, 'cirebon city') || str_contains($haystack, 'cirebon')) {
            return 'Kota Cirebon';
        }

        return null;
    }

    /**
     * @param  array<int, mixed>  $values
     */
    private function firstNonEmpty(array $values): ?string
    {
        foreach ($values as $value) {
            if (is_string($value) && trim($value) !== '') {
                return trim($value);
            }
        }

        return null;
    }

    /**
     * @param  array{title: ?string, address: ?string, region: ?string, opening_hours: ?string, image: ?string}  $data
     * @return array<int, string>
     */
    private function collectMissingFields(array $data): array
    {
        $labels = [
            'title' => 'Judul / Nama Tempat',
            'address' => 'Alamat',
            'region' => 'Wilayah',
            'opening_hours' => 'Jam Operasional',
            'image' => 'Foto Utama',
        ];

        $missing = [];
        foreach ($labels as $key => $label) {
            if (blank($data[$key] ?? null)) {
                $missing[] = $label;
            }
        }

        $missing[] = 'Deskripsi & Informasi Tiket/Fasilitas';

        return $missing;
    }

    /**
     * Fallback lookup using OpenStreetMap Nominatim when GOOGLE_PLACES_API_KEY is not configured.
     *
     * @return array{
     *     latitude: float,
     *     longitude: float,
     *     source: string,
     *     data: array{title: ?string, address: ?string, region: ?string, opening_hours: ?string, image: ?string},
     *     missing_fields: array<int, string>,
     * }
     */
    private function lookupViaNominatim(?float $latitude, ?float $longitude, ?string $placeQuery): array
    {
        $headers = [
            'User-Agent' => 'JelajahCirebon/1.0 (https://github.com/jelajah-cirebon)',
            'Accept-Language' => 'id,en',
        ];

        if ($latitude !== null && $longitude !== null) {
            $response = Http::timeout(8)
                ->withHeaders($headers)
                ->get('https://nominatim.openstreetmap.org/reverse', [
                    'format' => 'jsonv2',
                    'lat' => $latitude,
                    'lon' => $longitude,
                    'addressdetails' => 1,
                    'zoom' => 18,
                ]);

            if (! $response->successful()) {
                throw new RuntimeException('Gagal menghubungi layanan peta OpenStreetMap. Silakan isi data secara manual.');
            }

            $payload = $response->json();
        } else {
            $response = Http::timeout(8)
                ->withHeaders($headers)
                ->get('https://nominatim.openstreetmap.org/search', [
                    'format' => 'jsonv2',
                    'q' => (string) $placeQuery,
                    'addressdetails' => 1,
                    'limit' => 1,
                    'countrycodes' => 'id',
                ]);

            if (! $response->successful()) {
                throw new RuntimeException('Gagal menghubungi layanan peta OpenStreetMap. Silakan isi data secara manual.');
            }

            $payload = $response->json('0');
            if (! is_array($payload)) {
                throw new RuntimeException('Tempat tidak ditemukan di OpenStreetMap. Coba tempel tautan Google Maps atau koordinat.');
            }

            $latitude = round((float) ($payload['lat'] ?? 0), 7);
            $longitude = round((float) ($payload['lon'] ?? 0), 7);
        }

        $addressParts = is_array($payload['address'] ?? null) ? $payload['address'] : [];

        $title = $this->firstNonEmpty([
            $placeQuery,
            $payload['name'] ?? null,
            $addressParts['tourism'] ?? null,
            $addressParts['historic'] ?? null,
            $addressParts['amenity'] ?? null,
            $addressParts['building'] ?? null,
            $addressParts['road'] ?? null,
        ]);

        $address = $this->firstNonEmpty([$payload['display_name'] ?? null]);
        $region = $this->detectCirebonRegionFromGoogle([], $address)
            ?? $this->detectCirebonRegionFromNominatim($addressParts, $address);

        $data = [
            'title' => $title,
            'address' => $address,
            'region' => $region,
            'opening_hours' => null,
            'image' => null,
        ];

        return [
            'latitude' => $latitude,
            'longitude' => $longitude,
            'source' => 'openstreetmap',
            'data' => $data,
            'missing_fields' => $this->collectMissingFields($data),
        ];
    }

    /**
     * @param  array<string, mixed>  $addressParts
     */
    private function detectCirebonRegionFromNominatim(array $addressParts, ?string $fullAddress): ?string
    {
        $haystack = strtolower(implode(' ', array_filter([
            $addressParts['city'] ?? null,
            $addressParts['county'] ?? null,
            $addressParts['state_district'] ?? null,
            $addressParts['municipality'] ?? null,
            $fullAddress,
        ])));

        if (str_contains($haystack, 'kabupaten cirebon')) {
            return 'Kabupaten Cirebon';
        }

        if (str_contains($haystack, 'kota cirebon') || str_contains($haystack, 'cirebon')) {
            return 'Kota Cirebon';
        }

        return null;
    }
}
