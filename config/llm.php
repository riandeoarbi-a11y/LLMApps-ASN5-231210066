<?php

/*
|--------------------------------------------------------------------------
| Konfigurasi Chat LLM (ASN 5 - Soal 3)
|--------------------------------------------------------------------------
| Model, parameter, file system prompt, dan dokumen sumber semuanya
| dapat diubah lewat .env sehingga tidak ada yang ter-hardcode di kode.
*/

return [

    // Model untuk asisten teller (Soal 3). Kosong -> pakai services.ollama.default_model
    'chat_model' => env('LLM_CHAT_MODEL', env('OLLAMA_DEFAULT_MODEL', 'llama3.2:3b')),

    // File system prompt enterprise & dokumen sumber jawaban
    'system_prompt_file' => env('LLM_SYSTEM_PROMPT_FILE', resource_path('prompts/asisten_teller_bank.md')),
    'knowledge_file' => env('LLM_KNOWLEDGE_FILE', resource_path('prompts/dokumen_kebijakan_transfer.md')),

    // Parameter default sesi chat bila tidak memakai persona
    'temperature' => (float) env('LLM_TEMPERATURE', 0.0),
    'top_p' => (float) env('LLM_TOP_P', 0.9),
    'num_ctx' => (int) env('LLM_NUM_CTX', 4096),
    'max_tokens' => env('LLM_MAX_TOKENS') !== null ? (int) env('LLM_MAX_TOKENS') : null,

    // Skema JSON wajib untuk jawaban model (dikirim sebagai "format" ke Ollama)
    'response_schema' => [
        'type' => 'object',
        'properties' => [
            'jawaban' => ['type' => 'string'],
            'sumber_ditemukan' => ['type' => 'boolean'],
            'tingkat_keyakinan' => ['type' => 'string', 'enum' => ['tinggi', 'sedang', 'rendah']],
        ],
        'required' => ['jawaban', 'sumber_ditemukan', 'tingkat_keyakinan'],
    ],

];
