<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ResetSandiCommandTest extends TestCase
{
    use RefreshDatabase;

    private function buatAdmin(string $password = 'sandi-lama-123'): User
    {
        return User::factory()->create([
            'name' => 'Admin Varya',
            'email' => 'adminvarya@gmail.com',
            'password' => $password,
            'role' => UserRole::Admin,
        ]);
    }

    public function test_command_mengganti_sandi_dan_sandi_baru_bisa_dipakai_login(): void
    {
        $admin = $this->buatAdmin();

        $this->artisan('varya:reset-sandi', ['email' => 'adminvarya@gmail.com'])
            ->expectsQuestion('Kata sandi baru', 'sandi-baru-456')
            ->expectsQuestion('Ulangi kata sandi baru', 'sandi-baru-456')
            ->expectsOutputToContain('berhasil diperbarui')
            ->assertSuccessful();

        $tersimpan = $admin->fresh()->getAttributes()['password'];

        $this->assertNotSame('sandi-baru-456', $tersimpan);
        $this->assertTrue(Hash::check('sandi-baru-456', $tersimpan));
        $this->assertFalse(Hash::check('sandi-lama-123', $tersimpan));

        $this->post('/login', [
            'email' => 'adminvarya@gmail.com',
            'password' => 'sandi-baru-456',
        ])->assertRedirect('/admin/dashboard');

        $this->assertAuthenticatedAs($admin->fresh());
    }

    public function test_email_tidak_dikenal_ditolak_tanpa_mengubah_apa_pun(): void
    {
        $this->buatAdmin();

        $this->artisan('varya:reset-sandi', ['email' => 'tidakada@example.com'])
            ->expectsOutputToContain('tidak ditemukan')
            ->assertExitCode(1);
    }

    public function test_sandi_kurang_dari_delapan_karakter_ditolak(): void
    {
        $admin = $this->buatAdmin();

        $this->artisan('varya:reset-sandi', ['email' => 'adminvarya@gmail.com'])
            ->expectsQuestion('Kata sandi baru', 'pendek')
            ->expectsQuestion('Ulangi kata sandi baru', 'pendek')
            ->expectsOutputToContain('minimal 8 karakter')
            ->assertExitCode(1);

        $this->assertTrue(Hash::check('sandi-lama-123', $admin->fresh()->getAttributes()['password']));
    }

    public function test_konfirmasi_sandi_berbeda_ditolak(): void
    {
        $admin = $this->buatAdmin();

        $this->artisan('varya:reset-sandi', ['email' => 'adminvarya@gmail.com'])
            ->expectsQuestion('Kata sandi baru', 'sandi-baru-456')
            ->expectsQuestion('Ulangi kata sandi baru', 'sandi-lain-456')
            ->expectsOutputToContain('tidak cocok')
            ->assertExitCode(1);

        $this->assertTrue(Hash::check('sandi-lama-123', $admin->fresh()->getAttributes()['password']));
    }

    public function test_seed_ulang_tidak_menimpa_sandi_akun_yang_sudah_ada(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::query()->where('email', 'adminvarya@gmail.com')->firstOrFail();
        $admin->forceFill(['password' => Hash::make('sandi-khusus-789')])->save();

        $this->seed(DatabaseSeeder::class);

        $tersimpan = $admin->fresh()->getAttributes()['password'];

        $this->assertTrue(Hash::check('sandi-khusus-789', $tersimpan));
        $this->assertFalse(Hash::check('adminvarya123', $tersimpan));
    }
}
