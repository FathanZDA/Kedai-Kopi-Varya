<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ResetSandi extends Command
{
    /**
     * @var string
     */
    protected $signature = 'varya:reset-sandi {email : Email akun kasir atau admin}';

    /**
     * @var string
     */
    protected $description = 'Mengganti kata sandi akun tanpa menampilkan sandi di layar atau shell history';

    public function handle(): int
    {
        $email = Str::lower(trim((string) $this->argument('email')));

        $user = User::query()->where('email', $email)->first();

        if (! $user) {
            $this->error("Akun dengan email {$email} tidak ditemukan.");

            return self::FAILURE;
        }

        $sandi = (string) $this->secret('Kata sandi baru');
        $ulangi = (string) $this->secret('Ulangi kata sandi baru');

        if (strlen($sandi) < 8) {
            $this->error('Kata sandi minimal 8 karakter.');

            return self::FAILURE;
        }

        if ($sandi !== $ulangi) {
            $this->error('Konfirmasi kata sandi tidak cocok.');

            return self::FAILURE;
        }

        $user->forceFill(['password' => Hash::make($sandi)])->save();

        $this->info("Kata sandi untuk {$user->email} berhasil diperbarui.");
        $this->line('Sesi yang sedang aktif tidak otomatis berakhir; keluar lalu masuk lagi dengan sandi baru.');

        return self::SUCCESS;
    }
}
