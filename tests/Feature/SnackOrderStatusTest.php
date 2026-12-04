<?php

namespace Tests\Feature;

use App\Models\DetailPesanan;
use App\Models\Kategori;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\Toko;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class SnackOrderStatusTest extends TestCase
{
    use DatabaseTransactions;

    public function test_order_with_only_snacks_is_ready_after_payment(): void
    {
        [$customer, $pesanan] = $this->createOrder(['makanan ringan']);

        $this->assertSame('menunggu konfirmasi', $pesanan->status);

        $this->actingAs($customer)
            ->post(route('customer.pesanan.bayar', $pesanan))
            ->assertRedirect(route('customer.pesanan.show', $pesanan));

        $this->assertDatabaseHas('pesanan', [
            'id' => $pesanan->id,
            'status' => 'siap diambil',
        ]);
        $this->assertDatabaseHas('antrian', [
            'pesanan_id' => $pesanan->id,
            'status' => 'siap',
        ]);
    }

    public function test_order_with_other_products_still_waits_for_confirmation_after_payment(): void
    {
        [$customer, $pesanan] = $this->createOrder(['makanan ringan', 'makanan berat']);

        $this->actingAs($customer)
            ->post(route('customer.pesanan.bayar', $pesanan))
            ->assertRedirect(route('customer.pesanan.show', $pesanan));

        $this->assertDatabaseHas('pesanan', [
            'id' => $pesanan->id,
            'status' => 'menunggu konfirmasi',
        ]);
        $this->assertDatabaseHas('antrian', [
            'pesanan_id' => $pesanan->id,
            'status' => 'diproses',
        ]);
    }

    private function createOrder(array $productTypes): array
    {
        $seller = User::create([
            'nama' => 'Seller',
            'email' => uniqid('seller-', true) . '@example.test',
            'password' => 'password',
            'role' => 'seller',
        ]);
        $customer = User::create([
            'nama' => 'Customer',
            'email' => uniqid('customer-', true) . '@example.test',
            'password' => 'password',
            'role' => 'customer',
        ]);
        $toko = Toko::create([
            'user_id' => $seller->id,
            'nama_toko' => 'Toko Test',
        ]);
        $kategori = Kategori::create(['nama_kategori' => 'Menu Test']);
        $pesanan = Pesanan::create([
            'user_id' => $customer->id,
            'toko_id' => $toko->id,
            'kode_pesanan' => uniqid('FDR'),
            'tipe_pesanan' => 'online',
            'status' => 'menunggu konfirmasi',
            'total_harga' => count($productTypes) * 10000,
        ]);

        foreach ($productTypes as $type) {
            $produk = Produk::create([
                'toko_id' => $toko->id,
                'kategori_id' => $kategori->id,
                'nama_produk' => 'Produk Test',
                'deskripsi' => 'Produk pengujian.',
                'harga' => 10000,
                'tipe' => $type,
                'stok' => 5,
                'in_stock' => true,
            ]);

            DetailPesanan::create([
                'pesanan_id' => $pesanan->id,
                'produk_id' => $produk->id,
                'jumlah' => 1,
                'harga_satuan' => 10000,
                'total_harga' => 10000,
            ]);
        }

        Pembayaran::create([
            'pesanan_id' => $pesanan->id,
            'metode_pembayaran' => 'qris',
            'status' => 'pending',
        ]);

        return [$customer, $pesanan];
    }
}
