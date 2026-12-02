<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Promo;
use App\Models\StoreHour;
use App\Models\StoreSetting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

/**
 * Data kanonik untuk halaman publik (Pelanggan A), Pelanggan B, kasir, dan
 * admin. Sumber menu mengikuti docs/DATABASE.md §10.2.
 */
class PelangganASeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['nama' => 'Kopi', 'slug' => 'kopi', 'urutan' => 1],
            ['nama' => 'Bukan Kopi', 'slug' => 'bukan-kopi', 'urutan' => 2],
            ['nama' => 'Makanan & Camilan', 'slug' => 'makanan-camilan', 'urutan' => 3],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(['slug' => $category['slug']], $category);
        }

        $categoryId = Category::pluck('id', 'slug');

        $menus = [
            ['slug' => 'varya-signature', 'nama' => 'Varya Signature', 'category' => 'kopi', 'harga' => 22000, 'tersedia' => true,
                'deskripsi' => 'Espresso blend, gula aren murni & fresh milk gurih.', 'foto' => 'images/menus/varya-signature.jpg'],
            ['slug' => 'americano-street', 'nama' => 'Americano Street', 'category' => 'kopi', 'harga' => 18000, 'tersedia' => true,
                'deskripsi' => 'Double shot arabika Gayo dengan aroma fruity segar.', 'foto' => 'images/menus/americano-street.jpg'],
            ['slug' => 'matcha-creamy', 'nama' => 'Matcha Creamy', 'category' => 'bukan-kopi', 'harga' => 24000, 'tersedia' => true,
                'deskripsi' => 'Pure Uji matcha Jepang berpadu susu kental lembut.', 'foto' => 'images/menus/matcha-creamy.jpg'],
            ['slug' => 'sunset-mocktail', 'nama' => 'Sunset Mocktail', 'category' => 'bukan-kopi', 'harga' => 26000, 'tersedia' => true,
                'deskripsi' => 'Cold brew, sari jeruk citrus, soda & rosemary segar.', 'foto' => 'images/menus/sunset-mocktail.jpg'],
            ['slug' => 'artisan-jasmine', 'nama' => 'Artisan Jasmine', 'category' => 'bukan-kopi', 'harga' => 18000, 'tersedia' => true,
                'deskripsi' => 'Seduhan daun teh Jawa dengan aroma melati alami.', 'foto' => 'images/menus/artisan-jasmine.jpg'],
            ['slug' => 'caramel-macchiato', 'nama' => 'Caramel Macchiato', 'category' => 'kopi', 'harga' => 25000, 'tersedia' => true,
                'deskripsi' => 'Espresso bold dengan saus karamel gurih manis.', 'foto' => 'images/menus/caramel-macchiato.jpg'],
            ['slug' => 'roti-bakar-mix', 'nama' => 'Roti Bakar Mix', 'category' => 'makanan-camilan', 'harga' => 20000, 'tersedia' => true,
                'deskripsi' => 'Roti tebal panggang krispi, limpahan cokelat & keju.', 'foto' => 'images/menus/roti-bakar-mix.jpg'],
            ['slug' => 'truffle-fries', 'nama' => 'Truffle Fries', 'category' => 'makanan-camilan', 'harga' => 22000, 'tersedia' => true,
                'deskripsi' => 'Kentang goreng renyah aroma truffle dan taburan keju.', 'foto' => 'images/menus/truffle-fries.jpg'],
            ['slug' => 'bowl-sambal-matah', 'nama' => 'Bowl Sambal Matah', 'category' => 'makanan-camilan', 'harga' => 28000, 'tersedia' => true,
                'deskripsi' => 'Ayam krispi renyah, sambal matah segar & telur mata sapi.', 'foto' => 'images/menus/bowl-sambal-matah.jpg'],
            ['slug' => 'almond-croissant', 'nama' => 'Almond Croissant', 'category' => 'makanan-camilan', 'harga' => 26000, 'tersedia' => true,
                'deskripsi' => 'Pastry butter renyah dengan isian pasta almond legit.', 'foto' => 'images/menus/almond-croissant.jpg'],
            ['slug' => 'dimsum-mentai', 'nama' => 'Dimsum Mentai', 'category' => 'makanan-camilan', 'harga' => 24000, 'tersedia' => true,
                'deskripsi' => 'Dimsum ayam udang lembut dengan saus mentai gurih.', 'foto' => 'images/menus/dimsum-mentai.jpg'],
            ['slug' => 'cold-brew-grit', 'nama' => 'Cold Brew Grit', 'category' => 'kopi', 'harga' => 30000, 'tersedia' => false,
                'deskripsi' => 'Seduh dingin 24 jam single origin Flores Bajawa.', 'foto' => 'images/menus/cold-brew-grit.jpg'],
        ];

        foreach ($menus as $index => $menu) {
            Menu::updateOrCreate(
                ['slug' => $menu['slug']],
                [
                    'category_id' => $categoryId[$menu['category']],
                    'nama' => $menu['nama'],
                    'harga' => $menu['harga'],
                    'deskripsi' => $menu['deskripsi'],
                    'foto' => $menu['foto'],
                    'tersedia' => $menu['tersedia'],
                    'urutan' => $index + 1,
                ],
            );
        }

        // Tanggal promo relatif terhadap hari seed agar banner tetap aktif
        // kapan pun database dibuat ulang (data ini bisa diubah admin).
        $hariIni = Carbon::now('Asia/Jakarta');

        $promos = [
            [
                'judul' => 'Ngopi Sore Varya',
                'deskripsi' => 'Nikmati potongan harga untuk semua kopi susu setiap hari pukul 15.00-18.00.',
                'gambar' => 'images/promos/unggahan-promo-bCtwFxGN2CKKHCLvqqcuNcyg.jpeg',
                'urutan' => 1,
                'aktif' => true,
                'mulai' => $hariIni->copy()->subMonths(2)->toDateString(),
                'berakhir' => $hariIni->copy()->addMonths(6)->toDateString(),
            ],
            [
                'judul' => 'Paket Nongkrong',
                'deskripsi' => 'Dua kopi pilihan plus satu camilan favorit untuk teman ngobrol sore ini.',
                'gambar' => 'images/promos/unggahan-promo-rjUCYy9fqVaII8EmUb8hWV4P.jpg',
                'urutan' => 2,
                'aktif' => true,
                'mulai' => $hariIni->copy()->subWeeks(3)->toDateString(),
                'berakhir' => $hariIni->copy()->addMonths(4)->toDateString(),
            ],
            [
                'judul' => 'Matcha Season',
                'deskripsi' => 'Varian matcha creamy dengan harga spesial selama musim hujan.',
                'gambar' => 'images/promos/unggahan-promo-yyrl4f8kitt5RUSDWHpB2VAt.png',
                'urutan' => 3,
                'aktif' => true,
                'mulai' => $hariIni->copy()->subMonths(1)->toDateString(),
                'berakhir' => null,
            ],
        ];

        foreach ($promos as $promo) {
            Promo::updateOrCreate(['judul' => $promo['judul']], $promo);
        }

        StoreSetting::updateOrCreate(
            ['id' => 1],
            [
                'nama_toko' => 'Kedai Kopi Varya',
                'tagline' => 'Tempat Nongkrong // Komunitas // Ruang Kreasi',
                'sejarah' => 'KEDAI KOPI VARYA lahir di sudut jalan perkotaan sebagai titik temu bagi para '
                    .'pecinta kopi, kreator visual, penjelajah jalan, dan musisi lokal. Kami memadukan '
                    .'denyut jalan dengan teknik seduh presisi standar barista dunia. Setiap cangkir menyajikan '
                    .'biji kopi nusantara pilihan yang dipanggang segar, dipadukan gula aren autentik, susu '
                    .'artisan, dan rempah alami lokal. Varya bukan sekadar tempat minum espresso cepat saja; '
                    .'ini adalah ruang kolaboratif terbuka untuk berdiskusi santai, mengerjakan tugas kreatif '
                    .'hingga larut, atau sekadar bertukar playlist favorit.',
                'alamat' => 'Jl. Raya Wonokromo No.16, Wonokromo, Kec. Wonokromo, Surabaya, Jawa Timur 60243',
                'maps_url' => 'https://maps.google.com/?q=Kedai+Kopi+Varya+Wonokromo+Surabaya',
                'maps_embed' => null,
                'foto_tentang' => 'images/toko/unggahan-iqMXjn7n4CK62ea73GEplpBy.webp',
                'telepon' => '+62 812 3456 7890',
                'whatsapp' => '6281234567890',
                'instagram' => '@kedaikopivarya',
                'fasilitas' => [
                    'PS Box Gratis',
                    'WiFi Cepat',
                    'Colokan Listrik',
                    'Area Outdoor',
                    'Ruang Komunitas',
                    'Mushola',
                    'Parkir Motor',
                ],
            ],
        );

        foreach (range(0, 6) as $hari) {
            StoreHour::updateOrCreate(
                ['hari' => $hari],
                [
                    'jam_buka' => '08:00:00',
                    'jam_tutup' => '23:00:00',
                    'tutup' => false,
                ],
            );
        }
    }
}
