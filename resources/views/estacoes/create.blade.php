@extends('layouts.app')

@section('content')
    <h2>Adicionar Nova Estação</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('estacoes.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="nome" class="form-label">Nome da Estação:</label>
            <input type="text" name="nome" class="form-control" id="nome" placeholder="Ex: Estação Central">
        </div>
        <div class="mb-3">
            <label for="latitude" class="form-label">Latitude:</label>
            <input type="number" step="any" name="latitude" class="form-control" id="latitude" placeholder="-23.550520">
        </div>
        <div class="mb-3">
            <label for="longitude" class="form-label">Longitude:</label>
            <input type="number" step="any" name="longitude" class="form-control" id="longitude" placeholder="-46.633308">
        </div>
        <button type="submit" class="btn btn-primary">Salvar</button>
        <a href="{{ route('estacoes.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
@endsection
