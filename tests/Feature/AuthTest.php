<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role): User
    {
        return User::create([
            'name' => ucfirst($role), 'email' => "{$role}@test.com",
            'password' => bcrypt('password'), 'role' => $role,
        ]);
    }

    public function test_tamu_dialihkan_ke_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_login_dan_logout_berhasil(): void
    {
        $this->user('admin');

        $this->post('/login', ['email' => 'admin@test.com', 'password' => 'password'])
            ->assertRedirect('/dashboard');

        $this->assertAuthenticated();

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_password_salah_ditolak(): void
    {
        $this->user('admin');

        $this->post('/login', ['email' => 'admin@test.com', 'password' => 'salah'])
            ->assertSessionHasErrors('email');
    }

    public function test_petugas_tidak_bisa_akses_halaman_admin(): void
    {
        $petugas = $this->user('petugas');

        $this->actingAs($petugas)->get('/area')->assertForbidden();
        $this->actingAs($petugas)->get('/tarif')->assertForbidden();
        $this->actingAs($petugas)->get('/laporan')->assertForbidden();
    }

    public function test_petugas_bisa_akses_transaksi_tapi_bukan_kelola_master(): void
    {
        $petugas = $this->user('petugas');

        $this->actingAs($petugas)->get('/tiket')->assertOk();
        $this->actingAs($petugas)->get('/kendaraan')->assertOk();
        $this->actingAs($petugas)->get('/kendaraan/tambah')->assertOk();
    }

    public function test_admin_bisa_akses_semua_halaman(): void
    {
        $admin = $this->user('admin');

        $this->actingAs($admin)->get('/area')->assertOk();
        $this->actingAs($admin)->get('/tarif')->assertOk();
        $this->actingAs($admin)->get('/laporan')->assertOk();
    }
}
