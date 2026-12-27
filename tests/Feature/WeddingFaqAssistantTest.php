<?php

namespace Tests\Feature;

use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class WeddingFaqAssistantTest extends TestCase
{
    public function test_the_chat_widget_is_available_on_both_pages_without_exposing_the_api_key(): void
    {
        Config::set('services.gemini.key', 'never-render-this-secret');

        foreach (['/', '/services'] as $path) {
            $this->get($path)
                ->assertOk()
                ->assertSee('Tanya AI')
                ->assertSee('Hubungi admin via WhatsApp')
                ->assertSee('wedding-faq')
                ->assertDontSee('never-render-this-secret');
        }
    }

    public function test_it_answers_faq_using_the_private_gemini_backend(): void
    {
        Config::set('services.gemini.key', 'test-secret-key');
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [
                    ['content' => ['parts' => [['text' => 'Diamond Package seharga IDR 16.500.000.']]]],
                ],
            ]),
        ]);

        $response = $this->postJson(route('wedding-faq'), [
            'message' => 'Berapa harga Diamond Package?',
            'history' => [['role' => 'user', 'text' => 'Saya mencari paket wedding.']],
        ]);

        $response->assertOk()
            ->assertExactJson(['answer' => 'Diamond Package seharga IDR 16.500.000.'])
            ->assertDontSee('test-secret-key');

        Http::assertSent(function (ClientRequest $request): bool {
            return $request->hasHeader('x-goog-api-key', 'test-secret-key')
                && $request['contents'][0]['role'] === 'user'
                && str_contains($request['systemInstruction']['parts'][0]['text'], 'IDR 16.500.000');
        });
    }

    public function test_it_returns_a_helpful_error_when_the_api_key_is_missing(): void
    {
        Config::set('services.gemini.key', null);

        $this->postJson(route('wedding-faq'), ['message' => 'Bagaimana cara booking?'])
            ->assertStatus(503)
            ->assertJsonPath('message', 'Asisten AI belum dikonfigurasi. Silakan hubungi admin melalui WhatsApp.');

        Http::assertNothingSent();
    }

    public function test_it_validates_message_and_limits_conversation_history(): void
    {
        Config::set('services.gemini.key', 'test-secret-key');

        $this->postJson(route('wedding-faq'), [
            'message' => '',
            'history' => array_fill(0, 9, ['role' => 'user', 'text' => 'Halo']),
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['message', 'history']);

        Http::assertNothingSent();
    }

    public function test_it_does_not_expose_provider_errors_to_visitors(): void
    {
        Config::set('services.gemini.key', 'test-secret-key');
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response(['error' => 'private provider detail'], 500),
        ]);

        $this->postJson(route('wedding-faq'), ['message' => 'Apa saja paketnya?'])
            ->assertStatus(502)
            ->assertJsonPath('message', 'Asisten AI belum dapat menjawab saat ini. Silakan hubungi admin melalui WhatsApp.')
            ->assertDontSee('private provider detail');
    }
}
