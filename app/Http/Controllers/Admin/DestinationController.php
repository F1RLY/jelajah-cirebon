<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Destination;
use App\Services\ImageOptimizationService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class DestinationController extends Controller
{
    public const MAX_GALLERY_IMAGES = 12;

    public function __construct(
        private readonly ImageOptimizationService $imageService,
    ) {}

    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();

        $destinations = Destination::query()
            ->with('category')
            ->when($search !== '', fn ($q) => $q->where('title', 'like', '%'.addcslashes($search, '%_\\').'%'))
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        return view('admin.destinations.index', compact('destinations'));
    }

    public function create(): View
    {
        $categories = Category::query()->where('type', 'destination')->orderBy('name')->get();

        return view('admin.destinations.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateData($request);
        $galleryFiles = $request->file('gallery_images', []);

        if (count($galleryFiles) > self::MAX_GALLERY_IMAGES) {
            throw ValidationException::withMessages([
                'gallery_images' => 'Maksimal '.self::MAX_GALLERY_IMAGES.' foto galeri per destinasi.',
            ]);
        }

        if ($request->hasFile('image')) {
            $validated['image'] = $this->imageService->storeAsWebp($request->file('image'), 'destinations');
        } elseif ($fetchedPath = $this->sanitizeFetchedImagePath($request->input('fetched_image_path'), 'destinations/')) {
            $validated['image'] = $fetchedPath;
        }

        unset($validated['gallery_images'], $validated['fetched_image_path'], $validated['delete_gallery_ids']);

        $destination = Destination::create($validated);
        $this->storeGalleryImages($destination, $galleryFiles);

        return redirect()
            ->route('admin.destinations.index')
            ->with('success', 'Data destinasi berhasil ditambahkan.');
    }

    public function edit(Destination $destination): View
    {
        $destination->load('images');
        $categories = Category::query()->where('type', 'destination')->orderBy('name')->get();

        return view('admin.destinations.edit', compact('destination', 'categories'));
    }

    public function update(Request $request, Destination $destination): RedirectResponse
    {
        $validated = $this->validateData($request, $destination);
        $deleteIds = array_map('intval', $request->input('delete_gallery_ids', []));
        $galleryFiles = $request->file('gallery_images', []);

        $remainingCount = $destination->images()
            ->when($deleteIds !== [], fn ($q) => $q->whereNotIn('id', $deleteIds))
            ->count();

        if (($remainingCount + count($galleryFiles)) > self::MAX_GALLERY_IMAGES) {
            throw ValidationException::withMessages([
                'gallery_images' => 'Total foto galeri tidak boleh melebihi '.self::MAX_GALLERY_IMAGES.' foto per destinasi.',
            ]);
        }

        if ($request->hasFile('image')) {
            $this->imageService->delete($destination->image);
            $validated['image'] = $this->imageService->storeAsWebp($request->file('image'), 'destinations');
        } elseif ($fetchedPath = $this->sanitizeFetchedImagePath($request->input('fetched_image_path'), 'destinations/')) {
            if ($destination->image !== $fetchedPath) {
                $this->imageService->delete($destination->image);
                $validated['image'] = $fetchedPath;
            }
        }

        unset($validated['gallery_images'], $validated['fetched_image_path'], $validated['delete_gallery_ids']);

        $destination->update($validated);

        if ($deleteIds !== []) {
            $imagesToDelete = $destination->images()->whereIn('id', $deleteIds)->get();
            foreach ($imagesToDelete as $image) {
                $this->imageService->delete($image->image_path);
                $image->delete();
            }
        }

        $this->storeGalleryImages($destination, $galleryFiles);

        return redirect()
            ->route('admin.destinations.index')
            ->with('success', 'Data destinasi berhasil diperbarui.');
    }

    public function destroy(Destination $destination): RedirectResponse
    {
        $this->imageService->delete($destination->image);

        foreach ($destination->images as $galleryImage) {
            $this->imageService->delete($galleryImage->image_path);
        }

        $destination->delete();

        return redirect()
            ->route('admin.destinations.index')
            ->with('success', 'Data destinasi berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateData(Request $request, ?Destination $destination = null): array
    {
        $request->merge([
            'slug' => Str::slug((string) ($request->input('slug') ?: $request->input('title'))),
        ]);

        return $request->validate([
            'category_id' => ['required', Rule::exists('categories', 'id')->where('type', 'destination')],
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('destinations', 'slug')->ignore($destination?->id)],
            'excerpt' => ['nullable', 'string'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'max:5120'],
            'fetched_image_path' => ['nullable', 'string', 'max:255'],
            'gallery_images' => ['nullable', 'array', 'max:'.self::MAX_GALLERY_IMAGES],
            'gallery_images.*' => ['image', 'max:5120'],
            'delete_gallery_ids' => ['nullable', 'array'],
            'delete_gallery_ids.*' => ['integer'],
            'region' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string'],
            'facilities' => ['nullable', 'string'],
            'ticket_info' => ['nullable', 'string'],
            'opening_hours' => ['nullable', 'string'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'status' => ['required', 'string', Rule::in(['draft', 'published'])],
        ]);
    }

    /**
     * @param  array<int, UploadedFile>  $files
     */
    private function storeGalleryImages(Destination $destination, array $files): void
    {
        if ($files === []) {
            return;
        }

        $nextOrder = ((int) $destination->images()->max('sort_order')) + 1;

        foreach ($files as $file) {
            $webpPath = $this->imageService->storeAsWebp($file, 'destinations/gallery');
            $destination->images()->create([
                'image_path' => $webpPath,
                'sort_order' => $nextOrder++,
            ]);
        }
    }

    private function sanitizeFetchedImagePath(mixed $path, string $prefix): ?string
    {
        if (! is_string($path) || $path === '' || str_contains($path, '..')) {
            return null;
        }

        return str_starts_with($path, $prefix) ? $path : null;
    }
}
