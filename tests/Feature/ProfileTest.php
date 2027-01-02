<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_is_displayed(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/profile');

        $response->assertOk();
    }

    public function test_student_can_update_name_but_cannot_change_email(): void
    {
        $user = User::factory()->create([
            'role' => 'mahasiswa',
            'email' => 'student@example.com',
        ]);

        $response = $this->actingAs($user)->patch('/profile', [
            'name' => 'Test Student',
            'email' => 'new-email@example.com',
        ]);

        $response->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $user->refresh();

        $this->assertSame('Test Student', $user->name);
        $this->assertSame('student@example.com', $user->email);
    }

    public function test_lecturer_can_update_email(): void
    {
        $user = User::factory()->create([
            'role' => 'dosen',
            'email' => 'lecturer@example.com',
        ]);

        $response = $this->actingAs($user)->patch('/profile', [
            'name' => 'Test Lecturer',
            'email' => 'new-lecturer@example.com',
        ]);

        $response->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $user->refresh();

        $this->assertSame('new-lecturer@example.com', $user->email);
        $this->assertNull($user->email_verified_at);
    }

    public function test_student_cannot_deactivate_their_account(): void
    {
        $user = User::factory()->create([
            'role' => 'mahasiswa',
        ]);

        $response = $this->actingAs($user)->delete('/profile', [
            'password' => 'password',
        ]);

        $response->assertForbidden();

        $this->assertAuthenticated();
        $this->assertSame('aktif', $user->fresh()->status_akun);
    }

    public function test_admin_can_deactivate_their_account(): void
    {
        $user = User::factory()->create([
            'role' => 'admin',
        ]);

        $response = $this->actingAs($user)->delete('/profile', [
            'password' => 'password',
        ]);

        $response->assertSessionHasNoErrors()
            ->assertRedirect('/');

        $this->assertGuest();
        $this->assertSame('nonaktif', $user->fresh()->status_akun);
    }

    public function test_wrong_password_prevents_account_deactivation(): void
    {
        $user = User::factory()->create([
            'role' => 'admin',
        ]);

        $response = $this->actingAs($user)
            ->from('/profile')
            ->delete('/profile', [
                'password' => 'wrong-password',
            ]);

        $response->assertSessionHasErrorsIn('userDeletion', 'password')
            ->assertRedirect('/profile');

        $this->assertSame('aktif', $user->fresh()->status_akun);
    }
}
