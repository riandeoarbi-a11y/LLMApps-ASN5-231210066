@extends('adminlte::page')

@section('title', 'Sesi Chat')

@section('content_header')
    <h1>{{ $session->title ?? 'Sesi #'.$session->id }}</h1>
    <small class="text-muted">
        Persona: {{ $session->aiPersona?->name ?? '-' }} |
        Model: {{ $session->model }} |
        temperature: {{ $session->temperature }} |
        top_p: {{ $session->top_p }} |
        num_ctx: {{ $session->num_ctx }} |
        max_tokens: {{ $session->max_tokens ?? '-' }}
    </small>
@stop

@section('content')
    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    @foreach ($session->messages as $message)
        @if ($message->role === 'user')
            <div class="card card-outline card-primary">
                <div class="card-header"><strong>Anda</strong></div>
                <div class="card-body">{{ $message->content }}</div>
            </div>
        @else
            @php($parsed = json_decode($message->content, true))
            <div class="card card-outline card-success">
                <div class="card-header">
                    <strong>Asisten</strong>
                    @if (\App\Http\Controllers\ChatController::isValidAnswer($parsed))
                        <span class="badge text-bg-success ms-2">JSON valid</span>
                        <span class="badge text-bg-info">sumber_ditemukan: {{ $parsed['sumber_ditemukan'] ? 'true' : 'false' }}</span>
                        <span class="badge text-bg-secondary">keyakinan: {{ $parsed['tingkat_keyakinan'] }}</span>
                    @else
                        <span class="badge text-bg-danger ms-2">JSON tidak sesuai skema</span>
                    @endif
                </div>
                <div class="card-body">
                    <p class="mb-2"><small class="text-muted">Respons mentah model:</small></p>
                    <pre class="bg-dark text-white p-3 mb-0" style="white-space: pre-wrap;">{{ $message->content }}</pre>
                </div>
            </div>
        @endif
    @endforeach

    <div class="card">
        <form action="{{ route('chat.store') }}" method="POST">
            @csrf
            <input type="hidden" name="chat_session_id" value="{{ $session->id }}">
            <div class="card-body">
                <textarea name="message" rows="2" class="form-control" required placeholder="Tanya lagi..."></textarea>
            </div>
            <div class="card-footer">
                <button class="btn btn-primary"><i class="bi bi-send"></i> Kirim</button>
                <a href="{{ route('chat.index') }}" class="btn btn-secondary">Sesi baru</a>
            </div>
        </form>
    </div>
@stop
