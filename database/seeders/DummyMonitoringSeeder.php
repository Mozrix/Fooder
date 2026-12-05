<?php

namespace Database\Seeders;

use App\Models\Antrian;
use App\Models\DetailPesanan;
use App\Models\Feedback;
use App\Models\HistoriStok;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DummyMonitoringSeeder extends Seeder
{
    public function run(): void
    {
        $customersData = [
            ['nama' => 'Rina Putri', 'email' => 'rina.putri@fooder.test'],
            ['nama' => 'Dimas Pratama', 'email' => 'dimas.pratama@fooder.test'],
            ['nama' => 'Ayu Lestari', 'email' => 'ayu.lestari@fooder.test'],
        ];

        $customers = [];
        foreach ($customersData as $c) {
            $customers[] = User::updateOrCreate(
                ['email' => $c['email']],
                [
                    'nama' => $c['nama'],
                    'role' => 'customer',
                    'password' => Hash::make('password'),
                    'is_active' => true,
                ]
            );
        }

        $products = Produk::with('toko')->get();
        if ($products->isEmpty()) {
            return;
        }

        $ordersSpec = [
            [
                'kode' => 'ORD-20261205-001',
                'customer_idx' => 0,
                'product_name' => 'Nasi Goreng Spesial Kampung',
                'qty' => 2,
                'tipe' => 'online',
                'status' => 'selesai',
                'pay_method' => 'qris',
                'pay_status' => 'paid',
                'queue_num' => 101,
                'queue_status' => 'selesai',
                'hours_ago' => 5,
            ],
            [
                'kode' => 'ORD-20261205-002',
                'customer_idx' => 1,
                'product_name' => 'Chicken Katsu Rice Bowl',
                'qty' => 1,
                'tipe' => 'online',
                'status' => 'siap diambil',
                'pay_method' => 'e-wallet',
                'pay_status' => 'paid',
                'queue_num' => 102,
                'queue_status' => 'siap',
                'hours_ago' => 3,
            ],
            [
                'kode' => 'ORD-20261205-003',
                'customer_idx' => 2,
                'product_name' => 'Es Kopi Susu Gula Aren',
                'qty' => 3,
                'tipe' => 'walk-in',
                'status' => 'diprosses',
                'pay_method' => 'qris',
                'pay_status' => 'paid',
                'queue_num' => 103,
                'queue_status' => 'diproses',
                'hours_ago' => 2,
            ],
            [
                'kode' => 'ORD-20261205-004',
                'customer_idx' => 0,
                'product_name' => 'Bakmi Ayam Pangsit Goreng',
                'qty' => 2,
                'tipe' => 'online',
                'status' => 'diprosses',
                'pay_method' => 'transfer bank',
                'pay_status' => 'paid',
                'queue_num' => 104,
                'queue_status' => 'diproses',
                'hours_ago' => 1,
            ],
            [
                'kode' => 'ORD-20261205-005',
                'customer_idx' => 1,
                'product_name' => 'Classic Beef Cheeseburger',
                'qty' => 1,
                'tipe' => 'walk-in',
                'status' => 'menunggu konfirmasi',
                'pay_method' => 'cash',
                'pay_status' => 'pending',
                'queue_num' => 105,
                'queue_status' => 'diproses',
                'hours_ago' => 1,
            ],
            [
                'kode' => 'ORD-20261205-006',
                'customer_idx' => 2,
                'product_name' => 'Croffle Cokelat Hazelnut',
                'qty' => 2,
                'tipe' => 'online',
                'status' => 'selesai',
                'pay_method' => 'qris',
                'pay_status' => 'paid',
                'queue_num' => 106,
                'queue_status' => 'selesai',
                'hours_ago' => 4,
            ],
            [
                'kode' => 'ORD-20261205-007',
                'customer_idx' => 0,
                'product_name' => 'Iced Matcha Latte',
                'qty' => 2,
                'tipe' => 'online',
                'status' => 'dibatalkan',
                'pay_method' => 'e-wallet',
                'pay_status' => 'failed',
                'queue_num' => null,
                'queue_status' => null,
                'hours_ago' => 6,
            ],
            [
                'kode' => 'ORD-20261205-008',
                'customer_idx' => 1,
                'product_name' => 'Ayam Geprek Sambal Bawang',
                'qty' => 2,
                'tipe' => 'online',
                'status' => 'selesai',
                'pay_method' => 'qris',
                'pay_status' => 'paid',
                'queue_num' => 107,
                'queue_status' => 'selesai',
                'hours_ago' => 7,
            ],
        ];

        foreach ($ordersSpec as $spec) {
            $produk = $products->firstWhere('nama_produk', $spec['product_name']) ?? $products->first();
            $customer = $customers[$spec['customer_idx'] % count($customers)];
            $subtotal = $produk->harga * $spec['qty'];
            $timestamp = now()->subHours($spec['hours_ago']);

            $pesanan = Pesanan::updateOrCreate(
                ['kode_pesanan' => $spec['kode']],
                [
                    'user_id' => $customer->id,
                    'toko_id' => $produk->toko_id,
                    'tipe_pesanan' => $spec['tipe'],
                    'status' => $spec['status'],
                    'total_harga' => $subtotal,
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ]
            );

            DetailPesanan::updateOrCreate(
                [
                    'pesanan_id' => $pesanan->id,
                    'produk_id' => $produk->id,
                ],
                [
                    'jumlah' => $spec['qty'],
                    'harga_satuan' => $produk->harga,
                    'total_harga' => $subtotal,
                ]
            );

            Pembayaran::updateOrCreate(
                ['pesanan_id' => $pesanan->id],
                [
                    'metode_pembayaran' => $spec['pay_method'],
                    'status' => $spec['pay_status'],
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ]
            );

            if ($spec['queue_num'] !== null) {
                Antrian::updateOrCreate(
                    ['pesanan_id' => $pesanan->id],
                    [
                        'nomor_antrian' => $spec['queue_num'],
                        'status' => $spec['queue_status'],
                        'created_at' => $timestamp,
                        'updated_at' => $timestamp,
                    ]
                );
            }
        }

        // Histori Stok dummy (idempotent by keterangan)
        $stockLogs = [
            ['product_name' => 'Nasi Goreng Spesial Kampung', 'tipe' => 'manual', 'sebelum' => 10, 'perubahan' => 17, 'setelah' => 27, 'keterangan' => 'Restock pagi dapur utama', 'hours_ago' => 8],
            ['product_name' => 'Nasi Goreng Spesial Kampung', 'tipe' => 'otomatis', 'sebelum' => 27, 'perubahan' => -2, 'setelah' => 25, 'keterangan' => 'Pengurangan otomatis pesanan ORD-20261205-001', 'hours_ago' => 5],
            ['product_name' => 'Chicken Katsu Rice Bowl', 'tipe' => 'manual', 'sebelum' => 12, 'perubahan' => 7, 'setelah' => 19, 'keterangan' => 'Tambah porsi siang', 'hours_ago' => 6],
            ['product_name' => 'Chicken Katsu Rice Bowl', 'tipe' => 'otomatis', 'sebelum' => 19, 'perubahan' => -1, 'setelah' => 18, 'keterangan' => 'Pengurangan otomatis pesanan ORD-20261205-002', 'hours_ago' => 3],
            ['product_name' => 'Es Kopi Susu Gula Aren', 'tipe' => 'otomatis', 'sebelum' => 43, 'perubahan' => -3, 'setelah' => 40, 'keterangan' => 'Pengurangan otomatis pesanan ORD-20261205-003', 'hours_ago' => 2],
            ['product_name' => 'Bakmi Ayam Pangsit Goreng', 'tipe' => 'otomatis', 'sebelum' => 24, 'perubahan' => -2, 'setelah' => 22, 'keterangan' => 'Pengurangan otomatis pesanan ORD-20261205-004', 'hours_ago' => 1],
            ['product_name' => 'Croffle Cokelat Hazelnut', 'tipe' => 'manual', 'sebelum' => 8, 'perubahan' => 14, 'setelah' => 22, 'keterangan' => 'Batch panggang sore', 'hours_ago' => 5],
            ['product_name' => 'Croffle Cokelat Hazelnut', 'tipe' => 'otomatis', 'sebelum' => 22, 'perubahan' => -2, 'setelah' => 20, 'keterangan' => 'Pengurangan otomatis pesanan ORD-20261205-006', 'hours_ago' => 4],
        ];

        foreach ($stockLogs as $log) {
            $produk = $products->firstWhere('nama_produk', $log['product_name']) ?? $products->first();
            $actorId = $produk->toko?->user_id ?? $customers[0]->id;
            $timestamp = now()->subHours($log['hours_ago']);

            HistoriStok::updateOrCreate(
                [
                    'produk_id' => $produk->id,
                    'keterangan' => $log['keterangan'],
                ],
                [
                    'user_id' => $actorId,
                    'tipe' => $log['tipe'],
                    'jumlah_sebelum' => $log['sebelum'],
                    'jumlah_perubahan' => $log['perubahan'],
                    'jumlah_setelah' => $log['setelah'],
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ]
            );
        }

        // Feedback customer dummy
        $feedbacksSpec = [
            [
                'customer_idx' => 0,
                'subjek' => 'Pembayaran QRIS sangat cepat dan praktis',
                'pesan' => 'Saya baru saja memesan Nasi Goreng Spesial Kampung di Warung Nusantara Bu Sari. Proses scan QRIS langsung terkonfirmasi dan antrean juga cepat.',
                'status' => 'baru',
                'hours_ago' => 2,
            ],
            [
                'customer_idx' => 1,
                'subjek' => 'Mohon tambah opsi level pedas di menu geprek',
                'pesan' => 'Ayam gepreknya enak, tapi akan lebih mantap kalau di halaman menu ada pilihan level pedas 1 sampai 5 sebelum checkout.',
                'status' => 'baru',
                'hours_ago' => 4,
            ],
            [
                'customer_idx' => 2,
                'subjek' => 'Notifikasi pesanan siap diambil sangat membantu',
                'pesan' => 'Fitur status antrean membuat saya tidak perlu menunggu lama di depan kedai kopi saat jam istirahat kuliah.',
                'status' => 'dibaca',
                'hours_ago' => 9,
            ],
            [
                'customer_idx' => 0,
                'subjek' => 'Kendala stok sempat habis saat jam makan siang',
                'pesan' => 'Tadi sekitar pukul 12.30 beberapa menu rice bowl sudah habis, semoga ke depannya porsinya bisa ditambah lagi.',
                'status' => 'dibaca',
                'hours_ago' => 24,
            ],
        ];

        foreach ($feedbacksSpec as $fb) {
            $customer = $customers[$fb['customer_idx'] % count($customers)];
            $timestamp = now()->subHours($fb['hours_ago']);

            Feedback::updateOrCreate(
                [
                    'user_id' => $customer->id,
                    'subjek' => $fb['subjek'],
                ],
                [
                    'pesan' => $fb['pesan'],
                    'status' => $fb['status'],
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ]
            );
        }
    }
}
