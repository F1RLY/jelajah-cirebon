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
        $trimmed = trim($input);
        $resolvedUrl = $this->isUrl($trimmed) ? $this->resolveShortMapsUrl($trimmed) : null;
        $parsed = $this->parseInput($resolvedUrl ?? $trimmed);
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

        $foursquareKey = trim((string) config('services.foursquare.key', ''));

        if ($foursquareKey !== '') {
            return $this->lookupViaFoursquare(
                $parsed['latitude'],
                $parsed['longitude'],
                $parsed['place_query'],
                $foursquareKey,
                $imageDirectory,
                $resolvedUrl,
            );
        }

        $geoapifyKey = trim((string) config('services.geoapify.key', ''));

        if ($geoapifyKey !== '') {
            return $this->lookupViaGeoapify(
                $parsed['latitude'],
                $parsed['longitude'],
                $parsed['place_query'],
                $geoapifyKey,
                $imageDirectory,
                $resolvedUrl,
            );
        }

        return $this->lookupViaNominatim(
            $parsed['latitude'],
            $parsed['longitude'],
            $parsed['place_query'],
            $imageDirectory,
            $resolvedUrl,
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
    private function lookupViaGeoapify(?float $latitude, ?float $longitude, ?string $placeQuery, string $apiKey, string $imageDirectory = 'destinations', ?string $resolvedUrl = null): array
    {
        if ($placeQuery !== null && $placeQuery !== '') {
            $response = Http::timeout(8)->get('https://api.geoapify.com/v1/geocode/search', [
                'text' => $placeQuery,
                'lang' => 'id',
                'filter' => 'countrycode:id',
                'limit' => 1,
                'apiKey' => $apiKey,
            ]);
        } else {
            $response = Http::timeout(8)->get('https://api.geoapify.com/v1/geocode/reverse', [
                'lat' => $latitude,
                'lon' => $longitude,
                'lang' => 'id',
                'limit' => 1,
                'apiKey' => $apiKey,
            ]);
        }

        if (! $response->successful()) {
            return $this->lookupViaNominatim($latitude, $longitude, $placeQuery, $imageDirectory, $resolvedUrl);
        }

        $feature = $response->json('features.0');
        $props = is_array($feature['properties'] ?? null) ? $feature['properties'] : null;

        if ($props === null) {
            return $this->lookupViaNominatim($latitude, $longitude, $placeQuery, $imageDirectory, $resolvedUrl);
        }

        $resolvedLat = $latitude ?? round((float) ($props['lat'] ?? 0), 7);
        $resolvedLng = $longitude ?? round((float) ($props['lon'] ?? 0), 7);

        $title = $this->firstNonEmpty([
            $placeQuery,
            $props['name'] ?? null,
            $props['address_line1'] ?? null,
        ]);

        $address = $this->firstNonEmpty([
            $props['formatted'] ?? null,
            $props['address_line2'] ?? null,
        ]);

        $region = $this->detectCirebonRegionFromGoogle([], $address)
            ?? $this->detectCirebonRegionFromNominatim([
                'city' => $props['city'] ?? null,
                'county' => $props['county'] ?? null,
                'state_district' => $props['state_district'] ?? null,
            ], $address);

        $openingHours = $this->firstNonEmpty([$props['opening_hours'] ?? null]);
        $wikiData = $this->fetchWikipediaData($title);
        $imagePath = $this->resolveFreeImage([], $title, $imageDirectory, $resolvedUrl);

        $data = [
            'title' => $title,
            'address' => $address,
            'region' => $region,
            'opening_hours' => $openingHours,
            'excerpt' => $wikiData['excerpt'],
            'description' => $wikiData['description'],
            'image' => $imagePath,
        ];

        return [
            'latitude' => $resolvedLat,
            'longitude' => $resolvedLng,
            'source' => 'geoapify',
            'data' => $data,
            'missing_fields' => $this->collectMissingFields($data),
        ];
    }

    /**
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
    private function lookupViaFoursquare(?float $latitude, ?float $longitude, ?string $placeQuery, string $apiKey, string $imageDirectory = 'destinations', ?string $resolvedUrl = null): array
    {
        $params = [
            'limit' => 1,
            'fields' => 'fsq_id,name,location,geocodes,hours,photos',
        ];

        if ($latitude !== null && $longitude !== null) {
            $params['ll'] = "{$latitude},{$longitude}";
            if ($placeQuery !== null && $placeQuery !== '') {
                $params['query'] = $placeQuery;
            }
        } else {
            $params['query'] = (string) $placeQuery;
            $params['near'] = 'Cirebon, Indonesia';
        }

        $response = Http::timeout(8)
            ->withHeaders([
                'Authorization' => $apiKey,
                'Accept' => 'application/json',
            ])
            ->get('https://api.foursquare.com/v3/places/search', $params);

        $place = $response->successful() ? $response->json('results.0') : null;

        if (! is_array($place)) {
            $geoapifyKey = trim((string) config('services.geoapify.key', ''));

            return $geoapifyKey !== ''
                ? $this->lookupViaGeoapify($latitude, $longitude, $placeQuery, $geoapifyKey, $imageDirectory, $resolvedUrl)
                : $this->lookupViaNominatim($latitude, $longitude, $placeQuery, $imageDirectory, $resolvedUrl);
        }

        $resolvedLat = $latitude ?? round((float) ($place['geocodes']['main']['latitude'] ?? 0), 7);
        $resolvedLng = $longitude ?? round((float) ($place['geocodes']['main']['longitude'] ?? 0), 7);

        $title = $this->firstNonEmpty([
            $place['name'] ?? null,
            $placeQuery,
        ]);

        $address = $this->firstNonEmpty([
            $place['location']['formatted_address'] ?? null,
            $place['location']['address'] ?? null,
        ]);

        $region = $this->detectCirebonRegionFromGoogle([], $address)
            ?? $this->detectCirebonRegionFromNominatim([
                'city' => $place['location']['locality'] ?? null,
                'county' => $place['location']['region'] ?? null,
            ], $address);

        $openingHours = $this->firstNonEmpty([
            $place['hours']['display'] ?? null,
        ]);

        $imagePath = null;
        $photo = $place['photos'][0] ?? null;
        if (is_array($photo) && isset($photo['prefix'], $photo['suffix'])) {
            $photoUrl = $photo['prefix'].'original'.$photo['suffix'];
            try {
                $photoResponse = Http::timeout(8)->get($photoUrl);
                if ($photoResponse->successful() && $photoResponse->body() !== '') {
                    $imagePath = $this->imageService->storeBytesAsWebp($photoResponse->body(), $imageDirectory);
                }
            } catch (\Throwable) {
                $imagePath = null;
            }
        }

        if ($imagePath === null) {
            $imagePath = $this->resolveFreeImage([], $title, $imageDirectory, $resolvedUrl);
        }

        $wikiData = $this->fetchWikipediaData($title);

        $data = [
            'title' => $title,
            'address' => $address,
            'region' => $region,
            'opening_hours' => $openingHours,
            'excerpt' => $wikiData['excerpt'],
            'description' => $wikiData['description'],
            'image' => $imagePath,
        ];

        return [
            'latitude' => $resolvedLat,
            'longitude' => $resolvedLng,
            'source' => 'foursquare',
            'data' => $data,
            'missing_fields' => $this->collectMissingFields($data),
        ];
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

        $wikiData = $this->fetchWikipediaData($title);

        $data = [
            'title' => $title,
            'address' => $address,
            'region' => $region,
            'opening_hours' => $openingHours,
            'excerpt' => $wikiData['excerpt'],
            'description' => $wikiData['description'],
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
    private function lookupViaNominatim(?float $latitude, ?float $longitude, ?string $placeQuery, string $imageDirectory = 'destinations', ?string $resolvedUrl = null): array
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
                    'extratags' => 1,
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
                    'extratags' => 1,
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
        $extratags = is_array($payload['extratags'] ?? null) ? $payload['extratags'] : [];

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
        $openingHours = $this->firstNonEmpty([$extratags['opening_hours'] ?? null]);
        $wikiData = $this->fetchWikipediaData($title);
        $imagePath = $this->resolveFreeImage($extratags, $title, $imageDirectory, $resolvedUrl);

        $data = [
            'title' => $title,
            'address' => $address,
            'region' => $region,
            'opening_hours' => $openingHours,
            'excerpt' => $wikiData['excerpt'],
            'description' => $wikiData['description'],
            'image' => $imagePath,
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

    /**
     * Resolve a free image from OSM extratags or Wikipedia/Wikimedia without requiring paid API keys.
     *
     * @param  array<string, mixed>  $extratags
     */
    private function resolveFreeImage(array $extratags, ?string $title, string $imageDirectory, ?string $resolvedUrl = null): ?string
    {
        $headers = [
            'User-Agent' => 'JelajahCirebon/1.0 (https://github.com/jelajah-cirebon)',
        ];

        $candidateUrl = null;

        // 1. Try OpenGraph image from the pasted Google Maps URL (real place photo, free).
        if ($resolvedUrl !== null) {
            $candidateUrl = $this->fetchGoogleMapsOgImage($resolvedUrl);
        }

        // 2. Try direct image tag from OSM extratags.
        if ($candidateUrl === null) {
            $directImage = $extratags['image'] ?? null;
            if (is_string($directImage) && (str_starts_with($directImage, 'http://') || str_starts_with($directImage, 'https://'))) {
                $candidateUrl = $directImage;
            }
        }

        // 3. Try explicit Wikipedia tag from OSM extratags.
        if ($candidateUrl === null && is_string($extratags['wikipedia'] ?? null)) {
            $wikiTag = trim($extratags['wikipedia']);
            $lang = 'id';
            $pageTitle = $wikiTag;
            if (str_contains($wikiTag, ':')) {
                [$lang, $pageTitle] = explode(':', $wikiTag, 2);
            }
            $candidateUrl = $this->fetchWikipediaSummaryImage(trim($lang), trim($pageTitle), $headers);
        }

        // 4. Strict Wikipedia search fallback: only accept if the article title genuinely matches the place name.
        if ($candidateUrl === null && $title !== null && $title !== '') {
            $cleanQuery = trim((string) preg_replace('/\b(kota|kabupaten)\s+cirebon\b/i', '', $title));
            $searchQuery = $cleanQuery !== '' ? $cleanQuery : $title;

            $searchResponse = Http::timeout(6)
                ->withHeaders($headers)
                ->get('https://id.wikipedia.org/w/api.php', [
                    'action' => 'query',
                    'list' => 'search',
                    'srsearch' => $searchQuery,
                    'format' => 'json',
                    'srlimit' => 1,
                ]);

            if ($searchResponse->successful()) {
                $foundTitle = $searchResponse->json('query.search.0.title');
                if (is_string($foundTitle) && $foundTitle !== '' && $this->isRelevantWikipediaTitle($searchQuery, $foundTitle)) {
                    $candidateUrl = $this->fetchWikipediaSummaryImage('id', $foundTitle, $headers);
                }
            }
        }

        if ($candidateUrl === null) {
            return null;
        }

        $imageResponse = Http::timeout(8)->withHeaders($headers)->get($candidateUrl);
        if (! $imageResponse->successful() || $imageResponse->body() === '') {
            return null;
        }

        try {
            return $this->imageService->storeBytesAsWebp($imageResponse->body(), $imageDirectory);
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * Fetch excerpt and description from Indonesian Wikipedia when the article title matches.
     *
     * @return array{excerpt: ?string, description: ?string}
     */
    private function fetchWikipediaData(?string $title): array
    {
        if ($title === null || trim($title) === '') {
            return ['excerpt' => null, 'description' => null];
        }

        $headers = [
            'User-Agent' => 'JelajahCirebon/1.0 (https://github.com/jelajah-cirebon)',
        ];

        $cleanQuery = trim((string) preg_replace('/\b(kota|kabupaten)\s+cirebon\b/i', '', $title));
        $searchQuery = $cleanQuery !== '' ? $cleanQuery : $title;

        try {
            $searchResponse = Http::timeout(6)
                ->withHeaders($headers)
                ->get('https://id.wikipedia.org/w/api.php', [
                    'action' => 'query',
                    'list' => 'search',
                    'srsearch' => $searchQuery,
                    'format' => 'json',
                    'srlimit' => 1,
                ]);

            if (! $searchResponse->successful()) {
                return ['excerpt' => null, 'description' => null];
            }

            $foundTitle = $searchResponse->json('query.search.0.title');
            if (! is_string($foundTitle) || $foundTitle === '' || ! $this->isRelevantWikipediaTitle($searchQuery, $foundTitle)) {
                return ['excerpt' => null, 'description' => null];
            }

            $encodedTitle = rawurlencode(str_replace(' ', '_', $foundTitle));
            $summaryResponse = Http::timeout(6)
                ->withHeaders($headers)
                ->get("https://id.wikipedia.org/api/rest_v1/page/summary/{$encodedTitle}");

            if (! $summaryResponse->successful()) {
                return ['excerpt' => null, 'description' => null];
            }

            $extract = $this->firstNonEmpty([$summaryResponse->json('extract')]);
            if ($extract === null) {
                return ['excerpt' => null, 'description' => null];
            }

            return [
                'excerpt' => str($extract)->limit(220)->toString(),
                'description' => $extract,
            ];
        } catch (\Throwable) {
            return ['excerpt' => null, 'description' => null];
        }
    }

    private function fetchGoogleMapsOgImage(string $url): ?string
    {
        try {
            $response = Http::timeout(8)
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)',
                    'Accept-Language' => 'id-ID,id;q=0.9,en;q=0.8',
                ])
                ->get($url);

            if (! $response->successful()) {
                return null;
            }

            $html = $response->body();
            if (preg_match('/<meta[^>]+property=["\']og:image["\'][^>]+content=["\']([^"\']+)["\']/i', $html, $matches)
                || preg_match('/<meta[^>]+content=["\']([^"\']+)["\'][^>]+property=["\']og:image["\']/i', $html, $matches)) {
                $ogImage = html_entity_decode(trim($matches[1]), ENT_QUOTES | ENT_HTML5);

                if ($ogImage === '' || ! str_starts_with($ogImage, 'http')) {
                    return null;
                }

                // Skip generic Google Maps static tiles / streetview / icons.
                $blockedHosts = ['maps.gstatic.com', 'maps.googleapis.com/maps/api/staticmap', 'streetviewpixels'];
                foreach ($blockedHosts as $blocked) {
                    if (str_contains($ogImage, $blocked)) {
                        return null;
                    }
                }

                return $ogImage;
            }
        } catch (\Throwable) {
            return null;
        }

        return null;
    }

    private function isRelevantWikipediaTitle(string $query, string $wikiTitle): bool
    {
        $normalize = static fn (string $text): string => strtolower(trim((string) preg_replace('/[^a-z0-9\s]/i', ' ', $text)));
        $normQuery = $normalize($query);
        $normTitle = $normalize($wikiTitle);

        if ($normQuery === '' || $normTitle === '') {
            return false;
        }

        if (str_contains($normTitle, $normQuery) || str_contains($normQuery, $normTitle)) {
            return true;
        }

        $queryWords = array_values(array_filter(explode(' ', $normQuery), static fn (string $w): bool => strlen($w) >= 3));
        if ($queryWords === []) {
            return false;
        }

        $matched = 0;
        foreach ($queryWords as $word) {
            if (str_contains($normTitle, $word)) {
                $matched++;
            }
        }

        return ($matched / count($queryWords)) >= 0.6;
    }

    /**
     * @param  array<string, string>  $headers
     */
    private function fetchWikipediaSummaryImage(string $lang, string $pageTitle, array $headers): ?string
    {
        if ($lang === '' || $pageTitle === '') {
            return null;
        }

        $encodedTitle = rawurlencode(str_replace(' ', '_', $pageTitle));
        $response = Http::timeout(6)
            ->withHeaders($headers)
            ->get("https://{$lang}.wikipedia.org/api/rest_v1/page/summary/{$encodedTitle}");

        if (! $response->successful()) {
            return null;
        }

        return $this->firstNonEmpty([
            $response->json('originalimage.source'),
            $response->json('thumbnail.source'),
        ]);
    }
}
