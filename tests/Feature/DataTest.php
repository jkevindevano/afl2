<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class DataTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_is_redirected_to_login_from_data_page(): void
    {
        $this->get(route('data.index'))->assertRedirect(route('login'));
    }

    public function test_regular_user_gets_403_on_data_page(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('data.index'))
            ->assertForbidden();
    }

    public function test_admin_can_see_all_users(): void
    {
        $admin = User::factory()->admin()->create(['name' => 'Findora Admin']);
        $user = User::factory()->create(['name' => 'Regular User']);

        $response = $this->actingAs($admin)->get(route('data.index'));

        $response->assertOk();
        $response->assertSee($admin->email);
        $response->assertSee($user->email);
        $response->assertSee('Regular User');
    }

    public function test_admin_can_delete_another_user(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create();

        $response = $this->actingAs($admin)
            ->from(route('data.index'))
            ->delete(route('data.destroy', $user));

        $response->assertRedirect(route('data.index'));
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_admin_cannot_delete_own_account_from_data_page(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)
            ->from(route('data.index'))
            ->delete(route('data.destroy', $admin));

        $response->assertRedirect(route('data.index'));
        $response->assertSessionHasErrors('delete');
        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_regular_user_cannot_delete_another_user(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $response = $this->actingAs($user)->delete(route('data.destroy', $otherUser));

        $response->assertForbidden();
        $this->assertDatabaseHas('users', ['id' => $otherUser->id]);
    }

    public function test_only_admin_sees_data_link_in_navigation(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create();

        $this->actingAs($admin)
            ->get(route('home'))
            ->assertOk()
            ->assertSee(route('data.index'), escape: false);

        $this->actingAs($user)
            ->get(route('home'))
            ->assertOk()
            ->assertDontSee(route('data.index'), escape: false);
    }
}
