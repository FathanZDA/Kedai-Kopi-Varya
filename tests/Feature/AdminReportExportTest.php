<?php

namespace Tests\Feature;

use App\Enums\MetodePembayaran;
use App\Enums\StatusPembayaran;
use App\Enums\StatusPesanan;
use App\Enums\SumberPesanan;
use App\Enums\TipePesanan;
use App\Enums\UserRole;
use App\Models\Order;
use App\Models\User;
use App\Services\ReportService;
use App\Support\LaporanCsv;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class AdminReportExportTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private int $nomorAntreanCounter = 1;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo(Carbon::parse('2026-12-03 10:00:00', 'Asia/Jakarta'));

        $this->admin = User::factory()->create(['role' => UserRole::Admin]);
    }

    /**
     * @param  array<string, mixed>  $ganti
     */
    private function buatOrder(array $ganti = []): Order
    {
        $dibuat = $ganti['dibuat_pada'] ?? '2026-12-01 10:00:00';
        unset($ganti['dibuat_pada']);

        $tanggalAntrean = $ganti['tanggal_antrean'] ?? Carbon::parse($dibuat, 'Asia/Jakarta')->toDateString();
        $nomorAntrean = $ganti['nomor_antrean'] ?? $this->nomorAntreanCounter++;
        unset($ganti['tanggal_antrean'], $ganti['nomor_antrean']);

        $order = Order::create(array_merge([
            'kode_pesanan' => strtoupper(Str::random(8)),
            'nomor_antrean' => $nomorAntrean,
            'tanggal_antrean' => $tanggalAntrean,
            'nama_pelanggan' => 'Anjani',
            'tipe_pesanan' => TipePesanan::DineIn,
            'sumber' => SumberPesanan::Kasir,
            'status_pesanan' => StatusPesanan::Selesai,
            'metode_pembayaran' => MetodePembayaran::Tunai,
            'status_pembayaran' => StatusPembayaran::Lunas,
            'total' => 22000,
            'uang_diterima' => 25000,
            'kembalian' => 3000,
            'cashier_id' => $this->admin->id,
            'waktu_lunas' => Carbon::parse('2026-12-01 10:00:00', 'Asia/Jakarta'),
        ], $ganti));

        $waktu = Carbon::parse($dibuat, 'Asia/Jakarta');
        $order->forceFill(['created_at' => $waktu, 'updated_at' => $waktu])->save();

        return $order->refresh();
    }

    /**
     * @return list<array<int, string>>
     */
    private function pecahBaris(TestResponse $respons): array
    {
        $isi = preg_replace('/^\xEF\xBB\xBF/', '', $respons->streamedContent()) ?? '';

        $baris = preg_split('/\r\n|\n|\r/', trim($isi)) ?: [];

        $baris = array_values(array_filter($baris, fn (string $satu): bool => $satu !== ''));

        return array_map(
            fn (string $satu): array => str_getcsv($satu, ';', '"', ''),
            $baris,
        );
    }

    private function unduh(string $bulan = '2026-12'): TestResponse
    {
        return $this->actingAs($this->admin)
            ->get(route('admin.reports.export', ['bulan' => $bulan]));
    }

    public function test_admin_mengunduh_csv_bulan_terpilih(): void
    {
        $this->buatOrder();

        $respons = $this->unduh();

        $respons->assertOk()->assertDownload('laporan-transaksi-2026-12.csv');
        $this->assertStringStartsWith('text/csv', (string) $respons->headers->get('content-type'));
    }

    public function test_jumlah_baris_csv_sama_dengan_laporan_bulan_itu(): void
    {
        $this->buatOrder(['dibuat_pada' => '2026-12-01 09:00:00']);
        $this->buatOrder(['dibuat_pada' => '2026-12-02 09:00:00']);

        $november = $this->buatOrder(['dibuat_pada' => '2026-11-30 23:59:00']);

        $baris = $this->pecahBaris($this->unduh());

        $jumlahLaporan = count(app(ReportService::class)->transaksi('2026-12'));

        $this->assertSame(2, $jumlahLaporan);
        $this->assertCount($jumlahLaporan + 1, $baris);
        $this->assertStringNotContainsString($november->kode_pesanan, implode("\n", array_map(
            fn (array $satu): string => implode(';', $satu),
            $baris,
        )));
    }

    public function test_baris_pertama_adalah_transaksi_terbaru(): void
    {
        $this->buatOrder(['kode_pesanan' => 'LAMA0001', 'dibuat_pada' => '2026-12-01 09:00:00']);
        $this->buatOrder(['kode_pesanan' => 'BARU0002', 'dibuat_pada' => '2026-12-02 09:00:00']);

        $baris = $this->pecahBaris($this->unduh());

        $this->assertSame('="BARU0002"', $baris[1][2]);
    }

    public function test_csv_memakai_pemisah_titik_koma_dan_bom_utf8(): void
    {
        $this->buatOrder();

        $respons = $this->unduh();
        $isi = $respons->streamedContent();

        $this->assertStringStartsWith("\xEF\xBB\xBF", $isi);

        $baris = $this->pecahBaris($respons);

        $this->assertSame(LaporanCsv::KOLOM, $baris[0]);
        $this->assertCount(12, $baris[0]);
    }

    public function test_nomor_antrean_dan_kode_tetap_teks(): void
    {
        $this->buatOrder(['kode_pesanan' => 'ABCD1234', 'nomor_antrean' => 7]);

        $baris = $this->pecahBaris($this->unduh());

        $this->assertSame('="ABCD1234"', $baris[1][2]);
        $this->assertSame('="007"', $baris[1][3]);
    }

    public function test_tanggal_dan_jam_terisi_dan_dipaksa_teks(): void
    {
        $this->buatOrder(['dibuat_pada' => '2026-12-01 10:00:00']);

        $baris = $this->pecahBaris($this->unduh());

        $this->assertSame('="01/12/26"', $baris[1][0]);
        $this->assertSame('="10:00"', $baris[1][1]);
    }

    public function test_nilai_berbahaya_tidak_menjadi_formula(): void
    {
        $this->buatOrder(['nama_pelanggan' => '=1+1']);

        $baris = $this->pecahBaris($this->unduh());

        $this->assertSame("'=1+1", $baris[1][4]);
    }

    public function test_order_dibatalkan_tetap_muncul_dengan_statusnya(): void
    {
        $this->buatOrder([
            'kode_pesanan' => 'BATAL001',
            'status_pesanan' => StatusPesanan::Dibatalkan,
            'status_pembayaran' => StatusPembayaran::Dibatalkan,
        ]);

        $baris = $this->pecahBaris($this->unduh());

        $this->assertSame('="BATAL001"', $baris[1][2]);
        $this->assertSame('Dibatalkan', $baris[1][7]);
    }

    public function test_bulan_tidak_valid_jatuh_ke_bulan_berjalan(): void
    {
        $this->buatOrder();

        $this->unduh('abc')
            ->assertOk()
            ->assertDownload('laporan-transaksi-2026-12.csv');
    }

    public function test_bulan_tanpa_transaksi_tetap_mengunduh_header(): void
    {
        $baris = $this->pecahBaris($this->unduh('2026-01'));

        $this->assertCount(1, $baris);
        $this->assertSame(LaporanCsv::KOLOM, $baris[0]);
    }

    public function test_tombol_export_membawa_bulan_aktif(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.reports', ['bulan' => '2026-11']))
            ->assertOk()
            ->assertSee(route('admin.reports.export', ['bulan' => '2026-11']), false);
    }

    public function test_tamu_diarahkan_ke_login_dan_kasir_ditolak(): void
    {
        $this->get(route('admin.reports.export'))->assertRedirect('/login');

        $kasir = User::factory()->create(['role' => UserRole::Kasir]);

        $this->actingAs($kasir)
            ->get(route('admin.reports.export'))
            ->assertForbidden();
    }
}
