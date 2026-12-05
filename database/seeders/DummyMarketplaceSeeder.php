<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Produk;
use App\Models\Toko;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DummyMarketplaceSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Makanan' => Kategori::firstOrCreate(['nama_kategori' => 'Makanan']),
            'Minuman' => Kategori::firstOrCreate(['nama_kategori' => 'Minuman']),
            'Cemilan' => Kategori::firstOrCreate(['nama_kategori' => 'Cemilan']),
        ];

        $storesData = [
            [
                'seller_name' => 'Bu Sari',
                'seller_email' => 'busari@fooder.test',
                'nama_toko' => 'Warung Nusantara Bu Sari',
                'deskripsi' => 'Masakan rumahan khas Indonesia yang hangat, gurih, dan ramah di kantong mahasiswa.',
                'gambar' => 'toko/warung-nusantara.jpg',
                'jam_buka' => '07:30',
                'jam_tutup' => '20:00',
                'menus' => [
                    [
                        'nama_produk' => 'Nasi Goreng Spesial Kampung',
                        'kategori' => 'Makanan',
                        'tipe' => 'makanan berat',
                        'harga' => 18000,
                        'stok' => 25,
                        'gambar' => 'produk/nasi-goreng.jpg',
                        'deskripsi' => 'Nasi goreng bumbu terasi kampung dengan telur ceplok, suwiran ayam, dan kerupuk renyah.',
                    ],
                    [
                        'nama_produk' => 'Ayam Geprek Sambal Bawang',
                        'kategori' => 'Makanan',
                        'tipe' => 'makanan berat',
                        'harga' => 16000,
                        'stok' => 30,
                        'gambar' => 'produk/ayam-geprek.jpg',
                        'deskripsi' => 'Ayam crispy digeprek dengan sambal bawang pedas segar, lengkap dengan nasi hangat dan lalapan.',
                    ],
                    [
                        'nama_produk' => 'Soto Ayam Lamongan',
                        'kategori' => 'Makanan',
                        'tipe' => 'makanan berat',
                        'harga' => 15000,
                        'stok' => 20,
                        'gambar' => 'produk/soto-ayam.jpg',
                        'deskripsi' => 'Kuah kaldu kuning gurih dengan koya melimpah, suwiran ayam, soun, dan telur rebus.',
                    ],
                ],
            ],
            [
                'seller_name' => 'Kantin Sehat',
                'seller_email' => 'ricebowl@fooder.test',
                'nama_toko' => 'Kantin Sehat & Rice Bowl',
                'deskripsi' => 'Rice bowl praktis bernutrisi dengan pilihan ayam katsu renyah dan beef teriyaki.',
                'gambar' => 'toko/kantin-ricebowl.jpg',
                'jam_buka' => '08:00',
                'jam_tutup' => '21:00',
                'menus' => [
                    [
                        'nama_produk' => 'Chicken Katsu Rice Bowl',
                        'kategori' => 'Makanan',
                        'tipe' => 'makanan berat',
                        'harga' => 22000,
                        'stok' => 18,
                        'gambar' => 'produk/chicken-katsu.jpg',
                        'deskripsi' => 'Dada ayam fillet goreng tepung panko renyah di atas nasi pulen dengan saus katsu dan salad kol.',
                    ],
                    [
                        'nama_produk' => 'Beef Teriyaki Bowl',
                        'kategori' => 'Makanan',
                        'tipe' => 'makanan berat',
                        'harga' => 26000,
                        'stok' => 15,
                        'gambar' => 'produk/beef-teriyaki.jpg',
                        'deskripsi' => 'Irisan daging sapi empuk tumis saus teriyaki manis gurih dengan taburan wijen panggang.',
                    ],
                ],
            ],
            [
                'seller_name' => 'Barista Kampus',
                'seller_email' => 'kopikampus@fooder.test',
                'nama_toko' => 'Kedai Kopi & Matcha Kampus',
                'deskripsi' => 'Kopi susu gula aren, matcha latte premium, dan minuman segar peneman kuliah maupun nugas.',
                'gambar' => 'toko/kedai-kopi.jpg',
                'jam_buka' => '07:00',
                'jam_tutup' => '22:00',
                'menus' => [
                    [
                        'nama_produk' => 'Es Kopi Susu Gula Aren',
                        'kategori' => 'Minuman',
                        'tipe' => 'minuman',
                        'harga' => 14000,
                        'stok' => 40,
                        'gambar' => 'produk/es-kopi-susu.jpg',
                        'deskripsi' => 'Espresso arabika house blend dipadu susu segar creamy dan gula aren organik.',
                    ],
                    [
                        'nama_produk' => 'Iced Matcha Latte',
                        'kategori' => 'Minuman',
                        'tipe' => 'minuman',
                        'harga' => 17000,
                        'stok' => 28,
                        'gambar' => 'produk/matcha-latte.jpg',
                        'deskripsi' => 'Bubuk matcha Uji Jepang autentik berpadu susu segar dingin yang lembut dan wangi.',
                    ],
                    [
                        'nama_produk' => 'Es Teh Leci Segar',
                        'kategori' => 'Minuman',
                        'tipe' => 'minuman',
                        'harga' => 10000,
                        'stok' => 35,
                        'gambar' => 'produk/es-teh-leci.jpg',
                        'deskripsi' => 'Teh seduh segar dengan sirup dan buah leci manis yang menyegarkan dahaga.',
                    ],
                ],
            ],
            [
                'seller_name' => 'Ko Hendra',
                'seller_email' => 'bakmidimsum@fooder.test',
                'nama_toko' => 'Bakmi & Dimsum Corner',
                'deskripsi' => 'Bakmi ayam racikan klasik, pangsit goreng renyah, dan dimsum kukus hangat setiap hari.',
                'gambar' => 'toko/bakmi-dimsum.jpg',
                'jam_buka' => '09:00',
                'jam_tutup' => '21:30',
                'menus' => [
                    [
                        'nama_produk' => 'Bakmi Ayam Pangsit Goreng',
                        'kategori' => 'Makanan',
                        'tipe' => 'makanan berat',
                        'harga' => 19000,
                        'stok' => 22,
                        'gambar' => 'produk/bakmi-ayam.jpg',
                        'deskripsi' => 'Mie keriting kenyal dengan topping ayam kecap manis gurih, sawi hijau, dan pangsit goreng.',
                    ],
                    [
                        'nama_produk' => 'Dimsum Ayam Udang (4 pcs)',
                        'kategori' => 'Cemilan',
                        'tipe' => 'makanan ringan',
                        'harga' => 16000,
                        'stok' => 24,
                        'gambar' => 'produk/dimsum.jpg',
                        'deskripsi' => 'Dimsum siomay padat isi daging ayam dan udang segar disajikan hangat dengan saus chili oil.',
                    ],
                ],
            ],
            [
                'seller_name' => 'Chef Raka',
                'seller_email' => 'dapurburger@fooder.test',
                'nama_toko' => 'Dapur Burger & Toast',
                'deskripsi' => 'Burger daging sapi panggang juicy, keju lumer, dan kentang goreng gurih.',
                'gambar' => 'toko/dapur-burger.jpg',
                'jam_buka' => '10:00',
                'jam_tutup' => '22:00',
                'menus' => [
                    [
                        'nama_produk' => 'Classic Beef Cheeseburger',
                        'kategori' => 'Makanan',
                        'tipe' => 'makanan berat',
                        'harga' => 25000,
                        'stok' => 16,
                        'gambar' => 'produk/beef-burger.jpg',
                        'deskripsi' => 'Patty daging sapi panggang 100%, keju cheddar lumer, selada segar, dan saus spesial dalam bun brioche.',
                    ],
                    [
                        'nama_produk' => 'French Fries Keju',
                        'kategori' => 'Cemilan',
                        'tipe' => 'makanan ringan',
                        'harga' => 13000,
                        'stok' => 30,
                        'gambar' => 'produk/french-fries.jpg',
                        'deskripsi' => 'Kentang goreng renyah di luar lembut di dalam dengan taburan bumbu gurih dan saus keju.',
                    ],
                ],
            ],
            [
                'seller_name' => 'Nadia Sweet',
                'seller_email' => 'dessertbar@fooder.test',
                'nama_toko' => 'Croffle & Dessert Bar',
                'deskripsi' => 'Aneka cemilan manis kekinian, croffle renyah, dan minuman boba susu gula aren.',
                'gambar' => 'toko/dessert-bar.jpg',
                'jam_buka' => '09:30',
                'jam_tutup' => '21:00',
                'menus' => [
                    [
                        'nama_produk' => 'Croffle Cokelat Hazelnut',
                        'kategori' => 'Cemilan',
                        'tipe' => 'makanan ringan',
                        'harga' => 15000,
                        'stok' => 20,
                        'gambar' => 'produk/croffle.jpg',
                        'deskripsi' => 'Croissant waffle panggang renyah berbalut glaze cokelat hazelnut dan remahan kacang.',
                    ],
                    [
                        'nama_produk' => 'Brown Sugar Boba Milk',
                        'kategori' => 'Minuman',
                        'tipe' => 'minuman',
                        'harga' => 16000,
                        'stok' => 26,
                        'gambar' => 'produk/boba-milk.jpg',
                        'deskripsi' => 'Susu segar dingin dengan mutiara tapioka kenyal dimasak dalam sirup gula aren karamel.',
                    ],
                ],
            ],
        ];

        foreach ($storesData as $storeData) {
            $seller = User::updateOrCreate(
                ['email' => $storeData['seller_email']],
                [
                    'nama' => $storeData['seller_name'],
                    'role' => 'seller',
                    'password' => Hash::make('password'),
                ]
            );

            $toko = Toko::updateOrCreate(
                ['user_id' => $seller->id],
                [
                    'nama_toko' => $storeData['nama_toko'],
                    'alamat' => $storeData['deskripsi'],
                    'gambar' => $storeData['gambar'],
                ]
            );

            foreach ($storeData['menus'] as $menu) {
                Produk::updateOrCreate(
                    [
                        'toko_id' => $toko->id,
                        'nama_produk' => $menu['nama_produk'],
                    ],
                    [
                        'kategori_id' => $categories[$menu['kategori']]->id,
                        'deskripsi' => $menu['deskripsi'],
                        'gambar' => $menu['gambar'],
                        'harga' => $menu['harga'],
                        'tipe' => $menu['tipe'],
                        'stok' => $menu['stok'],
                        'in_stock' => true,
                    ]
                );
            }
        }
    }
}
