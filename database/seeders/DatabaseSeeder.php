<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Creator;
use App\Models\Game;
use App\Models\Report;
use App\Models\Review;
use App\Models\Tag;
use App\Models\Transaction;
use App\Models\User;
use App\Models\UserLibrary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password123');

        // 1. Users
        $raka = User::firstOrCreate(
            ['username' => 'rakaplayer'],
            [
                'display_name' => 'Raka Pratama',
                'email' => 'raka.pratama@indie.id',
                'password_hash' => $password,
                'role' => 'player',
                'status' => 'active',
                'bio' => 'Penikmat game indie sci-fi, retro platformer, dan speedrunner santai.',
                'social_links' => [
                    ['label' => 'Discord', 'url' => 'https://discord.com'],
                    ['label' => 'X / Twitter', 'url' => 'https://x.com/rakaplayer'],
                ],
                'presence_status' => 'online',
            ]
        );

        $neonUser = User::firstOrCreate(
            ['username' => 'neonbyte'],
            [
                'email' => 'contact@neonbyte.id',
                'password_hash' => $password,
                'role' => 'creator',
                'status' => 'active',
            ]
        );

        $orbitUser = User::firstOrCreate(
            ['username' => 'orbitlab'],
            [
                'email' => 'hello@orbitlab.id',
                'password_hash' => $password,
                'role' => 'creator',
                'status' => 'active',
            ]
        );

        $karsaUser = User::firstOrCreate(
            ['username' => 'karsapixel'],
            [
                'email' => 'hi@karsapixel.id',
                'password_hash' => $password,
                'role' => 'creator',
                'status' => 'active',
            ]
        );

        $suryaUser = User::firstOrCreate(
            ['username' => 'suryadev'],
            [
                'email' => 'surya@dev.id',
                'password_hash' => $password,
                'role' => 'creator',
                'status' => 'active',
            ]
        );

        $budiUser = User::firstOrCreate(
            ['username' => 'budi_dev'],
            [
                'email' => 'budi.dev@mail.id',
                'password_hash' => $password,
                'role' => 'creator',
                'status' => 'suspended',
            ]
        );

        $trollUser = User::firstOrCreate(
            ['username' => 'anon_troll99'],
            [
                'email' => 'spam99@temp.xyz',
                'password_hash' => $password,
                'role' => 'player',
                'status' => 'banned',
            ]
        );

        User::firstOrCreate(
            ['username' => 'admin_surya'],
            [
                'email' => 'admin@clickem.id',
                'password_hash' => $password,
                'role' => 'admin',
                'status' => 'active',
            ]
        );

        // 2. Creators
        $neonCreator = Creator::firstOrCreate(
            ['id_user' => $neonUser->id_user],
            [
                'studio_name' => 'NeonByte Studio',
                'bio' => 'Studio game indie asal Bandung yang meramu estetika retro-futuristik dengan gameplay cepat.',
                'social_link' => 'https://neonbyte.id',
            ]
        );

        $orbitCreator = Creator::firstOrCreate(
            ['id_user' => $orbitUser->id_user],
            [
                'studio_name' => 'OrbitLab Indie',
                'bio' => 'Eksplorasi teka-teki fisika dan atmosfer luar angkasa minimalis.',
                'social_link' => 'https://orbitlab.id',
            ]
        );

        $karsaCreator = Creator::firstOrCreate(
            ['id_user' => $karsaUser->id_user],
            [
                'studio_name' => 'Karsa Pixel',
                'bio' => 'Game horor atmosferik bernuansa nusantara dan pixel art klasik.',
                'social_link' => 'https://karsapixel.id',
            ]
        );

        $suryaCreator = Creator::firstOrCreate(
            ['id_user' => $suryaUser->id_user],
            [
                'studio_name' => 'Surya Dev',
                'bio' => 'Platformer 2D penuh warna dengan mekanik presisi tinggi.',
                'social_link' => 'https://suryadev.id',
            ]
        );

        Creator::firstOrCreate(
            ['id_user' => $budiUser->id_user],
            [
                'studio_name' => 'Budi Studio',
                'bio' => 'Studio indie eksperimental.',
            ]
        );

        // 3. Categories
        $categories = [];
        foreach (['Action', 'RPG', 'Puzzle', 'Platformer', 'Horror', 'Simulation'] as $catName) {
            $slug = str($catName)->slug()->toString();
            $categories[$slug] = Category::firstOrCreate(['slug' => $slug], ['name' => $catName]);
        }

        // 4. Tags
        $tags = [];
        foreach (['Pixel Art', 'Roguelike', 'Retro', 'Sci-Fi', '2D', 'Horror', 'Platformer', 'Puzzle', 'Action'] as $tagName) {
            $slug = str($tagName)->slug()->toString();
            $tags[$slug] = Tag::firstOrCreate(['slug' => $slug], ['name' => $tagName]);
        }

        // 5. Games
        $cyberDrift = Game::firstOrCreate(
            ['slug' => 'cyber-drift-neon-protocol'],
            [
                'id_creator' => $neonCreator->id_creator,
                'id_category' => $categories['action']->id_category,
                'title' => 'Cyber Drift: Neon Protocol',
                'description' => 'Balapan cyberpunk berkecepatan tinggi di jalanan Neo-Jakarta. Koleksi 24 hover-bike, hindari drone keamanan, dan taklukkan mode Time Attack bersama NeonByte Studio.',
                'price' => 120000,
                'discount_percent' => 50,
                'visibility' => 'published',
                'moderation' => 'approved',
                'view_count' => 14280,
            ]
        );
        $cyberDrift->tags()->syncWithoutDetaching([
            $tags['sci-fi']->id_tag,
            $tags['retro']->id_tag,
            $tags['2d']->id_tag,
            $tags['action']->id_tag,
        ]);

        $echoes = Game::firstOrCreate(
            ['slug' => 'echoes-in-zero-g'],
            [
                'id_creator' => $orbitCreator->id_creator,
                'id_category' => $categories['puzzle']->id_category,
                'title' => 'Echoes in Zero-G',
                'description' => 'Pecahkan teka-teki gravitasi di stasiun luar angkasa terbengkalai dengan kontrol momentum yang akurat.',
                'price' => 0,
                'discount_percent' => 0,
                'visibility' => 'published',
                'moderation' => 'approved',
                'view_count' => 5120,
            ]
        );
        $echoes->tags()->syncWithoutDetaching([
            $tags['sci-fi']->id_tag,
            $tags['puzzle']->id_tag,
        ]);

        $mercusuar = Game::firstOrCreate(
            ['slug' => 'mercusuar-terakhir'],
            [
                'id_creator' => $karsaCreator->id_creator,
                'id_category' => $categories['horror']->id_category,
                'title' => 'Mercusuar Terakhir',
                'description' => 'Jaga nyala api mercusuar di pulau terpencil selama tujuh malam penuh kabut dan bisikan misterius.',
                'price' => 50000,
                'discount_percent' => 30,
                'visibility' => 'published',
                'moderation' => 'approved',
                'view_count' => 3410,
            ]
        );
        $mercusuar->tags()->syncWithoutDetaching([
            $tags['retro']->id_tag,
            $tags['horror']->id_tag,
        ]);

        $rimba = Game::firstOrCreate(
            ['slug' => 'rimba-neon'],
            [
                'id_creator' => $suryaCreator->id_creator,
                'id_category' => $categories['platformer']->id_category,
                'title' => 'Rimba Neon',
                'description' => 'Jelajahi hutan sintetis 2D dengan lompatan dinding, dash berkecepatan tinggi, dan pertarungan bos epik.',
                'price' => 49000,
                'discount_percent' => 0,
                'visibility' => 'published',
                'moderation' => 'approved',
                'view_count' => 2890,
            ]
        );
        $rimba->tags()->syncWithoutDetaching([
            $tags['2d']->id_tag,
            $tags['platformer']->id_tag,
        ]);

        $sumur = Game::firstOrCreate(
            ['slug' => 'sumur-tanpa-dasar'],
            [
                'id_creator' => $karsaCreator->id_creator,
                'id_category' => $categories['horror']->id_category,
                'title' => 'Sumur Tanpa Dasar',
                'description' => 'Eksplorasi ruang bawah tanah gelap dengan senter terbatas dan suara binaural.',
                'price' => 45000,
                'discount_percent' => 0,
                'visibility' => 'published',
                'moderation' => 'approved',
                'view_count' => 1950,
            ]
        );
        $sumur->tags()->syncWithoutDetaching([
            $tags['horror']->id_tag,
            $tags['pixel-art']->id_tag,
        ]);

        Game::firstOrCreate(
            ['slug' => 'rimba-neon-beta'],
            [
                'id_creator' => $neonCreator->id_creator,
                'id_category' => $categories['platformer']->id_category,
                'title' => 'Rimba Neon (Beta)',
                'description' => 'Build internal untuk uji coba level prototipe.',
                'price' => 0,
                'discount_percent' => 0,
                'visibility' => 'draft',
                'moderation' => 'approved',
                'view_count' => 120,
            ]
        );

        Game::firstOrCreate(
            ['slug' => 'kabel-kusut-legacy'],
            [
                'id_creator' => $neonCreator->id_creator,
                'id_category' => $categories['puzzle']->id_category,
                'title' => 'Kabel Kusut Legacy',
                'description' => 'Versi arsip puzzle logika klasik.',
                'price' => 75000,
                'discount_percent' => 0,
                'visibility' => 'unlisted',
                'moderation' => 'hidden',
                'view_count' => 840,
            ]
        );

        // 6. User Libraries for Raka
        $playtimes = [
            $cyberDrift->id_game => 2540,
            $echoes->id_game => 980,
            $mercusuar->id_game => 420,
            $rimba->id_game => 150,
        ];
        foreach ([$cyberDrift, $echoes, $mercusuar, $rimba] as $g) {
            $lib = UserLibrary::firstOrCreate([
                'id_user' => $raka->id_user,
                'id_game' => $g->id_game,
            ]);
            if ((int) $lib->playtime_minutes === 0) {
                $lib->update(['playtime_minutes' => $playtimes[$g->id_game] ?? 60]);
            }
        }
        if (empty($raka->display_name)) {
            $raka->update([
                'display_name' => 'Raka Pratama',
                'bio' => 'Penikmat game indie sci-fi, retro platformer, dan speedrunner santai.',
                'social_links' => [
                    ['label' => 'Discord', 'url' => 'https://discord.com'],
                    ['label' => 'X / Twitter', 'url' => 'https://x.com/rakaplayer'],
                ],
                'presence_status' => 'playing',
                'playing_game_id' => $cyberDrift->id_game,
            ]);
        }

        // 7. Transactions
        if (Transaction::count() === 0) {
            Transaction::create([
                'id_user' => $raka->id_user,
                'id_game' => $cyberDrift->id_game,
                'amount_paid' => 60000,
                'payment_status' => 'paid',
                'paid_at' => now()->subDays(1),
            ]);
            Transaction::create([
                'id_user' => $raka->id_user,
                'id_game' => $echoes->id_game,
                'amount_paid' => 0,
                'payment_status' => 'paid',
                'paid_at' => now()->subDays(5),
            ]);
            Transaction::create([
                'id_user' => $raka->id_user,
                'id_game' => $sumur->id_game,
                'amount_paid' => 45000,
                'payment_status' => 'pending',
                'paid_at' => null,
            ]);
            Transaction::create([
                'id_user' => $raka->id_user,
                'id_game' => $mercusuar->id_game,
                'amount_paid' => 35000,
                'payment_status' => 'paid',
                'paid_at' => now()->subDays(10),
            ]);
        }

        // 8. Reviews & Reports
        if (Review::count() === 0) {
            Review::create([
                'id_user' => $raka->id_user,
                'id_game' => $cyberDrift->id_game,
                'rating' => 5,
                'comment' => 'Kontrolnya mulus banget dan musik synthwave-nya bikin betah main berjam-jam!',
                'is_deleted' => false,
            ]);

            $spamReview = Review::create([
                'id_user' => $trollUser->id_user,
                'id_game' => $cyberDrift->id_game,
                'rating' => 1,
                'comment' => 'Game sampah gak jelas, mending download di situs bajakan aja gratis!! Kunjungi link-spam-promo.xyz',
                'is_deleted' => false,
            ]);

            Report::create([
                'id_user' => $neonUser->id_user,
                'target_type' => 'review',
                'target_id' => $spamReview->id_review,
                'reason' => 'Spam / Promosi Ilegal: Komentar mengandung tautan situs bajakan/spam yang melanggar pedoman komunitas Click\'em!.',
                'status' => 'pending',
            ]);
        }
    }
}
