<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AdminUserManagementTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        if (!Schema::hasTable('user')) {
            Schema::create('user', function (Blueprint $table) {
                $table->id();
                $table->string('nama');
                $table->string('email')->unique();
                $table->string('password');
                $table->string('role');
                $table->rememberToken();
                $table->timestamps();
            });

            $migration = require database_path('migrations/2026_11_30_000000_add_is_active_to_user_table.php');
            $migration->up();
        }

        if (!Schema::hasTable('feedbacks')) {
            Schema::create('feedbacks', function (Blueprint $table) {
                $table->id();
                $table->string('status');
                $table->timestamps();
            });
        }
    }

    public function test_admin_can_deactivate_and_reactivate_an_account(): void
    {
        $admin = $this->createUser('admin');
        $customer = $this->createUser('customer');

        $this->actingAs($admin)
            ->patch(route('admin.users.toggle-status', $customer))
            ->assertRedirect();

        $this->assertDatabaseHas('user', [
            'id' => $customer->id,
            'is_active' => false,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.users'))
            ->assertOk()
            ->assertSee('Nonaktif')
            ->assertSee('Aktifkan');

        $this->actingAs($admin)
            ->patch(route('admin.users.toggle-status', $customer))
            ->assertRedirect();

        $this->assertDatabaseHas('user', [
            'id' => $customer->id,
            'is_active' => true,
        ]);
    }

    public function test_inactive_accounts_cannot_log_in_or_access_protected_pages(): void
    {
        $inactiveCustomer = $this->createUser('customer', false);

        $this->post(route('login.store'), [
            'email' => $inactiveCustomer->email,
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->actingAs($inactiveCustomer)
            ->get(route('customer.feedback.create'))
            ->assertForbidden();

        $inactiveAdmin = $this->createUser('admin', false);
        $this->actingAs($inactiveAdmin)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_inactive_seller_can_view_panel_but_cannot_crud_and_is_shadowbanned(): void
    {
        if (!Schema::hasTable('toko')) {
            Schema::create('toko', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id');
                $table->string('nama_toko')->nullable();
                $table->string('gambar')->nullable();
                $table->string('alamat')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('kategori')) {
            Schema::create('kategori', function (Blueprint $table) {
                $table->id();
                $table->string('nama_kategori');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('produk')) {
            Schema::create('produk', function (Blueprint $table) {
                $table->id();
                $table->foreignId('toko_id');
                $table->foreignId('kategori_id');
                $table->string('nama_produk');
                $table->text('deskripsi');
                $table->string('gambar')->nullable();
                $table->float('harga');
                $table->string('tipe')->default('makanan berat');
                $table->integer('stok')->default(10);
                $table->boolean('in_stock')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('pesanan')) {
            Schema::create('pesanan', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id');
                $table->foreignId('toko_id');
                $table->string('kode_pesanan')->unique();
                $table->string('tipe_pesanan')->default('online');
                $table->string('status')->default('menunggu konfirmasi');
                $table->float('total_harga')->default(0);
                $table->timestamps();
            });
        }

        $inactiveSeller = $this->createUser('seller', false);
        $toko = \App\Models\Toko::create([
            'user_id' => $inactiveSeller->id,
            'nama_toko' => 'Toko Shadowban Test',
        ]);
        $kategori = \App\Models\Kategori::create(['nama_kategori' => 'Makanan']);
        $produk = \App\Models\Produk::create([
            'toko_id' => $toko->id,
            'kategori_id' => $kategori->id,
            'nama_produk' => 'Menu Shadowban Test',
            'deskripsi' => 'Deskripsi menu',
            'harga' => 15000,
            'stok' => 10,
            'in_stock' => true,
        ]);

        // 1. Inactive seller can log in and see deactivated indicator
        $this->post(route('login.store'), [
            'email' => $inactiveSeller->email,
            'password' => 'password',
        ])->assertRedirect(route('seller.dashboard'));

        $this->actingAs($inactiveSeller)
            ->get(route('seller.dashboard'))
            ->assertOk()
            ->assertSee('Akun Dinonaktifkan');

        // 2. Inactive seller cannot perform CRUD (POST/PUT/DELETE)
        $this->actingAs($inactiveSeller)
            ->post(route('seller.produk.store'), ['nama_produk' => 'Baru'])
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->actingAs($inactiveSeller)
            ->delete(route('seller.produk.destroy', $produk))
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseHas('produk', ['id' => $produk->id]);

        // 3. Shadowbanned from customer home, menu, and store detail
        $customer = $this->createUser('customer');
        $this->actingAs($customer);

        $this->get('/')
            ->assertOk()
            ->assertDontSee('Toko Shadowban Test')
            ->assertDontSee('Menu Shadowban Test');

        $this->get(route('customer.menu.index'))
            ->assertOk()
            ->assertDontSee('Menu Shadowban Test');

        $this->get(route('customer.toko.show', $toko))
            ->assertNotFound();

        $this->get(route('customer.menu.show', $produk))
            ->assertNotFound();
    }

    public function test_admin_cannot_deactivate_the_account_they_are_using(): void
    {
        $admin = $this->createUser('admin');

        $this->actingAs($admin)
            ->patch(route('admin.users.toggle-status', $admin))
            ->assertRedirect()
            ->assertSessionHasErrors();

        $this->assertDatabaseHas('user', [
            'id' => $admin->id,
            'is_active' => true,
        ]);
    }

    private function createUser(string $role, bool $isActive = true): User
    {
        return User::create([
            'nama' => ucfirst($role).' Management Test',
            'email' => uniqid($role.'-management-', true).'@example.test',
            'password' => 'password',
            'role' => $role,
            'is_active' => $isActive,
        ]);
    }
}
