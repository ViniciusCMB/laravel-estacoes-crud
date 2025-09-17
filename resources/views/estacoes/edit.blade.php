@extends('layouts.app')

@section('content')
    <h2>Editar Estação</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('estacoes.update', $estacao->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="nome" class="form-label">Nome da Estação:</label>
            <input type="text" name="nome" value="{{ $estacao->nome }}" class="form-control" id="nome">
        </div>
        <div class="mb-3">
            <label for="latitude" class="form-label">Latitude:</label>
            <input type="number" step="any" name="latitude" value="{{ $estacao->latitude }}" class="form-control" id="latitude">
        </div>
        <div class="mb-3">
            <label for="longitude" class="form-label">Longitude:</label>
            <input type="number" step="any" name="longitude" value="{{ $estacao->longitude }}" class="form-control" id="longitude">
        </div>
        <button type="submit" class="btn btn-primary">Atualizar</button>
        <a href="{{ route('estacoes.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
@endsection
