<?php

namespace Tests\Feature;

use App\Models\AiPersona;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ChatControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.ollama.base_url' => 'http://ollama.test',
            'llm.chat_model' => 'qwen2.5-coder:7b',
        ]);

        Http::fake([
            'ollama.test/api/chat' => Http::response([
                'message' => [
                    'role' => 'assistant',
                    'content' => '{"jawaban": "Limit transfer harian Tabungan Reguler Rp 50.000.000.", "sumber_ditemukan": true, "tingkat_keyakinan": "tinggi"}',
                ],
            ]),
        ]);
    }

    public function test_store_membuat_sesi_menyimpan_pesan_dan_mengirim_riwayat(): void
    {
        $user = User::factory()->create();
        $persona = AiPersona::factory()->for($user)->create([
            'system_prompt' => 'Kamu Asisten Teller. Dokumen: {{DOKUMEN}}',
            'temperature' => 0.0,
            'top_p' => 0.9,
            'num_ctx' => 4096,
            'max_tokens' => 512,
        ]);

        $response = $this->actingAs($user)->postJson(route('chat.store'), [
            'message' => 'Berapa limit transfer harian nasabah?',
            'ai_persona_id' => $persona->id,
        ]);

        $response->assertCreated()
            ->assertJsonPath('schema_valid', true)
            ->assertJsonPath('parsed.sumber_ditemukan', true)
            ->assertJsonPath('parsed.tingkat_keyakinan', 'tinggi');

        $this->assertDatabaseHas('chat_sessions', [
            'user_id' => $user->id,
            'ai_persona_id' => $persona->id,
            'model' => 'qwen2.5-coder:7b',
            'num_ctx' => 4096,
            'max_tokens' => 512,
        ]);
        $this->assertDatabaseHas('chat_messages', ['role' => 'user', 'content' => 'Berapa limit transfer harian nasabah?']);
        $this->assertDatabaseHas('chat_messages', ['role' => 'assistant']);
        $this->assertDatabaseCount('chat_messages', 2);

        Http::assertSent(function (Request $request) {
            return $request['model'] === 'qwen2.5-coder:7b'
                && $request['messages'][0]['role'] === 'system'
                && str_contains($request['messages'][0]['content'], 'SOP-OPS-014')   // {{DOKUMEN}} terisi
                && $request['messages'][1]['content'] === 'Berapa limit transfer harian nasabah?'
                && $request['options']['temperature'] == 0.0
                && $request['options']['num_predict'] === 512
                && $request['format']['required'] === ['jawaban', 'sumber_ditemukan', 'tingkat_keyakinan'];
        });
    }

    public function test_pesan_lanjutan_mengirim_seluruh_riwayat_sesi(): void
    {
        $user = User::factory()->create();

        $first = $this->actingAs($user)->postJson(route('chat.store'), [
            'message' => 'Berapa limit transfer harian nasabah?',
        ])->assertCreated();

        $this->actingAs($user)->postJson(route('chat.store'), [
            'message' => 'Bagaimana untuk nasabah prioritas?',
            'chat_session_id' => $first->json('chat_session_id'),
        ])->assertCreated();

        $this->assertDatabaseCount('chat_sessions', 1);
        $this->assertDatabaseCount('chat_messages', 4);

        // system + user + assistant + user
        Http::assertSent(fn (Request $request) => count($request['messages']) === 4);
    }

    public function test_user_tidak_bisa_memakai_sesi_milik_orang_lain(): void
    {
        $pemilik = User::factory()->create();
        $sesi = $pemilik->chatSessions()->create(['title' => 'x', 'model' => 'qwen2.5-coder:7b']);

        $this->actingAs(User::factory()->create())->postJson(route('chat.store'), [
            'message' => 'Halo',
            'chat_session_id' => $sesi->id,
        ])->assertStatus(422);
    }
}
