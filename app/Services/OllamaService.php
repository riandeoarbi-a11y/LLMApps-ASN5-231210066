<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;

/**
 * Klien Ollama (ASN 5 - Soal 1 & 2).
 *
 * Base URL, timeout, dan model default seluruhnya dibaca dari
 * config/services.php (blok "ollama") yang bersumber dari .env.
 */
class OllamaService
{
    protected string $baseUrl;

    protected int $timeout;

    public function __construct()
    {
        $this->baseUrl = rtrim((string) config('services.ollama.base_url'), '/');
        $this->timeout = (int) config('services.ollama.timeout', 120);
    }

    public function defaultModel(): string
    {
        return (string) config('services.ollama.default_model');
    }

    /**
     * Kirim percakapan ke POST /api/chat dan kembalikan isi jawaban model.
     *
     * @param  string  $model     Nama model Ollama; string kosong = model default dari config.
     * @param  array   $messages  [['role' => 'system|user|assistant', 'content' => '...'], ...]
     * @param  array   $options   temperature, top_p, num_ctx, max_tokens (opsional),
     *                            serta "format" (string "json" atau JSON schema, opsional).
     *                            Nilai null otomatis dibuang. Array kosong = perilaku lama.
     *
     * @throws ConnectionException  bila server Ollama / tunnel tidak dapat dihubungi
     * @throws RequestException     bila Ollama membalas status error (4xx/5xx)
     */
    public function chat(string $model, array $messages, array $options = []): string
    {
        $payload = [
            'model' => $model !== '' ? $model : $this->defaultModel(),
            'messages' => array_values($messages),
            'stream' => false,
        ];

        // "format" bukan bagian dari options model, melainkan field tingkat atas.
        if (array_key_exists('format', $options)) {
            if ($options['format'] !== null) {
                $payload['format'] = $options['format'];
            }
            unset($options['format']);
        }

        // Ollama menamai batas token keluaran "num_predict", bukan "max_tokens".
        if (array_key_exists('max_tokens', $options)) {
            $options['num_predict'] = $options['max_tokens'];
            unset($options['max_tokens']);
        }

        // Buang opsi bernilai null; 0 / 0.0 tetap dikirim (temperature 0.0 valid).
        $options = array_filter($options, static fn ($value) => $value !== null);

        // Backward-compatible: tanpa opsi, key "options" tidak dikirim sama sekali.
        if ($options !== []) {
            $payload['options'] = $options;
        }

        $response = Http::baseUrl($this->baseUrl)
            ->timeout($this->timeout)
            ->acceptJson()
            ->post('/api/chat', $payload)
            ->throw();

        return (string) $response->json('message.content', '');
    }
}
