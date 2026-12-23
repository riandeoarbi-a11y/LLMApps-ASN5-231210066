<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Contoh persona HR (Soal 2) dan Asisten Teller (Soal 3).
 * Jalankan: php artisan db:seed --class=AiPersonaSeeder
 * Persona dibuat untuk user pertama (user hasil register).
 */
class AiPersonaSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::query()->orderBy('id')->first();

        if (! $user) {
            $this->command?->warn('Belum ada user. Register dulu di /register, lalu jalankan seeder ini lagi.');

            return;
        }

        $user->aiPersonas()->updateOrCreate(['name' => 'Asisten Rekrutmen'], [
            'description' => 'Membantu HR menyusun lowongan dan menyaring kandidat.',
            'system_prompt' => 'Kamu adalah Asisten Rekrutmen Divisi HR. Bantu menyusun deskripsi pekerjaan, pertanyaan wawancara, dan ringkasan kandidat. Jangan menilai kandidat berdasarkan agama, suku, gender, atau usia. Jawab dalam Bahasa Indonesia yang profesional.',
            'temperature' => 0.7,
            'top_p' => 0.9,
            'num_ctx' => 4096,
            'max_tokens' => 800,
            'is_default' => false,
        ]);

        $user->aiPersonas()->updateOrCreate(['name' => 'Asisten Payroll'], [
            'description' => 'Menjawab pertanyaan perhitungan gaji, lembur, dan potongan.',
            'system_prompt' => 'Kamu adalah Asisten Payroll Divisi HR. Jelaskan komponen gaji, lembur, BPJS, dan PPh 21 secara akurat dan ringkas. Tunjukkan langkah perhitungan. Jangan menampilkan data gaji karyawan lain.',
            'temperature' => 0.2,
            'top_p' => 0.8,
            'num_ctx' => 4096,
            'max_tokens' => 600,
            'is_default' => false,
        ]);

        $user->aiPersonas()->updateOrCreate(['name' => 'Asisten Teller Bank'], [
            'description' => 'Menjawab kebijakan limit transaksi berdasarkan SOP, output JSON.',
            'system_prompt' => file_get_contents(config('llm.system_prompt_file')),
            'default_model' => config('llm.chat_model'),
            'temperature' => 0.0,
            'top_p' => 0.9,
            'num_ctx' => 4096,
            'max_tokens' => 512,
            'is_default' => true,
        ]);

        $user->aiPersonas()->where('name', '!=', 'Asisten Teller Bank')->update(['is_default' => false]);
    }
}
