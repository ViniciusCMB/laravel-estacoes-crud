<?php

namespace App\Http\Controllers;

use App\Models\Estacao;
use Illuminate\Http\Request;

class EstacaoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $estacoes = Estacao::latest()->paginate(10);
        return view('estacoes.index', compact('estacoes'));
    }

    // Mostrar o formulário de criação
    public function create()
    {
        return view('estacoes.create');
    }

    // Armazenar uma nova estação no banco
    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        Estacao::create($request->all());

        return redirect()->route('estacoes.index')
                         ->with('success', 'Estação criada com sucesso.');
    }

    // Mostrar uma estação específica
    public function show(Estacao $estacao)
    {
        return view('estacoes.show', compact('estacao'));
    }

    // Mostrar o formulário de edição
    public function edit(Estacao $estacao)
    {
        return view('estacoes.edit', compact('estacao'));
    }

    // Atualizar uma estação no banco
    public function update(Request $request, Estacao $estacao)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        $estacao->update($request->all());

        return redirect()->route('estacoes.index')
                         ->with('success', 'Estação atualizada com sucesso.');
    }

    // Remover uma estação do banco
    public function destroy(Estacao $estacao)
    {
        $estacao->delete();

        return redirect()->route('estacoes.index')
                         ->with('success', 'Estação removida com sucesso.');
    }
}
