<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Creator;
use App\Models\Game;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();

        $featuredGames = Game::catalogVisible()
            ->with(['creator', 'category', 'tags'])
            ->orderByDesc('discount_percent')
            ->orderByDesc('view_count')
            ->take(4)
            ->get();

        $query = Game::catalogVisible()->with(['creator', 'category', 'tags']);

        if ($request->filled('category')) {
            $categorySlug = $request->string('category')->toString();
            $query->whereHas('category', fn ($q) => $q->where('slug', $categorySlug));
        }

        if ($request->filled('tag')) {
            $tagSlug = $request->string('tag')->toString();
            $query->whereHas('tags', fn ($q) => $q->where('slug', $tagSlug));
        }

        if ($request->filled('q')) {
            $search = strtolower(trim($request->string('q')->toString()));
            $query->where(function ($q) use ($search) {
                $q->whereRaw('LOWER(title) LIKE ?', ["%{$search}%"])
                    ->orWhereHas('creator', fn ($cq) => $cq->whereRaw('LOWER(studio_name) LIKE ?', ["%{$search}%"]))
                    ->orWhereHas('tags', fn ($tq) => $tq->whereRaw('LOWER(name) LIKE ?', ["%{$search}%"]));
            });
        }

        $sort = $request->string('sort', 'terbaru')->toString();
        match ($sort) {
            'terpopuler' => $query->orderByDesc('view_count'),
            'diskon' => $query->orderByDesc('discount_percent')->orderByDesc('created_at'),
            default => $query->orderByDesc('created_at'),
        };

        $games = $query->paginate(12)->withQueryString();

        return view('catalog.index', compact('featuredGames', 'games', 'categories', 'tags', 'sort'));
    }

    public function show(string $slug)
    {
        $game = Game::with([
            'creator.user',
            'category',
            'tags',
            'visibleReviews' => fn ($q) => $q->with('user')->orderByDesc('created_at'),
        ])->where('slug', $slug)->firstOrFail();

        $user = Auth::user();
        $isOwnerCreator = $user && $user->creator && $user->creator->id_creator === $game->id_creator;
        $isAdmin = $user && $user->isAdmin();

        if (($game->visibility !== 'published' || $game->moderation !== 'approved') && !$isOwnerCreator && !$isAdmin) {
            if ($game->visibility !== 'unlisted' || $game->moderation !== 'approved') {
                abort(404);
            }
        }

        $game->increment('view_count');

        $ownsGame = $user ? $user->ownsGame($game->id_game) : false;
        $userReview = $user
            ? $game->visibleReviews->firstWhere('id_user', $user->id_user)
            : null;

        return view('catalog.show', compact('game', 'ownsGame', 'userReview'));
    }

    public function creatorProfile(Request $request, int $id)
    {
        $creator = Creator::with('user')->findOrFail($id);
        $sort = $request->string('sort', 'terbaru')->toString();

        $query = Game::catalogVisible()
            ->with(['category', 'tags'])
            ->withAvg('visibleReviews as avg_rating', 'rating')
            ->withCount('visibleReviews as reviews_count')
            ->where('id_creator', $creator->id_creator);

        match ($sort) {
            'terlama' => $query->orderBy('created_at'),
            'rating' => $query->orderByRaw('COALESCE(avg_rating, 0) DESC')->orderByDesc('reviews_count'),
            'terpopuler' => $query->orderByDesc('view_count'),
            'diskon' => $query->orderByDesc('discount_percent')->orderByDesc('created_at'),
            'harga_terendah' => $query->orderBy('price'),
            'harga_tertinggi' => $query->orderByDesc('price'),
            default => $query->orderByDesc('created_at'),
        };

        $games = $query->get();

        return view('catalog.creator', compact('creator', 'games', 'sort'));
    }
}
