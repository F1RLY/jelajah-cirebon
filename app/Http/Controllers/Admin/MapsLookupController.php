<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\MapsLookupService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use RuntimeException;

class MapsLookupController extends Controller
{
    public function __construct(
        private readonly MapsLookupService $mapsLookupService,
    ) {}

    public function __invoke(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'query' => ['required', 'string', 'max:500'],
            'type' => ['nullable', 'string', 'in:destination,culinary'],
        ]);

        $directory = ($validated['type'] ?? 'destination') === 'culinary'
            ? 'culinary'
            : 'destinations';

        try {
            $result = $this->mapsLookupService->lookup($validated['query'], $directory);

            return response()->json($result);
        } catch (RuntimeException $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
            ], 422);
        }
    }
}
