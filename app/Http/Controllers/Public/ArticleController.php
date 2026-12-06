<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Event;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();

        $articles = Article::query()
            ->where('status', 'published')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $term = '%'.addcslashes($search, '%_\\').'%';
                $query->where(function (Builder $subQuery) use ($term): void {
                    $subQuery->where('title', 'like', $term)
                        ->orWhere('excerpt', 'like', $term)
                        ->orWhere('content', 'like', $term);
                });
            })
            ->orderByDesc('published_at')
            ->latest('id')
            ->paginate(6)
            ->withQueryString();

        return view('pages.public.articles.index', compact('articles'));
    }

    public function agenda(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $agendaSort = $request->string('agenda_sort')->trim()->toString() ?: 'nearest';

        $events = Event::query()
            ->where('status', 'published')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $term = '%'.addcslashes($search, '%_\\').'%';
                $query->where(function (Builder $subQuery) use ($term): void {
                    $subQuery->where('title', 'like', $term)
                        ->orWhere('description', 'like', $term)
                        ->orWhere('location', 'like', $term)
                        ->orWhere('region', 'like', $term);
                });
            })
            ->when(
                $agendaSort === 'latest',
                fn (Builder $query) => $query->latest('id'),
                fn (Builder $query) => $query
                    ->orderByRaw('CASE WHEN event_date >= ? THEN 0 ELSE 1 END', [now()])
                    ->orderByRaw('CASE WHEN event_date >= ? THEN event_date END ASC', [now()])
                    ->orderByDesc('event_date')
                    ->latest('id'),
            )
            ->paginate(5, ['*'], 'agenda_page')
            ->withQueryString();

        $articles = Article::query()
            ->where('status', 'published')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $term = '%'.addcslashes($search, '%_\\').'%';
                $query->where(function (Builder $subQuery) use ($term): void {
                    $subQuery->where('title', 'like', $term)
                        ->orWhere('excerpt', 'like', $term)
                        ->orWhere('content', 'like', $term);
                });
            })
            ->orderByDesc('published_at')
            ->latest('id')
            ->paginate(6, ['*'], 'berita_page')
            ->withQueryString();

        return view('pages.public.articles.agenda', compact('events', 'articles'));
    }

    public function showAgenda(string $slug): View
    {
        $event = Event::query()
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        return view('pages.public.articles.show', compact('event'));
    }

    public function show(string $slug): View
    {
        $article = Article::query()
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        return view('pages.public.articles.show', compact('article'));
    }
}
