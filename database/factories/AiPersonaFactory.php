<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\AiPersona>
 */
class AiPersonaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name' => 'Asisten '.fake()->jobTitle(),
            'description' => fake()->sentence(),
            'system_prompt' => 'Kamu adalah asisten internal perusahaan. Jawab dengan sopan dan ringkas.',
            'default_model' => null,
            'temperature' => 0.7,
            'top_p' => 0.9,
            'num_ctx' => 4096,
            'max_tokens' => null,
            'is_default' => false,
        ];
    }
}
