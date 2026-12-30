<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class InstanceTest extends TestCase
{
    use RefreshDatabase;

    private function actingAsAdmin(): static
    {
        return $this->actingAs(User::factory()->admin()->create());
    }

    public function test_guests_are_sent_to_the_login_page(): void
    {
        $this->get(route('instances.index'))->assertRedirect(route('login'));
    }

    public function test_the_list_uses_the_real_action_urls(): void
    {
        Http::fake(['*' => Http::response(['data' => [
            ['instance_key' => 'support', 'phone_connected' => true],
            ['instance_key' => 'sales'],
        ]])]);

        $this->actingAsAdmin()->get(route('instances.index'))
            ->assertOk()
            ->assertSee(route('instances.logout', 'support'))
            ->assertSee(route('instances.connect', 'sales'))
            ->assertSee(route('instances.destroy', 'sales'));
    }

    public function test_an_api_failure_shows_an_error_page_instead_of_an_empty_list(): void
    {
        Http::fake(['*' => Http::response(status: 503)]);

        $this->actingAsAdmin()->get(route('instances.index'))
            ->assertStatus(502)
            ->assertSee('We could not load this page')
            ->assertDontSee('No instances yet');
    }

    public function test_admin_can_create_an_instance_with_a_webhook(): void
    {
        Http::fake(['*' => Http::response(['error' => false])]);

        $this->actingAsAdmin()->post(route('instances.store'), [
            'name' => 'support', 'webhook' => '1', 'webhook_url' => 'https://example.com/hook',
        ])->assertRedirect(route('instances.index'))->assertSessionHas('success');

        Http::assertSent(fn (Request $request) => $request->url() === self::API.'/instance/create'
            && $request->data() === ['name' => 'support', 'webhook' => true, 'webhookUrl' => 'https://example.com/hook']);
    }

    #[DataProvider('invalidInstances')]
    public function test_invalid_instances_are_rejected(array $data, string $field): void
    {
        Http::fake();

        $this->actingAsAdmin()->post(route('instances.store'), $data)->assertSessionHasErrors($field);

        Http::assertNothingSent();
    }

    public static function invalidInstances(): array
    {
        return [
            'missing name' => [[], 'name'],
            'unsafe name' => [['name' => '../other'], 'name'],
            'webhook without url' => [['name' => 'ok', 'webhook' => '1'], 'webhook_url'],
            'webhook with unsafe scheme' => [['name' => 'ok', 'webhook' => '1', 'webhook_url' => 'file:///etc/passwd'], 'webhook_url'],
        ];
    }

    public function test_connecting_shows_the_qr_code(): void
    {
        Http::fake([self::API.'/instance/connect/support' => Http::response(['qrcode' => 'data:image/png;base64,AAAA'])]);

        $this->actingAsAdmin()->followingRedirects()->post(route('instances.connect', 'support'))
            ->assertOk()
            ->assertSee('data:image/png;base64,AAAA');
    }

    public function test_a_qr_code_that_is_not_an_image_is_not_rendered(): void
    {
        Http::fake(['*' => Http::response(['response' => ['qrcode' => 'https://tracker.test/pixel.png']])]);

        $this->actingAsAdmin()->get(route('instances.qr', 'support'))
            ->assertOk()
            ->assertDontSee('tracker.test')
            ->assertSee('No QR code available');
    }

    public function test_admin_can_disconnect_and_delete(): void
    {
        Http::fake(['*' => Http::response(['error' => false])]);
        $this->actingAsAdmin();

        $this->post(route('instances.logout', 'support'))->assertSessionHas('success');
        $this->delete(route('instances.destroy', 'support'))->assertSessionHas('success');

        Http::assertSent(fn (Request $r) => $r->method() === 'DELETE' && $r->url() === self::API.'/instance/logout/support');
        Http::assertSent(fn (Request $r) => $r->method() === 'DELETE' && $r->url() === self::API.'/instance/delete/support');
    }

    public function test_a_failed_delete_is_reported(): void
    {
        Http::fake(['*' => Http::response(status: 500)]);

        $this->actingAsAdmin()->from(route('instances.index'))->delete(route('instances.destroy', 'support'))
            ->assertRedirect(route('instances.index'))
            ->assertSessionHas('error')
            ->assertSessionMissing('success');
    }

    #[DataProvider('adminActions')]
    public function test_operators_cannot_manage_instances(string $method, string $route, array $parameters): void
    {
        Http::fake();

        $this->actingAs(User::factory()->create())
            ->call($method, route($route, $parameters))
            ->assertForbidden();

        Http::assertNothingSent();
    }

    public static function adminActions(): array
    {
        return [
            'create' => ['POST', 'instances.store', []],
            'qr code' => ['GET', 'instances.qr', ['support']],
            'connect' => ['POST', 'instances.connect', ['support']],
            'disconnect' => ['POST', 'instances.logout', ['support']],
            'delete' => ['DELETE', 'instances.destroy', ['support']],
        ];
    }
}
