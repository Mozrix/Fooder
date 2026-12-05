<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class CustomerFeedbackTest extends TestCase
{
    use DatabaseTransactions;

    public function test_customer_can_open_feedback_form_from_footer(): void
    {
        $customer = $this->createUser('customer');

        $this->actingAs($customer)
            ->get(route('customer.feedback.create'))
            ->assertOk()
            ->assertSee('Kirim Feedback')
            ->assertSee('Feedback');
    }

    public function test_protected_pages_are_not_cached_by_the_browser(): void
    {
        $protectedRoutes = [
            'customer' => 'customer.feedback.create',
            'seller' => 'seller.dashboard',
            'admin' => 'admin.dashboard',
        ];

        foreach ($protectedRoutes as $role => $routeName) {
            $response = $this->actingAs($this->createUser($role))->get(route($routeName));

            $response->assertOk();
            $this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
            $this->assertSame('no-cache', $response->headers->get('Pragma'));
            $this->assertSame('0', $response->headers->get('Expires'));
        }
    }

    public function test_customer_feedback_is_saved_for_admin_follow_up(): void
    {
        $customer = $this->createUser('customer');

        $this->actingAs($customer)
            ->post(route('customer.feedback.store'), [
                'subjek' => 'Kendala pemesanan',
                'pesan' => 'Pembayaran saya belum terkonfirmasi.',
            ])
            ->assertRedirect(route('customer.feedback.create'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('feedbacks', [
            'user_id' => $customer->id,
            'subjek' => 'Kendala pemesanan',
            'pesan' => 'Pembayaran saya belum terkonfirmasi.',
            'status' => 'baru',
        ]);
    }

    public function test_guest_must_log_in_before_submitting_feedback(): void
    {
        $this->post(route('customer.feedback.store'), [
            'subjek' => 'Kendala pemesanan',
            'pesan' => 'Pembayaran saya belum terkonfirmasi.',
        ])->assertRedirect(route('login'));
    }

    public function test_non_customer_cannot_submit_feedback(): void
    {
        $seller = $this->createUser('seller');

        $this->actingAs($seller)
            ->post(route('customer.feedback.store'), [
                'subjek' => 'Kendala pemesanan',
                'pesan' => 'Pembayaran saya belum terkonfirmasi.',
            ])
            ->assertForbidden();
    }

    private function createUser(string $role): User
    {
        return User::create([
            'nama' => ucfirst($role) . ' Feedback Test',
            'email' => uniqid($role . '-feedback-', true) . '@example.test',
            'password' => 'password',
            'role' => $role,
        ]);
    }
}
