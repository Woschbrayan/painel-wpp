<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class DemoModeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['whatsapp.driver' => 'demo']);
        Http::fake();
    }

    #[DataProvider('pages')]
    public function test_every_page_renders_without_network_access(string $route, array $parameters, string $expected): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->get(route($route, $parameters))
            ->assertOk()
            ->assertSee($expected)
            ->assertSee('Demo mode');

        Http::assertNothingSent();
    }

    public static function pages(): array
    {
        return [
            'dashboard' => ['dashboard', [], 'support'],
            'instances' => ['instances.index', [], 'New instance'],
            'qr code' => ['instances.qr', ['support'], 'data:image/svg+xml'],
            'contacts' => ['contacts.index', ['instance' => 'support'], 'Ana Exemplo'],
            'contacts page 2' => ['contacts.index', ['instance' => 'support', 'page' => 2], 'Leo Sandbox'],
            'no instance selected' => ['contacts.index', [], 'Choose an instance above'],
            'groups' => ['groups.index', ['instance' => 'support'], 'Entregas'],
            'labels' => ['labels.index', ['instance' => 'support'], 'Novo cliente'],
            'whatsapp profile' => ['whatsapp-profile.show', ['instance' => 'support'], 'Loja Exemplo'],
            'message form' => ['messages.create', ['number' => '5541999990000'], '5541999990000'],
            'users' => ['users.index', [], 'Administrator'],
            'new user' => ['users.create', [], 'Confirm password'],
            'account' => ['profile.edit', [], 'Delete account'],
        ];
    }

    public function test_unknown_instances_are_not_found(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('contacts.index', ['instance' => 'missing']))
            ->assertNotFound();
    }

    public function test_the_instance_lifecycle_works(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $this->post(route('instances.store'), ['name' => 'new-one'])->assertSessionHas('success');
        $this->post(route('instances.store'), ['name' => 'new-one'])->assertSessionHas('error');
        $this->post(route('messages.store'), ['instance' => 'new-one', 'number' => '5500000000', 'type' => 'seen'])->assertSessionHas('error');
        $this->post(route('instances.connect', 'new-one'))->assertRedirect(route('instances.qr', 'new-one'));
        $this->flushSession();
        $this->actingAs(User::first());
        $this->post(route('messages.store'), ['instance' => 'new-one', 'number' => '5500000000', 'type' => 'seen'])->assertSessionHas('success');
        $this->delete(route('instances.destroy', 'new-one'))->assertSessionHas('success');
        $this->get(route('instances.index'))->assertDontSee('new-one');
    }

    public function test_demo_accounts_are_only_seeded_in_demo_mode(): void
    {
        config(['whatsapp.driver' => 'http']);
        $this->seed(DatabaseSeeder::class);
        $this->assertDatabaseCount('users', 0);

        config(['whatsapp.driver' => 'demo']);
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);
        $this->assertDatabaseCount('users', 2);
        $this->assertTrue(User::firstWhere('email', 'admin@example.com')->is_admin);
    }
}
