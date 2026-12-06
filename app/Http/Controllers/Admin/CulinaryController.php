<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Culinary;
use App\Services\ImageOptimizationService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CulinaryController extends Controller
{
    public function __construct(
        private readonly ImageOptimizationService $imageService,
    ) {}

    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();

        $culinaries = Culinary::query()
            ->with('category')
            ->when($search !== '', fn ($q) => $q->where('title', 'like', '%'.addcslashes($search, '%_\\').'%'))
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        return view('admin.culinary.index', compact('culinaries'));
    }

    public function create(): View
    {
        $categories = Category::query()->where('type', 'culinary')->orderBy('name')->get();

        return view('admin.culinary.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateData($request);

        if ($request->hasFile('image')) {
            $validated['image'] = $this->imageService->storeAsWebp($request->file('image'), 'culinary');
        } elseif ($fetchedPath = $this->sanitizeFetchedImagePath($request->input('fetched_image_path'), 'culinary/')) {
            $validated['image'] = $fetchedPath;
        }

        unset($validated['fetched_image_path']);

        Culinary::create($validated);

        return redirect()
            ->route('admin.culinary.index')
            ->with('success', 'Data kuliner berhasil ditambahkan.');
    }

    public function edit(Culinary $culinary): View
    {
        $categories = Category::query()->where('type', 'culinary')->orderBy('name')->get();

        return view('admin.culinary.edit', compact('culinary', 'categories'));
    }

    public function update(Request $request, Culinary $culinary): RedirectResponse
    {
        $validated = $this->validateData($request, $culinary);

        if ($request->hasFile('image')) {
            $this->imageService->delete($culinary->image);
            $validated['image'] = $this->imageService->storeAsWebp($request->file('image'), 'culinary');
        } elseif ($fetchedPath = $this->sanitizeFetchedImagePath($request->input('fetched_image_path'), 'culinary/')) {
            if ($culinary->image !== $fetchedPath) {
                $this->imageService->delete($culinary->image);
                $validated['image'] = $fetchedPath;
            }
        }

        unset($validated['fetched_image_path']);

        $culinary->update($validated);

        return redirect()
            ->route('admin.culinary.index')
            ->with('success', 'Data kuliner berhasil diperbarui.');
    }

    public function destroy(Culinary $culinary): RedirectResponse
    {
        $this->imageService->delete($culinary->image);
        $culinary->delete();

        return redirect()
            ->route('admin.culinary.index')
            ->with('success', 'Data kuliner berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateData(Request $request, ?Culinary $culinary = null): array
    {
        $request->merge([
            'slug' => Str::slug((string) ($request->input('slug') ?: $request->input('title'))),
        ]);

        return $request->validate([
            'category_id' => ['required', Rule::exists('categories', 'id')->where('type', 'culinary')],
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('culinary', 'slug')->ignore($culinary?->id)],
            'excerpt' => ['nullable', 'string'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'max:5120'],
            'fetched_image_path' => ['nullable', 'string', 'max:255'],
            'region' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'opening_hours' => ['nullable', 'string', 'max:255'],
            'price_range' => ['nullable', 'string', 'max:255'],
            'facilities' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'string', Rule::in(['draft', 'published'])],
        ]);
    }

    private function sanitizeFetchedImagePath(mixed $path, string $prefix): ?string
    {
        if (! is_string($path) || $path === '' || str_contains($path, '..')) {
            return null;
        }

        return str_starts_with($path, $prefix) ? $path : null;
    }
}
