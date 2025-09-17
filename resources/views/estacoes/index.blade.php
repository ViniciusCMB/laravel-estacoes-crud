@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Lista de Estações</h2>
        <a class="btn btn-success" href="{{ route('estacoes.create') }}">Adicionar Nova Estação</a>
    </div>

    @if ($message = Session::get('success'))
        <div class="alert alert-success">
            {{ $message }}
        </div>
    @endif

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Latitude</th>
                <th>Longitude</th>
                <th width="250px">Ações</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($estacoes as $estacao)
            <tr>
                <td>{{ $estacao->id }}</td>
                <td>{{ $estacao->nome }}</td>
                <td>{{ $estacao->latitude }}</td>
                <td>{{ $estacao->longitude }}</td>
                <td>
                    <form action="{{ route('estacoes.destroy', $estacao->id) }}" method="POST">
                        <a class="btn btn-sm btn-info" href="{{ route('estacoes.show', $estacao->id) }}">Ver</a>
                        <a class="btn btn-sm btn-primary" href="{{ route('estacoes.edit', $estacao->id) }}">Editar</a>
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Apagar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {!! $estacoes->links() !!}
@endsection
