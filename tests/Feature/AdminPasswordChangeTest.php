<?php

namespace Tests\Feature;

use App\Models\Admin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminPasswordChangeTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_admin_settings(): void
    {
        $this->get(route('admin.settings.edit'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_view_settings_page(): void
    {
        $admin = Admin::create([
            'email' => 'admin@example.com',
            'password' => 'changeme',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.settings.edit'))
            ->assertOk()
            ->assertSee('Change Admin Password')
            ->assertSee('admin@example.com');
    }

    public function test_admin_can_change_password_with_valid_current_password(): void
    {
        $admin = Admin::create([
            'email' => 'admin@example.com',
            'password' => 'changeme',
        ]);

        $response = $this->actingAs($admin)->put(route('admin.settings.password'), [
            'current_password' => 'changeme',
            'password' => 'new-strong-password',
            'password_confirmation' => 'new-strong-password',
        ]);

        $response->assertRedirect(route('admin.settings.edit'));
        $response->assertSessionHas('success');

        $admin->refresh();
        $this->assertTrue(Hash::check('new-strong-password', $admin->password));
        $this->assertFalse(Hash::check('changeme', $admin->password));
    }

    public function test_admin_cannot_change_password_with_wrong_current_password(): void
    {
        $admin = Admin::create([
            'email' => 'admin@example.com',
            'password' => 'changeme',
        ]);

        $response = $this->actingAs($admin)
            ->from(route('admin.settings.edit'))
            ->put(route('admin.settings.password'), [
                'current_password' => 'wrong-password',
                'password' => 'new-strong-password',
                'password_confirmation' => 'new-strong-password',
            ]);

        $response->assertRedirect(route('admin.settings.edit'));
        $response->assertSessionHasErrors('current_password');

        $this->assertTrue(Hash::check('changeme', $admin->fresh()->password));
    }

    public function test_new_password_must_be_confirmed_and_at_least_8_chars(): void
    {
        $admin = Admin::create([
            'email' => 'admin@example.com',
            'password' => 'changeme',
        ]);

        $response = $this->actingAs($admin)
            ->from(route('admin.settings.edit'))
            ->put(route('admin.settings.password'), [
                'current_password' => 'changeme',
                'password' => 'short',
                'password_confirmation' => 'mismatch',
            ]);

        $response->assertRedirect(route('admin.settings.edit'));
        $response->assertSessionHasErrors('password');

        $this->assertTrue(Hash::check('changeme', $admin->fresh()->password));
    }
}
