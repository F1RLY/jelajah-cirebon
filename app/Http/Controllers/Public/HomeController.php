<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\Event;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $featuredDestinations = Destination::query()
            ->with('category')
            ->where('status', 'published')
            ->orderBy('id')
            ->take(3)
            ->get();

        $upcomingEvents = Event::query()
            ->where('status', 'published')
            ->orderBy('event_date')
            ->take(3)
            ->get();

        return view('pages.public.home', compact('featuredDestinations', 'upcomingEvents'));
    }
}
