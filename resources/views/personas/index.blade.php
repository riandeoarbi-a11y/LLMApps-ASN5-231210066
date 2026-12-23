@extends('adminlte::page')

@section('title', 'Persona AI')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Persona AI</h1>
        <a href="{{ route('personas.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Persona</a>
    </div>
@stop

@section('content')
    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <div class="card">
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Model</th>
                        <th>Temp</th>
                        <th>Top P</th>
                        <th>num_ctx</th>
                        <th>max_tokens</th>
                        <th>Default</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($personas as $persona)
                        <tr>
                            <td>
                                <strong>{{ $persona->name }}</strong><br>
                                <small class="text-muted">{{ $persona->description }}</small>
                            </td>
                            <td>{{ $persona->default_model ?? config('llm.chat_model') }}</td>
                            <td>{{ $persona->temperature }}</td>
                            <td>{{ $persona->top_p }}</td>
                            <td>{{ $persona->num_ctx }}</td>
                            <td>{{ $persona->max_tokens ?? '-' }}</td>
                            <td>{!! $persona->is_default ? '<span class="badge text-bg-success">Ya</span>' : '-' !!}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('personas.edit', $persona) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('personas.destroy', $persona) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus persona ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted p-4">Belum ada persona.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@stop
