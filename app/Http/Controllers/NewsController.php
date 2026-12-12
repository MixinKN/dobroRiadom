<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate(['q' => ['nullable', 'string', 'max:150'], 'sort' => ['nullable', 'in:published_at,title'], 'direction' => ['nullable', 'in:asc,desc']]);
        $items = News::published()->when(isset($filters['q']), fn ($query) => $query->whereLike('title', '%'.$filters['q'].'%'))
            ->orderBy($filters['sort'] ?? 'published_at', $filters['direction'] ?? 'desc')->latest('id')->paginate(12)->withQueryString();

        return view('news.index', ['newsItems' => $items]);
    }

    public function show(string $id): View
    {
        $news = News::published()->with(['event' => fn ($query) => $query->visible()->with('photos')])->findOrFail($id);

        return view('news.show', compact('news'));
    }
}
