<?php

namespace Tests\Feature;

use App\Models\Creator;
use App\Models\Game;
use App\Models\User;
use Tests\TestCase;

class ClickemRoutesTest extends TestCase
{
    public function test_public_pages_render_successfully(): void
    {
        $this->get('/')
            ->assertStatus(200)
            ->assertSee("Click'em!")
            ->assertDontSee('Creator Studio')
            ->assertDontSee('PostgreSQL Database: CLICKEM');

        $this->get('/login')->assertStatus(200)->assertSee('Masuk ke akun')->assertSee('Kembali ke web');
        $this->get('/register')->assertStatus(200)->assertSee('Buat akun baru')->assertSee('Kembali ke web');

        $game = Game::catalogVisible()->firstOrFail();
        $this->get('/games/' . $game->slug)->assertStatus(200)->assertSee($game->title);

        $creator = Creator::firstOrFail();
        $this->get('/creators/' . $creator->id_creator)->assertStatus(200)->assertSee($creator->studio_name);
    }

    public function test_player_routes_render_for_active_player(): void
    {
        $player = User::where('username', 'rakaplayer')->firstOrFail();

        $this->actingAs($player)->get('/library')->assertStatus(200)->assertSee('My Library')->assertSee('My Profile')->assertDontSee('Creator Studio');
        $this->actingAs($player)->get('/profile')->assertStatus(200)->assertSee('Game Paling Sering Dimainkan')->assertSee('Edit Profile')->assertDontSee('ROLE: PLAYER');
        $this->actingAs($player)->get('/profile/edit')->assertStatus(200)->assertSee('Visual Profil')->assertSee('Tambah Link Sosmed');
        $this->actingAs($player)->get('/studio-request')->assertStatus(200)->assertSee('Pengajuan Creator Studio');
        $this->actingAs($player)->get('/transactions')->assertStatus(200)->assertSee('Riwayat Transaksi')->assertDontSee('Bayar Sekarang');

        $pendingTrx = \App\Models\Transaction::where('id_user', $player->id_user)->first();
        if ($pendingTrx) {
            $this->actingAs($player)->get('/payment/' . $pendingTrx->id_transaction)->assertStatus(200)->assertSee('Halaman Pembayaran');
        }

        $unownedGame = Game::catalogVisible()
            ->where('price', '>', 0)
            ->whereDoesntHave('libraries', fn ($q) => $q->where('id_user', $player->id_user))
            ->first();

        if ($unownedGame) {
            $this->actingAs($player)->get('/checkout/' . $unownedGame->slug)->assertStatus(200)->assertSee('Ringkasan Tagihan');
        }

        // Player cannot access creator or admin routes
        $this->actingAs($player)->get('/creator/dashboard')->assertStatus(403);
        $this->actingAs($player)->get('/admin')->assertStatus(403);
    }

    public function test_creator_routes_render_for_active_creator(): void
    {
        $creator = User::where('username', 'neonbyte')->firstOrFail();

        $this->actingAs($creator)->get('/creator/dashboard')->assertStatus(200)->assertSee('Dashboard Creator');
        $this->actingAs($creator)->get('/creator/games/create')->assertStatus(200)->assertSee('Upload Game');
        $this->actingAs($creator)->get('/creator/profile')->assertStatus(200)->assertSee('Profil Studio Kreator');
        $this->actingAs($creator)->get('/creator/reports')->assertStatus(200)->assertSee('Status Laporan Terkirim');
        $this->actingAs($creator)->get('/creator/transactions')->assertStatus(200)->assertSee('Konfirmasi Pembayaran');
        $this->actingAs($creator)->get('/admin')->assertStatus(403);
    }

    public function test_admin_routes_render_for_admin(): void
    {
        $admin = User::where('username', 'admin_surya')->firstOrFail();

        $this->actingAs($admin)->get('/admin')->assertStatus(200)->assertSee('ADMIN CONTROL CENTER');
    }

    public function test_banned_user_cannot_login(): void
    {
        $response = $this->post('/login', [
            'login' => 'anon_troll99',
            'password' => 'password123',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('suspended_error');
        $this->assertGuest();
    }
}
