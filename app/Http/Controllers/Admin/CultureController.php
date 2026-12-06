<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Culture;
use App\Services\ImageOptimizationService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CultureController extends Controller
{
    public function __construct(
        private readonly ImageOptimizationService $imageService,
    ) {}
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();

        $cultures = Culture::query()
            ->with('category')
            ->when($search !== '', fn ($q) => $q->where('title', 'like', '%'.addcslashes($search, '%_\\').'%'))
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        return view('admin.cultures.index', compact('cultures'));
    }

    public function create(): View
    {
        $categories = Category::query()->where('type', 'culture')->orderBy('name')->get();

        return view('admin.cultures.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateData($request);

        if ($request->hasFile('image')) {
            $validated['image'] = $this->imageService->storeAsWebp($request->file('image'), 'cultures');
        }

        Culture::create($validated);

        return redirect()
            ->route('admin.cultures.index')
            ->with('success', 'Data budaya berhasil ditambahkan.');
    }

    public function edit(Culture $culture): View
    {
        $categories = Category::query()->where('type', 'culture')->orderBy('name')->get();

        return view('admin.cultures.edit', compact('culture', 'categories'));
    }

    public function update(Request $request, Culture $culture): RedirectResponse
    {
        $validated = $this->validateData($request, $culture);

        if ($request->hasFile('image')) {
            $this->deleteLocalImage($culture->image);
            $validated['image'] = $this->imageService->storeAsWebp($request->file('image'), 'cultures');
        }

        $culture->update($validated);

        return redirect()
            ->route('admin.cultures.index')
            ->with('success', 'Data budaya berhasil diperbarui.');
    }

    public function destroy(Culture $culture): RedirectResponse
    {
        $this->deleteLocalImage($culture->image);
        $culture->delete();

        return redirect()
            ->route('admin.cultures.index')
            ->with('success', 'Data budaya berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateData(Request $request, ?Culture $culture = null): array
    {
        $request->merge([
            'slug' => Str::slug((string) ($request->input('slug') ?: $request->input('title'))),
        ]);

        return $request->validate([
            'category_id' => ['required', Rule::exists('categories', 'id')->where('type', 'culture')],
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('cultures', 'slug')->ignore($culture?->id)],
            'excerpt' => ['nullable', 'string'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'max:2048'],
            'region' => ['nullable', 'string', 'max:100'],
            'status' => ['required', 'string', Rule::in(['draft', 'published'])],
        ]);
    }

    private function deleteLocalImage(?string $image): void
    {
        if ($image && ! str_starts_with($image, 'http://') && ! str_starts_with($image, 'https://')) {
            Storage::disk('public')->delete($image);
        }
    }
}
