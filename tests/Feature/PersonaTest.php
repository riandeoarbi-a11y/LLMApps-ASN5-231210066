<?php

namespace Tests\Feature;

use App\Models\AiPersona;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PersonaTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $override = []): array
    {
        return array_merge([
            'name' => 'Asisten Rekrutmen',
            'description' => 'Membantu HR menyaring kandidat',
            'system_prompt' => 'Kamu adalah asisten rekrutmen Divisi HR.',
            'temperature' => 0.7,
            'top_p' => 0.9,
            'num_ctx' => 4096,
            'max_tokens' => 800,
        ], $override);
    }

    public function test_validasi_gagal_422_saat_temperature_2_5_dan_top_p_1_2(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson(route('personas.store'), $this->payload([
            'temperature' => 2.5,
            'top_p' => 1.2,
        ]));

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['temperature', 'top_p']);

        // Simpan respons JSON mentah sebagai bukti (Output wajib Soal 2)
        $bukti = json_encode([
            'status' => $response->getStatusCode(),
            'body' => $response->json(),
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        @mkdir(storage_path('app/bukti'), 0777, true);
        file_put_contents(storage_path('app/bukti/soal2_respons_422.json'), $bukti);

        $this->assertDatabaseCount('ai_personas', 0);
    }

    public function test_persona_valid_tersimpan(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->postJson(route('personas.store'), $this->payload(['is_default' => true]))
            ->assertCreated()
            ->assertJsonPath('name', 'Asisten Rekrutmen');

        $this->assertDatabaseHas('ai_personas', [
            'user_id' => $user->id,
            'name' => 'Asisten Rekrutmen',
            'num_ctx' => 4096,
            'is_default' => true,
        ]);
    }

    public function test_halaman_index_persona_bisa_dibuka(): void
    {
        $user = User::factory()->create();
        AiPersona::factory()->for($user)->create(['name' => 'Asisten Payroll']);

        $this->actingAs($user)->get(route('personas.index'))
            ->assertOk()
            ->assertSee('Asisten Payroll');
    }

    public function test_user_lain_tidak_boleh_mengubah_persona(): void
    {
        $persona = AiPersona::factory()->create();
        $lain = User::factory()->create();

        $this->actingAs($lain)->putJson(route('personas.update', $persona), $this->payload())
            ->assertForbidden();
    }

    public function test_persona_bisa_dihapus(): void
    {
        $persona = AiPersona::factory()->create();

        $this->actingAs($persona->user)->deleteJson(route('personas.destroy', $persona))
            ->assertNoContent();

        $this->assertDatabaseMissing('ai_personas', ['id' => $persona->id]);
    }
}
