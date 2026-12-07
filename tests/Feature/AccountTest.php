<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AccountTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_is_redirected_to_login_when_opening_account_page(): void
    {
        $this->get(route('account.edit'))->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_see_account_page(): void
    {
        $user = User::factory()->create([
            'name' => 'Steven',
            'email' => 'steven@example.com',
        ]);

        $response = $this->actingAs($user)->get(route('account.edit'));

        $response->assertOk();
        $response->assertSee('Steven');
        $response->assertSee('steven@example.com');
    }

    public function test_user_can_update_name_and_email(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->from(route('account.edit'))
            ->put(route('account.update'), [
                'name' => 'Nama Baru',
                'email' => 'baru@example.com',
            ]);

        $response->assertRedirect(route('account.edit'));
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Nama Baru',
            'email' => 'baru@example.com',
        ]);
    }

    public function test_user_can_update_password(): void
    {
        $user = User::factory()->create(['password' => 'password123']);

        $response = $this->actingAs($user)->put(route('account.update'), [
            'name' => $user->name,
            'email' => $user->email,
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check('newpassword123', $user->fresh()->password));
    }

    public function test_user_cannot_use_email_owned_by_another_user(): void
    {
        User::factory()->create(['email' => 'taken@example.com']);
        $user = User::factory()->create(['email' => 'mine@example.com']);

        $response = $this->actingAs($user)->put(route('account.update'), [
            'name' => $user->name,
            'email' => 'taken@example.com',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'email' => 'mine@example.com',
        ]);
    }

    public function test_user_can_delete_own_account(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->delete(route('account.destroy'));

        $response->assertRedirect(route('login'));
        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }
}
