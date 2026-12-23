<?php

namespace App\Http\Controllers;

use App\Models\AiPersona;
use App\Models\ChatSession;
use App\Services\OllamaService;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Sesi chat dengan persona AI (ASN 5 - Soal 3).
 */
class ChatController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        return view('chat.index', [
            'sessions' => $user->chatSessions()->with('aiPersona')->latest()->get(),
            'personas' => $user->aiPersonas()->orderByDesc('is_default')->orderBy('name')->get(),
        ]);
    }

    public function show(Request $request, ChatSession $chatSession)
    {
        abort_unless((int) $chatSession->user_id === (int) $request->user()->id, 403);

        $chatSession->load(['messages', 'aiPersona']);

        return view('chat.show', ['session' => $chatSession]);
    }

    /**
     * 1) buat / lanjutkan chat_sessions (user_id, ai_persona_id, system_prompt, parameter)
     * 2) simpan pesan user ke chat_messages
     * 3) kirim seluruh riwayat (system + semua pesan) ke Ollama
     * 4) simpan jawaban model ke chat_messages
     */
    public function store(Request $request, OllamaService $ollama)
    {
        $user = $request->user();

        $data = $request->validate([
            'message' => ['required', 'string', 'max:4000'],
            'ai_persona_id' => ['nullable', 'integer', Rule::exists('ai_personas', 'id')->where('user_id', $user->id)],
            'chat_session_id' => ['nullable', 'integer', Rule::exists('chat_sessions', 'id')->where('user_id', $user->id)],
        ]);

        set_time_limit((int) config('services.ollama.timeout', 120) + 30);
        
        // 1. Sesi chat: lanjutkan sesi lama atau buat sesi baru dari persona
        if (! empty($data['chat_session_id'])) {
            $session = $user->chatSessions()->findOrFail($data['chat_session_id']);
        } else {
            $persona = ! empty($data['ai_persona_id'])
                ? $user->aiPersonas()->findOrFail($data['ai_persona_id'])
                : $user->aiPersonas()->where('is_default', true)->first();

            $session = $user->chatSessions()->create([
                'ai_persona_id' => $persona?->id,
                'title' => Str::limit($data['message'], 60),
                'model' => $persona?->default_model ?: config('llm.chat_model'),
                'system_prompt' => $this->renderSystemPrompt($persona),
                'temperature' => $persona?->temperature ?? config('llm.temperature'),
                'top_p' => $persona?->top_p ?? config('llm.top_p'),
                'num_ctx' => $persona?->num_ctx ?? config('llm.num_ctx'),
                'max_tokens' => $persona ? $persona->max_tokens : config('llm.max_tokens'),
            ]);
        }

        // 2. Simpan pesan user
        $session->messages()->create([
            'role' => 'user',
            'content' => $data['message'],
        ]);

        // 3. Susun riwayat percakapan: system prompt + seluruh pesan sesi
        $history = $session->messages()->get(['role', 'content'])
            ->map(fn ($m) => ['role' => $m->role, 'content' => $m->content])
            ->prepend(['role' => 'system', 'content' => (string) $session->system_prompt])
            ->values()
            ->all();

        try {
            $raw = $ollama->chat((string) $session->model, $history, [
                'temperature' => $session->temperature,
                'top_p' => $session->top_p,
                'num_ctx' => $session->num_ctx,
                'max_tokens' => $session->max_tokens,
                'format' => config('llm.response_schema'),
            ]);
        } catch (ConnectionException|RequestException $e) {
            report($e);
            $pesan = 'Gagal menghubungi Ollama di '.config('services.ollama.base_url').'. Pastikan Ollama/tunnel aktif.';

            if ($request->wantsJson()) {
                return response()->json(['message' => $pesan, 'chat_session_id' => $session->id], 502);
            }

            return redirect()->route('chat.show', $session)->withErrors(['ollama' => $pesan]);
        }

        // 4. Simpan jawaban mentah model
        $session->messages()->create([
            'role' => 'assistant',
            'content' => $raw,
        ]);

        $parsed = json_decode($raw, true);

        if ($request->wantsJson()) {
            return response()->json([
                'chat_session_id' => $session->id,
                'model' => $session->model,
                'raw' => $raw,
                'parsed' => $parsed,
                'schema_valid' => self::isValidAnswer($parsed),
            ], 201);
        }

        return redirect()->route('chat.show', $session);
    }

    /** Cek jawaban sesuai skema {"jawaban","sumber_ditemukan","tingkat_keyakinan"}. */
    public static function isValidAnswer(mixed $parsed): bool
    {
        return is_array($parsed)
            && isset($parsed['jawaban']) && is_string($parsed['jawaban'])
            && array_key_exists('sumber_ditemukan', $parsed) && is_bool($parsed['sumber_ditemukan'])
            && in_array($parsed['tingkat_keyakinan'] ?? null, ['tinggi', 'sedang', 'rendah'], true);
    }

    /**
     * System prompt diambil dari persona, atau dari file prompt di config/llm.php.
     * Placeholder {{DOKUMEN}} diganti isi dokumen sumber (config llm.knowledge_file).
     */
    protected function renderSystemPrompt(?AiPersona $persona): string
    {
        $prompt = $persona?->system_prompt;

        if ($prompt === null || $prompt === '') {
            $file = config('llm.system_prompt_file');
            $prompt = is_file($file) ? file_get_contents($file) : '';
        }

        if (str_contains($prompt, '{{DOKUMEN}}')) {
            $docFile = config('llm.knowledge_file');
            $dokumen = is_file($docFile) ? trim(file_get_contents($docFile)) : '';
            $prompt = str_replace('{{DOKUMEN}}', $dokumen, $prompt);
        }

        return trim($prompt);
    }
}
