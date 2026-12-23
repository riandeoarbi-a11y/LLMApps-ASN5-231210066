@extends('adminlte::page')

@section('title', 'Edit Persona')

@section('content_header')
    <h1>Edit Persona: {{ $persona->name }}</h1>
@stop

@section('content')
    <div class="card">
        <form action="{{ route('personas.update', $persona) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="card-body">
                @include('personas._form')
            </div>
            <div class="card-footer">
                <button class="btn btn-primary">Perbarui</button>
                <a href="{{ route('personas.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@stop
