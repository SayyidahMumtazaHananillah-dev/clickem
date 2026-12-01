<?php

namespace App\Http\Controllers;

use App\Models\Creator;
use App\Models\Game;
use App\Models\Report;
use App\Models\Review;
use App\Models\Transaction;
use App\Models\UserLibrary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PlayerController extends Controller
{
    public function library(Request $request)
    {
        $user = Auth::user();
        $filter = $request->string('filter', 'semua')->toString();

        $query = UserLibrary::with(['game.creator', 'game.tags', 'game.category'])
            ->where('id_user', $user->id_user);

        if ($filter === 'gratis') {
            $query->whereHas('game', fn ($q) => $q->where('price', '<=', 0));
        } elseif ($filter === 'berbayar') {
            $query->whereHas('game', fn ($q) => $q->where('price', '>', 0));
        }

        $libraries = $query->orderByDesc('acquired_at')->get();
        $reviewCount = Review::where('id_user', $user->id_user)->where('is_deleted', false)->count();
        $totalTransactions = Transaction::where('id_user', $user->id_user)->where('payment_status', 'paid')->count();

        return view('player.library', compact('user', 'libraries', 'reviewCount', 'totalTransactions', 'filter'));
    }

    public function profile()
    {
        $user = Auth::user()->load('playingGame');

        $libraryItems = UserLibrary::with(['game.creator', 'game.category'])
            ->where('id_user', $user->id_user)
            ->orderByDesc('playtime_minutes')
            ->orderByDesc('acquired_at')
            ->get();

        $totalGames = $libraryItems->count();
        $totalMinutes = $libraryItems->sum('playtime_minutes');
        $topGames = $libraryItems->take(3);
        $reviewCount = Review::where('id_user', $user->id_user)->where('is_deleted', false)->count();

        return view('player.profile', compact('user', 'totalGames', 'totalMinutes', 'topGames', 'reviewCount'));
    }

    public function editProfile()
    {
        $user = Auth::user();
        return view('player.profile-edit', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'display_name' => ['nullable', 'string', 'max:80'],
            'username' => ['required', 'string', 'min:3', 'max:50', 'alpha_dash', 'unique:users,username,' . $user->id_user . ',id_user'],
            'email' => ['required', 'email', 'max:120', 'unique:users,email,' . $user->id_user . ',id_user'],
            'bio' => ['nullable', 'string', 'max:500'],
            'presence_status' => ['required', 'in:online,offline,playing'],
            'avatar' => ['nullable', 'image', 'max:2048'],
            'banner' => ['nullable', 'image', 'max:4096'],
            'social_labels' => ['nullable', 'array'],
            'social_urls' => ['nullable', 'array'],
            'current_password' => ['nullable', 'string'],
            'new_password' => ['nullable', 'string', 'min:8', 'max:100', 'confirmed'],
        ], [
            'new_password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $user->display_name = $validated['display_name'] ?? null;
        $user->username = ltrim($validated['username'], '@');
        $user->email = $validated['email'];
        $user->bio = $validated['bio'] ?? null;
        $user->presence_status = $validated['presence_status'];
        if ($validated['presence_status'] !== 'playing') {
            $user->playing_game_id = null;
        }

        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('avatars', 'public');
            $user->avatar_url = asset('storage/' . $path);
        }

        if ($request->hasFile('banner')) {
            $path = $request->file('banner')->store('banners', 'public');
            $user->banner_url = asset('storage/' . $path);
        }

        $links = [];
        $labels = $request->input('social_labels', []);
        $urls = $request->input('social_urls', []);
        foreach ($urls as $i => $url) {
            $url = trim((string) $url);
            $label = trim((string) ($labels[$i] ?? 'Website'));
            if ($url !== '') {
                $links[] = ['label' => $label ?: 'Link', 'url' => $url];
            }
        }
        $user->social_links = $links;

        if (!empty($validated['new_password'])) {
            if (empty($validated['current_password']) || !Hash::check($validated['current_password'], $user->password_hash)) {
                return back()->withErrors(['current_password' => 'Password saat ini tidak sesuai.']);
            }
            $user->password_hash = Hash::make($validated['new_password']);
        }

        $user->save();

        return redirect()->route('player.profile')->with('success', 'Profil berhasil diperbarui.');
    }

    public function playGame(Game $game)
    {
        $user = Auth::user();
        $lib = UserLibrary::where('id_user', $user->id_user)->where('id_game', $game->id_game)->first();
        if ($lib) {
            $lib->increment('playtime_minutes', 15);
            $user->update([
                'presence_status' => 'playing',
                'playing_game_id' => $game->id_game,
            ]);
        }

        return response()->json(['status' => 'playing', 'game' => $game->title]);
    }

    public function removeFromLibrary(Game $game)
    {
        $user = Auth::user();

        UserLibrary::where('id_user', $user->id_user)
            ->where('id_game', $game->id_game)
            ->delete();

        if ((int) $user->playing_game_id === (int) $game->id_game) {
            $user->update([
                'presence_status' => 'online',
                'playing_game_id' => null,
            ]);
        }

        return redirect()->route('player.library')->with('success', "\"{$game->title}\" telah dihapus dari Library Anda.");
    }

    public function checkout(string $slug)
    {
        $user = Auth::user();
        $game = Game::catalogVisible()->with(['creator', 'category'])->where('slug', $slug)->firstOrFail();

        if ($user->ownsGame($game->id_game)) {
            return redirect()->route('games.show', $game->slug)->with('info', 'Game ini sudah ada di Library Anda.');
        }

        // Game gratis langsung masuk ke library tanpa lewat halaman checkout
        if ($game->is_free) {
            DB::transaction(function () use ($user, $game) {
                Transaction::create([
                    'id_user' => $user->id_user,
                    'id_game' => $game->id_game,
                    'amount_paid' => 0,
                    'payment_status' => 'paid',
                    'paid_at' => now(),
                ]);

                UserLibrary::firstOrCreate([
                    'id_user' => $user->id_user,
                    'id_game' => $game->id_game,
                ]);
            });

            return redirect()->route('player.library')
                ->with('success', "{$game->title} berhasil diklaim dan ditambahkan ke My Library.");
        }

        return view('player.checkout', compact('game'));
    }

    public function processCheckout(Request $request, string $slug)
    {
        $user = Auth::user();
        $game = Game::catalogVisible()->where('slug', $slug)->firstOrFail();

        if ($user->ownsGame($game->id_game)) {
            return redirect()->route('player.library')->with('info', 'Game sudah ada di Library Anda.');
        }

        $validated = $request->validate([
            'payment_method' => ['required', 'in:qris,ewallet,va,voucher'],
        ]);

        $amount = ($game->is_free || $validated['payment_method'] === 'voucher') ? 0 : $game->final_price;

        DB::transaction(function () use ($user, $game, $amount) {
            Transaction::create([
                'id_user' => $user->id_user,
                'id_game' => $game->id_game,
                'amount_paid' => $amount,
                'payment_status' => 'paid',
                'paid_at' => now(),
            ]);

            UserLibrary::firstOrCreate([
                'id_user' => $user->id_user,
                'id_game' => $game->id_game,
            ]);
        });

        return redirect()->route('player.library')
            ->with('success', "Pembayaran berhasil! {$game->title} telah ditambahkan ke My Library.");
    }

    public function paymentPage(Request $request, Transaction $transaction)
    {
        $user = Auth::user();
        if ($transaction->id_user !== $user->id_user) {
            abort(403);
        }

        $transaction->load('game.creator');
        $method = $request->string('method', 'qris')->toString();

        return view('player.payment', compact('transaction', 'method'));
    }

    public function transactions(Request $request)
    {
        $user = Auth::user();
        $status = $request->string('status', 'all')->toString();

        $query = Transaction::with('game')
            ->where('id_user', $user->id_user)
            ->orderByDesc('id_transaction');

        if (in_array($status, ['paid', 'pending', 'failed'], true)) {
            $query->where('payment_status', $status);
        }

        $transactions = $query->paginate(15)->withQueryString();
        $totalAll = Transaction::where('id_user', $user->id_user)->count();

        return view('player.transactions', compact('transactions', 'status', 'totalAll'));
    }

    public function storeReview(Request $request, string $slug)
    {
        $user = Auth::user();
        $game = Game::where('slug', $slug)->firstOrFail();

        if (!$user->ownsGame($game->id_game)) {
            return back()->with('error', 'Anda harus memiliki game ini di Library untuk menulis ulasan.');
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        Review::create([
            'id_user' => $user->id_user,
            'id_game' => $game->id_game,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'],
            'is_deleted' => false,
        ]);

        return back()->with('success', 'Ulasan Anda berhasil dipublikasikan!');
    }

    public function storeReport(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'target_type' => ['required', 'in:game,review'],
            'target_id' => ['required', 'integer'],
            'category_reason' => ['nullable', 'string', 'max:100'],
            'reason' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        $reasonText = !empty($validated['category_reason'])
            ? "{$validated['category_reason']}: {$validated['reason']}"
            : $validated['reason'];

        Report::create([
            'id_user' => $user->id_user,
            'target_type' => $validated['target_type'],
            'target_id' => $validated['target_id'],
            'reason' => $reasonText,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Laporan telah dikirim ke Admin Click\'em! untuk ditinjau.');
    }

    public function studioRequestForm()
    {
        $user = Auth::user();
        if (!$user->isPlayer()) {
            return redirect()->route('creator.dashboard');
        }

        return view('player.studio-request', compact('user'));
    }

    public function requestCreatorStudio(Request $request)
    {
        $user = Auth::user();

        if ($user->role !== 'player') {
            return back()->with('info', 'Akun Anda sudah memiliki akses Creator/Admin.');
        }

        if ($user->creator()->exists()) {
            return back()->with('info', 'Pengajuan Creator Studio Anda sedang menunggu persetujuan Admin.');
        }

        $validated = $request->validate([
            'studio_name' => ['required', 'string', 'min:2', 'max:100'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'social_link' => ['nullable', 'string', 'max:255'],
        ]);

        Creator::create([
            'id_user' => $user->id_user,
            'studio_name' => $validated['studio_name'],
            'bio' => $validated['bio'] ?? null,
            'social_link' => $validated['social_link'] ?? null,
        ]);

        return back()->with('success', 'Pengajuan menjadi Creator Studio berhasil dikirim! Tunggu persetujuan dari Admin.');
    }
}
