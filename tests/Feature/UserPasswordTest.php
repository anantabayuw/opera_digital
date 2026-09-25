<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserPasswordTest extends TestCase
{
    use RefreshDatabase;

    private User $operator;
    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->operator = User::factory()->create([
            'name' => 'Operator Lapangan',
            'role' => 'operator',
            'email' => 'operator@test.com',
            'password' => Hash::make('password123'),
        ]);

        $this->admin = User::factory()->create([
            'name' => 'Admin Utama',
            'role' => 'admin',
            'email' => 'admin@test.com',
            'password' => Hash::make('admin12345'),
        ]);
    }

    public function test_guest_cannot_update_password(): void
    {
        $response = $this->put(route('password.update'), [
            'current_password' => 'password123',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);

        $response->assertRedirect(route('login'));
    }

    public function test_operator_can_update_password_with_valid_current_password(): void
    {
        $response = $this->actingAs($this->operator)
            ->put(route('password.update'), [
                'current_password' => 'password123',
                'password' => 'secretOperator99',
                'password_confirmation' => 'secretOperator99',
            ]);

        $response->assertSessionHas('success');
        $this->operator->refresh();
        $this->assertTrue(Hash::check('secretOperator99', $this->operator->password));
    }

    public function test_operator_cannot_update_password_with_wrong_current_password(): void
    {
        $response = $this->actingAs($this->operator)
            ->put(route('password.update'), [
                'current_password' => 'wrongpassword',
                'password' => 'secretOperator99',
                'password_confirmation' => 'secretOperator99',
            ]);

        $response->assertSessionHasErrors(['current_password']);
        $this->operator->refresh();
        $this->assertTrue(Hash::check('password123', $this->operator->password));
    }

    public function test_operator_cannot_update_password_if_confirmation_mismatches(): void
    {
        $response = $this->actingAs($this->operator)
            ->put(route('password.update'), [
                'current_password' => 'password123',
                'password' => 'secretOperator99',
                'password_confirmation' => 'differentPassword',
            ]);

        $response->assertSessionHasErrors(['password']);
    }

    public function test_operator_cannot_use_same_password_as_current(): void
    {
        $response = $this->actingAs($this->operator)
            ->put(route('password.update'), [
                'current_password' => 'password123',
                'password' => 'password123',
                'password_confirmation' => 'password123',
            ]);

        $response->assertSessionHasErrors(['password']);
    }

    public function test_operator_can_login_with_new_password_after_change(): void
    {
        // 1. Update password
        $this->actingAs($this->operator)
            ->put(route('password.update'), [
                'current_password' => 'password123',
                'password' => 'newSecretPass789',
                'password_confirmation' => 'newSecretPass789',
            ]);

        // 2. Logout
        $this->post(route('logout'));
        $this->assertGuest();

        // 3. Login with new password
        $response = $this->post(route('login.post'), [
            'email' => 'operator@test.com',
            'password' => 'newSecretPass789',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($this->operator);
    }

    public function test_header_contains_ubah_password_menu_and_modal(): void
    {
        $response = $this->actingAs($this->operator)->get(route('dashboard'));
        $response->assertOk();
        $response->assertSee('Ubah Password');
        $response->assertSee('modalUbahPassword');
        $response->assertSee('current_password');
    }
}
