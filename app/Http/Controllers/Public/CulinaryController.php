<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Culinary;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class CulinaryController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $categorySlug = $request->string('category')->trim()->toString();
        $region = $request->string('region')->trim()->toString();

        $culinaries = Culinary::query()
            ->with('category')
            ->where('status', 'published')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $term = '%'.addcslashes($search, '%_\\').'%';
                $query->where(function (Builder $subQuery) use ($term): void {
                    $subQuery->where('title', 'like', $term)
                        ->orWhere('excerpt', 'like', $term)
                        ->orWhere('description', 'like', $term);
                });
            })
            ->when($categorySlug !== '', function (Builder $query) use ($categorySlug): void {
                $query->whereHas('category', fn (Builder $catQuery) => $catQuery->where('slug', $categorySlug));
            })
            ->when($region !== '', function (Builder $query) use ($region): void {
                $query->where('region', $region);
            })
            ->orderBy('id')
            ->paginate(9)
            ->withQueryString();

        $categories = Category::query()
            ->where('type', 'culinary')
            ->withCount(['culinary' => fn (Builder $query) => $query->where('status', 'published')])
            ->orderBy('name')
            ->get();

        $totalCulinaries = Culinary::query()->where('status', 'published')->count();

        return view('pages.public.culinary.index', compact('culinaries', 'categories', 'totalCulinaries'));
    }

    public function show(string $slug): View
    {
        $culinary = Culinary::query()
            ->with('category')
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        return view('pages.public.culinary.show', compact('culinary'));
    }
}
