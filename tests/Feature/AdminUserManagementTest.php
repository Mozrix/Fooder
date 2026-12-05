<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AdminUserManagementTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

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

        Schema::create('feedbacks', function (Blueprint $table) {
            $table->id();
            $table->string('status');
            $table->timestamps();
        });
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

        foreach ([
            ['seller', 'seller.dashboard'],
            ['admin', 'admin.dashboard'],
        ] as [$role, $routeName]) {
            $inactiveUser = $this->createUser($role, false);

            $this->actingAs($inactiveUser)
                ->get(route($routeName))
                ->assertForbidden();
        }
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
