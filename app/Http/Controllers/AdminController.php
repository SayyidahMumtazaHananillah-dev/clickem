<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Creator;
use App\Models\Game;
use App\Models\Report;
use App\Models\Review;
use App\Models\Tag;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        $tab = $request->string('tab', 'overview')->toString();

        $totalUsers = User::whereIn('role', ['player', 'creator'])->count();
        $publishedGamesCount = Game::where('visibility', 'published')->where('moderation', 'approved')->count();
        $pendingReportsCount = Report::where('status', 'pending')->count();
        $monthlyRevenue = Transaction::where('payment_status', 'paid')->sum('amount_paid');

        $usersQuery = User::with('creator')->orderByDesc('created_at');
        if ($request->filled('role')) {
            $usersQuery->where('role', $request->string('role')->toString());
        }
        if ($request->filled('status')) {
            $usersQuery->where('status', $request->string('status')->toString());
        }
        $users = $usersQuery->get();

        $reports = Report::with('user')->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END")
            ->orderByDesc('created_at')
            ->get()
            ->map(function (Report $report) {
                $report->target_game = $report->targetGame();
                $report->target_review = $report->targetReview();
                return $report;
            });

        $categories = Category::withCount('games')->orderBy('name')->get();
        $tags = Tag::withCount('games')->orderBy('name')->get();

        $games = Game::with(['creator', 'category'])->orderByDesc('created_at')->get();
        $transactions = Transaction::with(['user', 'game'])->orderByDesc('id_transaction')->take(10)->get();
        $studioRequests = Creator::with('user')
            ->whereHas('user', fn ($q) => $q->where('role', 'player'))
            ->orderByDesc('id_creator')
            ->get();

        return view('admin.dashboard', compact(
            'tab',
            'totalUsers',
            'publishedGamesCount',
            'pendingReportsCount',
            'monthlyRevenue',
            'users',
            'reports',
            'categories',
            'tags',
            'games',
            'transactions',
            'studioRequests'
        ));
    }

    public function updateUserStatus(Request $request, User $user)
    {
        if ($user->isAdmin()) {
            return back()->with('error', 'Tidak dapat mengubah status sesama Admin.');
        }

        $validated = $request->validate([
            'status' => ['required', 'in:active,suspended,banned'],
        ]);

        $user->update(['status' => $validated['status']]);

        return back()->with('success', "Status akun @{$user->username} diubah menjadi " . strtoupper($validated['status']) . '.');
    }

    public function resolveReport(Request $request, Report $report)
    {
        $validated = $request->validate([
            'action' => ['required', 'in:resolve,reject'],
        ]);

        DB::transaction(function () use ($report, $validated) {
            if ($validated['action'] === 'resolve') {
                if ($report->target_type === 'review') {
                    Review::where('id_review', $report->target_id)->update(['is_deleted' => true]);
                } elseif ($report->target_type === 'game') {
                    Game::where('id_game', $report->target_id)->update(['moderation' => 'hidden']);
                }
                $report->update(['status' => 'resolved', 'resolved_at' => now()]);
            } else {
                $report->update(['status' => 'rejected', 'resolved_at' => now()]);
            }
        });

        return back()->with('success', 'Laporan berhasil diproses.');
    }

    public function toggleGameModeration(Game $game)
    {
        $newModeration = $game->moderation === 'approved' ? 'hidden' : 'approved';
        $game->update(['moderation' => $newModeration]);

        return back()->with('success', "Moderasi game \"{$game->title}\" diubah menjadi " . strtoupper($newModeration) . '.');
    }

    public function storeCategoryOrTag(Request $request)
    {
        $validated = $request->validate([
            'type' => ['required', 'in:category,tag'],
            'name' => ['required', 'string', 'min:2', 'max:60'],
        ]);

        $name = ltrim(trim($validated['name']), '#');
        $slug = Str::slug($name);

        if ($validated['type'] === 'category') {
            Category::firstOrCreate(['slug' => $slug], ['name' => $name]);
            return back()->with('success', "Kategori \"{$name}\" berhasil ditambahkan.");
        }

        Tag::firstOrCreate(['slug' => $slug], ['name' => $name]);
        return back()->with('success', "Tag \"#{$name}\" berhasil ditambahkan.");
    }

    public function deleteCategory(Category $category)
    {
        if ($category->games()->exists()) {
            return back()->with('error', "Kategori \"{$category->name}\" masih digunakan oleh game dan tidak dapat dihapus.");
        }
        $category->delete();
        return back()->with('success', "Kategori \"{$category->name}\" dihapus.");
    }

    public function deleteTag(Tag $tag)
    {
        $tag->delete();
        return back()->with('success', "Tag \"#{$tag->name}\" dihapus.");
    }

    public function updateTaxonomy(Request $request, string $type, int $id)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:60'],
        ]);

        $name = ltrim(trim($validated['name']), '#');
        $slug = Str::slug($name);

        if ($type === 'category') {
            $cat = Category::findOrFail($id);
            $cat->update(['name' => $name, 'slug' => $slug]);
            return back()->with('success', "Kategori diperbarui menjadi \"{$name}\".");
        }

        $tag = Tag::findOrFail($id);
        $tag->update(['name' => $name, 'slug' => $slug]);
        return back()->with('success', "Tag diperbarui menjadi \"#{$name}\".");
    }

    public function approveStudioRequest(User $user)
    {
        if ($user->role === 'player' && $user->creator()->exists()) {
            $user->update(['role' => 'creator']);
            return back()->with('success', "Pengajuan studio untuk @{$user->username} disetujui! Role diubah menjadi CREATOR.");
        }

        return back()->with('error', 'Pengajuan studio tidak ditemukan.');
    }

    public function rejectStudioRequest(User $user)
    {
        if ($user->role === 'player' && $user->creator()->exists()) {
            $user->creator()->delete();
            return back()->with('success', "Pengajuan studio untuk @{$user->username} ditolak.");
        }

        return back()->with('error', 'Pengajuan studio tidak ditemukan.');
    }
}
