<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Culinary;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CulinaryController extends Controller
{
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
            $validated['image'] = $request->file('image')->store('culinary', 'public');
        }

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
            $this->deleteLocalImage($culinary->image);
            $validated['image'] = $request->file('image')->store('culinary', 'public');
        }

        $culinary->update($validated);

        return redirect()
            ->route('admin.culinary.index')
            ->with('success', 'Data kuliner berhasil diperbarui.');
    }

    public function destroy(Culinary $culinary): RedirectResponse
    {
        $this->deleteLocalImage($culinary->image);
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
