<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Creator;
use App\Models\Game;
use App\Models\Report;
use App\Models\Review;
use App\Models\Tag;
use App\Models\Transaction;
use App\Models\UserLibrary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CreatorController extends Controller
{
    private function currentCreator(): Creator
    {
        $user = Auth::user();
        return Creator::firstOrCreate(
            ['id_user' => $user->id_user],
            ['studio_name' => $user->username . ' Studio']
        );
    }

    public function dashboard()
    {
        $creator = $this->currentCreator();
        $games = Game::with(['category', 'tags'])
            ->withSum(['transactions as revenue' => fn ($q) => $q->where('payment_status', 'paid')], 'amount_paid')
            ->withCount(['libraries as library_count'])
            ->where('id_creator', $creator->id_creator)
            ->orderByDesc('created_at')
            ->get();

        $totalViews = $games->sum('view_count');
        $totalClaims = $games->sum('library_count');
        $totalRevenue = $games->sum('revenue');

        return view('creator.dashboard', compact('creator', 'games', 'totalViews', 'totalClaims', 'totalRevenue'));
    }

    public function createGame()
    {
        $creator = $this->currentCreator();
        $categories = Category::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();

        return view('creator.game-form', [
            'creator' => $creator,
            'game' => null,
            'categories' => $categories,
            'tags' => $tags,
        ]);
    }

    public function createSpecialGame()
    {
        $creator = $this->currentCreator();
        $categories = Category::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();
        $specialGames = Game::with('category')
            ->where('id_creator', $creator->id_creator)
            ->whereNotNull('itch_url')
            ->where('itch_url', '!=', '')
            ->orderByDesc('created_at')
            ->get();

        return view('creator.special-game', compact('creator', 'categories', 'tags', 'specialGames'));
    }

    public function storeSpecialGame(Request $request)
    {
        $request->merge(['_is_special' => true]);
        return $this->storeGame($request);
    }

    public function storeGame(Request $request)
    {
        $creator = $this->currentCreator();

        $isSpecial = $request->boolean('_is_special');

        $validated = $request->validate([
            'title' => ['required', 'string', 'min:2', 'max:150'],
            'slug' => ['nullable', 'string', 'max:170', 'alpha_dash', 'unique:games,slug'],
            'description' => ['required', 'string', 'min:10'],
            'id_category' => ['required', 'exists:categories,id_category'],
            'tags' => ['nullable', 'array', 'max:5'],
            'tags.*' => ['exists:tags,id_tag'],
            'price' => ['required', 'numeric', 'min:0'],
            'discount_percent' => ['required', 'integer', 'min:0', 'max:100'],
            'visibility' => ['required', 'in:draft,published,unlisted'],
            'cover_image' => ['nullable', 'image', 'max:4096'],
            'itch_url' => [$isSpecial ? 'required' : 'nullable', 'string', 'max:255', 'url'],
        ]);

        $slug = !empty($validated['slug'])
            ? Str::slug($validated['slug'])
            : Str::slug($validated['title']);

        if (Game::where('slug', $slug)->exists()) {
            $slug .= '-' . Str::lower(Str::random(4));
        }

        $coverUrl = null;
        if ($request->hasFile('cover_image')) {
            $path = $request->file('cover_image')->store('covers', 'public');
            $coverUrl = asset('storage/' . $path);
        }

        $game = Game::create([
            'id_creator' => $creator->id_creator,
            'id_category' => $validated['id_category'],
            'title' => $validated['title'],
            'slug' => $slug,
            'description' => $validated['description'],
            'price' => $validated['price'],
            'discount_percent' => $validated['discount_percent'],
            'visibility' => $validated['visibility'],
            'moderation' => 'approved',
            'cover_url' => $coverUrl,
            'itch_url' => $validated['itch_url'] ?? null,
        ]);

        if (!empty($validated['tags'])) {
            $game->tags()->sync($validated['tags']);
        }

        return redirect()->route('creator.dashboard')->with('success', "Game \"{$game->title}\" berhasil disimpan!");
    }

    public function editGame(Game $game)
    {
        $creator = $this->currentCreator();
        if ($game->id_creator !== $creator->id_creator) {
            abort(403);
        }

        $categories = Category::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();
        $game->load(['tags', 'visibleReviews' => fn ($q) => $q->with('user')->orderByDesc('created_at')]);

        return view('creator.game-form', compact('creator', 'game', 'categories', 'tags'));
    }

    public function updateGame(Request $request, Game $game)
    {
        $creator = $this->currentCreator();
        if ($game->id_creator !== $creator->id_creator) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'min:2', 'max:150'],
            'slug' => ['required', 'string', 'max:170', 'alpha_dash', 'unique:games,slug,' . $game->id_game . ',id_game'],
            'description' => ['required', 'string', 'min:10'],
            'id_category' => ['required', 'exists:categories,id_category'],
            'tags' => ['nullable', 'array', 'max:5'],
            'tags.*' => ['exists:tags,id_tag'],
            'discount_percent' => ['required', 'integer', 'min:0', 'max:100'],
            'visibility' => ['required', 'in:draft,published,unlisted'],
            'cover_image' => ['nullable', 'image', 'max:4096'],
            'itch_url' => ['nullable', 'string', 'max:255', 'url'],
        ]);

        $updateData = [
            'title' => $validated['title'],
            'slug' => Str::slug($validated['slug']),
            'description' => $validated['description'],
            'id_category' => $validated['id_category'],
            'discount_percent' => $validated['discount_percent'],
            'visibility' => $validated['visibility'],
            'itch_url' => $validated['itch_url'] ?? null,
        ];

        if ($request->hasFile('cover_image')) {
            $path = $request->file('cover_image')->store('covers', 'public');
            $updateData['cover_url'] = asset('storage/' . $path);
        }

        $game->update($updateData);

        $game->tags()->sync($validated['tags'] ?? []);

        return redirect()->route('creator.dashboard')->with('success', "Perubahan pada \"{$game->title}\" berhasil disimpan!");
    }

    public function profile()
    {
        $creator = $this->currentCreator();
        return view('creator.profile', compact('creator'));
    }

    public function updateProfile(Request $request)
    {
        $creator = $this->currentCreator();

        $validated = $request->validate([
            'studio_name' => ['required', 'string', 'min:2', 'max:100'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'social_link' => ['nullable', 'string', 'max:255'],
            'avatar_url' => ['nullable', 'string', 'max:255'],
        ]);

        $creator->update($validated);

        return back()->with('success', 'Profil studio berhasil diperbarui!');
    }

    public function reports()
    {
        $creator = $this->currentCreator();
        $gameIds = $creator->games()->pluck('id_game');

        $reviews = Review::with(['user', 'game'])
            ->whereIn('id_game', $gameIds)
            ->where('is_deleted', false)
            ->orderByDesc('created_at')
            ->get();

        $myReports = Report::where('id_user', Auth::id())
            ->orderByDesc('created_at')
            ->get();

        return view('creator.reports', compact('creator', 'reviews', 'myReports'));
    }

    public function transactions()
    {
        $creator = $this->currentCreator();
        $gameIds = $creator->games()->pluck('id_game');

        $transactions = Transaction::with(['user', 'game'])
            ->whereIn('id_game', $gameIds)
            ->orderByRaw("CASE WHEN payment_status = 'pending' THEN 0 ELSE 1 END")
            ->orderByDesc('id_transaction')
            ->get();

        return view('creator.transactions', compact('creator', 'transactions'));
    }

    public function updateTransactionStatus(Request $request, Transaction $transaction)
    {
        $creator = $this->currentCreator();
        $transaction->load('game');

        if (!$transaction->game || $transaction->game->id_creator !== $creator->id_creator) {
            abort(403, 'Hanya pemilik studio yang dapat mengubah status transaksi ini.');
        }

        if ($transaction->payment_status !== 'pending') {
            return back()->with('error', 'Hanya transaksi berstatus PENDING yang dapat diubah.');
        }

        $validated = $request->validate([
            'status' => ['required', 'in:paid,failed'],
        ]);

        DB::transaction(function () use ($transaction, $validated) {
            if ($validated['status'] === 'paid') {
                $transaction->update([
                    'payment_status' => 'paid',
                    'paid_at' => now(),
                ]);

                UserLibrary::firstOrCreate([
                    'id_user' => $transaction->id_user,
                    'id_game' => $transaction->id_game,
                ]);
            } else {
                $transaction->update([
                    'payment_status' => 'failed',
                    'paid_at' => null,
                ]);
            }
        });

        return back()->with('success', "Transaksi #TRX-{$transaction->id_transaction} diperbarui menjadi " . strtoupper($validated['status']) . '.');
    }
}
