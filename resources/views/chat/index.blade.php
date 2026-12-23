@extends('adminlte::page')

@section('title', 'Chat AI')

@section('content_header')
    <h1>Chat AI</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-md-7">
            <div class="card card-primary card-outline">
                <div class="card-header"><h3 class="card-title">Mulai Sesi Baru</h3></div>
                <form action="{{ route('chat.store') }}" method="POST">
                    @csrf
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">{{ $errors->first() }}</div>
                        @endif
                        <div class="mb-3">
                            <label class="form-label" for="ai_persona_id">Persona</label>
                            <select name="ai_persona_id" id="ai_persona_id" class="form-select">
                                <option value="">(Tanpa persona - pakai prompt dari konfigurasi)</option>
                                @foreach ($personas as $persona)
                                    <option value="{{ $persona->id }}" @selected($persona->is_default)>
                                        {{ $persona->name }} (temp {{ $persona->temperature }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="message">Pertanyaan</label>
                            <textarea name="message" id="message" rows="3" class="form-control" required
                                      placeholder="Berapa limit transfer harian nasabah?">{{ old('message') }}</textarea>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button class="btn btn-primary"><i class="bi bi-send"></i> Kirim</button>
                    </div>
                </form>
            </div>
        </div>
        <div class="col-md-5">
            <div class="card">
                <div class="card-header"><h3 class="card-title">Riwayat Sesi</h3></div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @forelse ($sessions as $s)
                            <li class="list-group-item">
                                <a href="{{ route('chat.show', $s) }}">{{ $s->title ?? 'Sesi #'.$s->id }}</a><br>
                                <small class="text-muted">{{ $s->aiPersona?->name ?? 'Tanpa persona' }} · {{ $s->model }} · {{ $s->created_at->diffForHumans() }}</small>
                            </li>
                        @empty
                            <li class="list-group-item text-muted">Belum ada sesi.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
@stop
