# ASN 5 — Integrasi LLM ke Laravel (LLMApps)

Nama: Rian Deo Arbi Sembiring · NIM: 231210066
Stack: Laravel 12 · PHP 8.2 · Breeze · AdminLTE · Ollama (qwen2.5-coder:7b / llama3.2:3b)

## Daftar file per soal
| Soal | File |
|---|---|
| 1 | `config/services.php` (blok `ollama`), `.env.example`, `docs/SOAL1_TUNNEL_VPS.md`, `app/Services/OllamaService.php` |
| 2 | `database/migrations/2026_12_23_000001_create_ai_personas_table.php`, `database/migrations/2026_12_23_000002_add_persona_columns_to_chat_sessions_table.php`, `app/Models/AiPersona.php`, `app/Models/User.php`, `app/Http/Controllers/PersonaController.php`, `app/Http/Requests/PersonaRequest.php`, `resources/views/personas/*` |
| 3 | `resources/prompts/asisten_teller_bank.md` (system prompt), `resources/prompts/dokumen_kebijakan_transfer.md` (dokumen sumber), `config/llm.php`, `app/Http/Controllers/ChatController.php`, `resources/views/chat/*`, `docs/SOAL3_PENJELASAN.md` |
| Tes | `tests/Feature/OllamaServiceTest.php`, `tests/Feature/PersonaTest.php`, `tests/Feature/ChatControllerTest.php` |

Tabel dasar `chat_sessions` dan `chat_messages` dibuat oleh migration `2026_12_20_*`.

## Menjalankan
```bash
cp .env.example .env      # isi OLLAMA_* sesuai lokal / VPS
php artisan key:generate
php artisan migrate
php artisan db:seed --class=AiPersonaSeeder   # setelah register 1 user
php artisan config:clear
php artisan test
```

Tidak ada nilai yang ter-hardcode: base URL, model, timeout, parameter, system prompt,
dan dokumen sumber dibaca dari `.env` melalui `config/services.php` dan `config/llm.php`.
