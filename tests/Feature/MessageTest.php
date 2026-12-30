<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class MessageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    private function send(array $data): TestResponse
    {
        return $this->from(route('messages.create'))
            ->post(route('messages.store'), ['instance' => 'support', 'number' => '5541999990000', ...$data]);
    }

    public function test_operator_can_send_text_to_a_formatted_number(): void
    {
        Http::fake(['*' => Http::response(['error' => false])]);

        $this->send(['number' => '+55 (41) 99999-0000', 'type' => 'text', 'message' => 'Hello'])->assertSessionHas('success');

        Http::assertSent(fn (Request $request) => $request->url() === self::API.'/message/text/support'
            && $request->data() === ['number' => '5541999990000', 'message' => 'Hello', 'mentions' => []]);
    }

    public function test_media_is_sent_as_multipart(): void
    {
        Http::fake(['*' => Http::response(['error' => false])]);

        $this->send(['type' => 'image', 'file' => UploadedFile::fake()->image('photo.jpg'), 'caption' => 'Look'])
            ->assertSessionHas('success');

        Http::assertSent(fn (Request $request) => $request->url() === self::API.'/message/image/support'
            && $request->isMultipart()
            && $request->hasFile('file', filename: 'photo.jpg')
            && str_contains($request->body(), 'Look'));
    }

    public function test_presence_and_read_receipts_use_their_own_endpoints(): void
    {
        Http::fake(['*' => Http::response(['error' => false])]);

        $this->send(['type' => 'presence', 'status' => 'composing', 'delay' => 500])->assertSessionHas('success');
        $this->send(['type' => 'seen'])->assertSessionHas('success');

        Http::assertSent(fn (Request $r) => $r->url() === self::API.'/message/set-presence/support' && $r['delay'] === 500);
        Http::assertSent(fn (Request $r) => $r->url() === self::API.'/message/send-seen/support');
    }

    public function test_a_failure_is_never_shown_as_success_and_keeps_the_form(): void
    {
        Http::fake(['*' => Http::response(status: 500)]);

        $this->send(['type' => 'text', 'message' => 'Hello'])
            ->assertRedirect(route('messages.create'))
            ->assertSessionHas('error')
            ->assertSessionMissing('success')
            ->assertSessionHasInput('message', 'Hello');
    }

    #[DataProvider('invalidMessages')]
    public function test_invalid_messages_are_rejected(array $data, string $field): void
    {
        Http::fake();

        $this->send($data)->assertSessionHasErrors($field);

        Http::assertNothingSent();
    }

    public static function invalidMessages(): array
    {
        return [
            'unknown type' => [['type' => 'sticker'], 'type'],
            'text without message' => [['type' => 'text'], 'message'],
            'media without file' => [['type' => 'image'], 'file'],
            'wrong extension' => [['type' => 'image', 'file' => UploadedFile::fake()->create('script.php', 1)], 'file'],
            'invalid number' => [['number' => 'abc', 'type' => 'seen'], 'number'],
            'array as number' => [['number' => ['1'], 'type' => 'seen'], 'number'],
            'presence without status' => [['type' => 'presence'], 'status'],
        ];
    }

    public function test_sending_is_rate_limited(): void
    {
        Http::fake(['*' => Http::response(['error' => false])]);

        foreach (range(1, 30) as $ignored) {
            $this->send(['type' => 'seen'])->assertRedirect();
        }

        $this->send(['type' => 'seen'])->assertTooManyRequests();
    }
}
