<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Culinary;
use App\Models\Culture;
use App\Models\Destination;
use App\Models\Event;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $stats = [
            [
                'label' => 'Budaya',
                'total' => Culture::query()->count(),
                'published' => Culture::query()->where('status', 'published')->count(),
                'route' => route('admin.cultures.index'),
            ],
            [
                'label' => 'Destinasi',
                'total' => Destination::query()->count(),
                'published' => Destination::query()->where('status', 'published')->count(),
                'route' => route('admin.destinations.index'),
            ],
            [
                'label' => 'Kuliner',
                'total' => Culinary::query()->count(),
                'published' => Culinary::query()->where('status', 'published')->count(),
                'route' => route('admin.culinary.index'),
            ],
            [
                'label' => 'Berita',
                'total' => Article::query()->count(),
                'published' => Article::query()->where('status', 'published')->count(),
                'route' => route('admin.articles.index'),
            ],
            [
                'label' => 'Agenda',
                'total' => Event::query()->count(),
                'published' => Event::query()->where('status', 'published')->count(),
                'route' => route('admin.events.index'),
            ],
            [
                'label' => 'Kategori',
                'total' => Category::query()->count(),
                'published' => null,
                'route' => route('admin.categories.index'),
            ],
        ];

        $recentArticles = Article::query()
            ->latest('id')
            ->take(5)
            ->get();

        $upcomingEvents = Event::query()
            ->orderBy('event_date')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentArticles', 'upcomingEvents'));
    }
}
