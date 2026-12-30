<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_registration_is_closed(): void
    {
        $this->get('/dashboard/register')->assertNotFound();
        $this->post('/dashboard/register', ['email' => 'intruder@example.com'])->assertNotFound();
        $this->assertDatabaseCount('users', 0);
    }

    public function test_operators_cannot_manage_users(): void
    {
        $operator = User::factory()->create();
        $this->actingAs($operator);

        $this->get(route('users.index'))->assertForbidden();
        $this->post(route('users.store'))->assertForbidden();
        $this->put(route('users.update', $operator), ['name' => 'X', 'email' => 'x@example.com', 'is_admin' => '1'])->assertForbidden();
        $this->assertFalse($operator->refresh()->is_admin);
    }

    public function test_admin_can_create_a_user(): void
    {
        $this->actingAs(User::factory()->admin()->create())->post(route('users.store'), [
            'name' => 'New Operator', 'email' => 'new@example.com', 'password' => 'secret-pass', 'password_confirmation' => 'secret-pass',
        ])->assertRedirect(route('users.index'));

        $user = User::firstWhere('email', 'new@example.com');
        $this->assertFalse($user->is_admin);
        $this->assertTrue(Hash::check('secret-pass', $user->password));
    }

    public function test_editing_another_user_does_not_change_the_admin(): void
    {
        $admin = User::factory()->admin()->create(['name' => 'Admin']);
        $user = User::factory()->create();

        $this->actingAs($admin)->put(route('users.update', $user), ['name' => 'Renamed', 'email' => $user->email])
            ->assertRedirect(route('users.index'));

        $this->assertSame('Renamed', $user->refresh()->name);
        $this->assertTrue(Hash::check('password', $user->password));
        $this->assertSame('Admin', $admin->refresh()->name);
    }

    public function test_the_last_admin_cannot_be_demoted_or_deleted(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        $this->put(route('users.update', $admin), ['name' => $admin->name, 'email' => $admin->email])->assertSessionHasErrors('is_admin');
        $this->delete(route('profile.destroy'), ['password' => 'password'])->assertSessionHas('error');

        $this->assertTrue($admin->refresh()->is_admin);
    }

    public function test_profile_update_cannot_grant_the_admin_role(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->patch(route('profile.update'), ['name' => 'X', 'email' => $user->email, 'is_admin' => '1']);

        $this->assertFalse($user->refresh()->is_admin);
    }

    public function test_the_command_creates_and_promotes_admins(): void
    {
        $user = User::factory()->create();
        $this->artisan('app:create-admin', ['email' => $user->email])->assertSuccessful();
        $this->assertTrue($user->refresh()->is_admin);

        $this->artisan('app:create-admin', ['email' => 'first@example.com'])
            ->expectsQuestion('Name', 'First')
            ->expectsQuestion('Password', 'secret-pass')
            ->assertSuccessful();
        $this->assertTrue(User::firstWhere('email', 'first@example.com')->is_admin);

        $this->artisan('app:create-admin', ['email' => 'weak@example.com'])
            ->expectsQuestion('Name', 'Weak')
            ->expectsQuestion('Password', '123')
            ->assertFailed();
    }
}
