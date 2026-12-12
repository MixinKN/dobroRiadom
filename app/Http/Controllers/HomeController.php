<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Category;
use App\Models\Event;
use App\Models\News;
use App\Models\Volunteer;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('home', [
            'categories' => Category::orderBy('title')->pluck('title'),
            'events' => Event::catalogue()->whereNull('cancelled_at')->where('start_at', '>', now())->orderBy('start_at')->orderBy('id')->limit(3)->get(),
            'featuredEvent' => Event::catalogue()->whereNull('cancelled_at')->where('end_at', '<=', now())->latest('end_at')->orderBy('id')->first(),
            'newsItems' => News::published()->latest('published_at')->latest('id')->limit(3)->get(),
            'stats' => [
                ['value' => Volunteer::count(), 'label' => 'волонтёров'],
                ['value' => round(Attendance::totalMinutes() / 60, 2), 'label' => 'часов'],
                ['value' => Event::visible()->count(), 'label' => 'публичных мероприятий'],
                ['value' => Volunteer::whereNotNull('city')->where('city', '<>', '')->distinct()->count('city'), 'label' => 'городов'],
            ],
        ]);
    }
}
