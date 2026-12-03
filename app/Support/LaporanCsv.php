<?php

namespace App\Support;

/**
 * Penulis berkas CSV laporan transaksi admin (PRD AD-03g, F-76).
 *
 * Format sengaja memakai CSV native agar tidak menambah dependency:
 * - pemisah `;` supaya Excel dengan locale Indonesia tidak menumpuk kolom,
 * - BOM UTF-8 agar huruf beraksen tetap terbaca,
 * - angka Rupiah ditulis integer mentah agar bisa dijumlahkan,
 * - tanggal dan jam dipisah serta dipaksa teks agar tidak terpotong oleh lebar
 *   kolom bawaan Excel; kode dan nomor antrean juga dipaksa teks agar nol depan
 *   tidak hilang.
 */
class LaporanCsv
{
    private const PEMISAH = ';';

    /**
     * @var list<string>
     */
    public const KOLOM = [
        'Tanggal',
        'Jam',
        'Kode',
        'Antrean',
        'Pelanggan',
        'Tipe',
        'Metode',
        'Status',
        'Total',
        'Diterima',
        'Kembalian',
        'Sumber',
    ];

    /**
     * Menulis BOM dan baris header. Dipanggil sekali di awal berkas.
     *
     * @param  resource  $keluaran
     */
    public function tulisPembuka($keluaran): void
    {
        fwrite($keluaran, "\xEF\xBB\xBF");
        $this->baris($keluaran, self::KOLOM);
    }

    /**
     * Menulis satu transaksi dari array `ReportService::transaksi()`.
     *
     * @param  resource  $keluaran
     * @param  array<string, mixed>  $transaksi
     */
    public function tulisTransaksi($keluaran, array $transaksi): void
    {
        $this->baris($keluaran, [
            $this->teksPaksa($transaksi['created_date'] ?? null),
            $this->teksPaksa($transaksi['created_time'] ?? null),
            $this->teksPaksa($transaksi['code'] ?? null),
            $this->teksPaksa($transaksi['queue'] ?? null),
            $this->teks($transaksi['customer'] ?? null),
            $this->teks($transaksi['tipe_pesanan_label'] ?? null),
            $this->teks($transaksi['method_label'] ?? null),
            $this->teks($transaksi['status_label'] ?? null),
            (int) ($transaksi['total'] ?? 0),
            $transaksi['cash_received'] === null ? '' : (int) $transaksi['cash_received'],
            $transaksi['change'] === null ? '' : (int) $transaksi['change'],
            $this->teks($transaksi['source_label'] ?? null),
        ]);
    }

    /**
     * @param  resource  $keluaran
     * @param  array<int, int|string>  $nilai
     */
    private function baris($keluaran, array $nilai): void
    {
        fputcsv($keluaran, $nilai, self::PEMISAH, '"', '');
    }

    /**
     * Teks biasa dengan pengaman formula injection: sel yang diawali
     * `=`, `+`, `-`, `@`, tab, atau CR diberi awalan apostrof.
     */
    private function teks(?string $nilai): string
    {
        $nilai = trim((string) $nilai);

        if ($nilai === '') {
            return '';
        }

        if (in_array($nilai[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'".$nilai;
        }

        return $nilai;
    }

    /**
     * Tanggal, jam, kode pesanan, dan nomor antrean dipaksa menjadi teks di
     * Excel lewat rumus `="..."`. Tanpa ini `007` berubah menjadi `7`, dan
     * tanggal-waktu `Y-m-d H:i` terpotong atau tampil `########` karena lebar
     * kolom bawaan CSV hanya sekitar 8 karakter. Karena itu tanggal (`d/m/y`)
     * dan jam (`H:i`) ditulis sebagai dua kolom pendek.
     */
    private function teksPaksa(?string $nilai): string
    {
        $nilai = (string) $nilai;

        if ($nilai === '') {
            return '';
        }

        return '="'.str_replace('"', '""', $nilai).'"';
    }
}
