@extends('adminlte::page')

@section('title', 'Tambah Persona')

@section('content_header')
    <h1>Tambah Persona AI</h1>
@stop

@section('content')
    <div class="card">
        <form action="{{ route('personas.store') }}" method="POST">
            @csrf
            <div class="card-body">
                @include('personas._form')
            </div>
            <div class="card-footer">
                <button class="btn btn-primary">Simpan</button>
                <a href="{{ route('personas.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@stop
