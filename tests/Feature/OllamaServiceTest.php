<?php

namespace Tests\Feature;

use App\Services\OllamaService;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class OllamaServiceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.ollama.base_url' => 'http://ollama.test',
            'services.ollama.default_model' => 'llama3.2:3b',
            'services.ollama.timeout' => 30,
        ]);

        Http::fake([
            'ollama.test/api/chat' => Http::response([
                'message' => ['role' => 'assistant', 'content' => 'Halo!'],
                'done' => true,
            ]),
        ]);
    }

    public function test_chat_memanggil_api_chat_dari_config_dan_memfilter_opsi_null(): void
    {
        $jawaban = app(OllamaService::class)->chat('llama3.2:3b', [
            ['role' => 'user', 'content' => 'Halo'],
        ], [
            'temperature' => 0.0,
            'top_p' => null,
            'num_ctx' => 2048,
            'max_tokens' => 256,
        ]);

        $this->assertSame('Halo!', $jawaban);

        Http::assertSent(function (Request $request) {
            return $request->url() === 'http://ollama.test/api/chat'
                && $request->method() === 'POST'
                && $request['model'] === 'llama3.2:3b'
                && $request['stream'] === false
                && $request['options'] == ['temperature' => 0.0, 'num_ctx' => 2048, 'num_predict' => 256]
                && ! array_key_exists('top_p', $request['options']);
        });
    }

    public function test_tanpa_opsi_tetap_backward_compatible(): void
    {
        app(OllamaService::class)->chat('', [['role' => 'user', 'content' => 'Halo']]);

        Http::assertSent(function (Request $request) {
            return $request['model'] === 'llama3.2:3b'   // model default dari config
                && ! isset($request['options'])
                && ! isset($request['format']);
        });
    }

    public function test_format_json_schema_dikirim_di_luar_options(): void
    {
        $schema = config('llm.response_schema');

        app(OllamaService::class)->chat('qwen2.5-coder:7b', [['role' => 'user', 'content' => 'Halo']], [
            'temperature' => 0.0,
            'format' => $schema,
        ]);

        Http::assertSent(function (Request $request) use ($schema) {
            return $request['format'] == $schema
                && ! array_key_exists('format', $request['options']);
        });
    }
}
