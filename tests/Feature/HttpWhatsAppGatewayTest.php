<?php

namespace Tests\Feature;

use App\Services\WhatsApp\WhatsAppException;
use App\Services\WhatsApp\WhatsAppGateway;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class HttpWhatsAppGatewayTest extends TestCase
{
    private function gateway(): WhatsAppGateway
    {
        return app(WhatsAppGateway::class);
    }

    public function test_instances_are_mapped_and_authenticated_with_the_configured_key(): void
    {
        Http::fake([self::API.'/instance/list' => Http::response(['data' => [
            ['instance_key' => 'support', 'phone_connected' => true, 'user' => ['id' => '5500']],
            ['instance_key' => 'sales'],
            ['unexpected' => 'item'],
        ]])]);

        $instances = $this->gateway()->instances();

        $this->assertSame(['support', 'sales'], $instances->pluck('key')->all());
        $this->assertTrue($instances[0]->connected);
        $this->assertFalse($instances[1]->connected);
        $this->assertNull($instances[1]->userId);
        Http::assertSent(fn (Request $request) => $request->hasHeader('x-api-key', 'test-key'));
    }

    public function test_contacts_keep_only_the_latest_message_of_each_chat(): void
    {
        Http::fake([self::API.'/chat/all/support' => Http::response(['data' => [
            ['jid' => 'a', 'name' => 'Ana', 'conversation' => 'first'],
            ['jid' => 'b', 'name' => 'Bia', 'conversation' => 'only'],
            ['jid' => 'a', 'name' => 'Ana', 'conversation' => 'latest'],
            ['name' => 'without id'],
        ]])]);

        $contacts = $this->gateway()->contacts('support');

        $this->assertCount(2, $contacts);
        $this->assertSame('latest', $contacts[0]->lastMessage);
    }

    public function test_instance_names_are_encoded_in_the_url(): void
    {
        Http::fake(['*' => Http::response(['data' => []])]);

        $this->gateway()->groups('../admin key');

        Http::assertSent(fn (Request $request) => $request->url() === self::API.'/group/all/..%2Fadmin%20key');
    }

    public function test_http_errors_are_not_reported_as_empty_results(): void
    {
        Http::fake(['*' => Http::response(status: 500)]);

        $this->expectException(WhatsAppException::class);

        $this->gateway()->instances();
    }

    public function test_connection_errors_never_leak_the_api_address(): void
    {
        Http::fake(['*' => Http::failedConnection('Could not resolve whatsapp-api.test')]);

        try {
            $this->gateway()->instances();
            $this->fail('An exception was expected.');
        } catch (WhatsAppException $e) {
            $this->assertStringNotContainsString('whatsapp-api.test', (string) $e->getMessage());
            $this->assertNull($e->getPrevious());
        }
    }

    public function test_a_write_answered_with_an_error_flag_fails(): void
    {
        Http::fake(['*' => Http::response(['error' => true])]);

        $this->expectException(WhatsAppException::class);

        $this->gateway()->logout('support');
    }

    public function test_missing_credentials_fail_before_any_request(): void
    {
        config(['whatsapp.http.key' => null]);
        Http::fake();

        try {
            $this->gateway()->instances();
            $this->fail('An exception was expected.');
        } catch (WhatsAppException) {
            Http::assertNothingSent();
        }
    }
}
