<?php

namespace App\Http\Controllers;

use App\Models\Disciplina;
use Illuminate\Http\Request;

class DisciplinaController extends Controller
{
    public function index()
    {
        $data = Disciplina::all();
        return view('disciplina.index', compact(['data']));
    }

    public function create()
    {
        return view('disciplina.create');
    }

    public function store(Request $request)
    {
        $disciplina = new Disciplina();
        $disciplina->nome = $request->nome;
        $disciplina->carga_horaria = $request->carga_horaria;
        $disciplina->save();

        return redirect()->route('disciplinas.index');
    }

    public function show(string $id)
    {
        $disciplina = Disciplina::find($id);

        if(isset($disciplina)) {
            return view('disciplina.show', compact(['disciplina']));
        }

        return "<h1>Disciplina não encontrada!</h1>";
    }

    public function edit(string $id)
    {
        $disciplina = Disciplina::find($id);

        if(isset($disciplina)) {
            return view('disciplina.edit', compact(['disciplina']));
        }

        return "<h1>Disciplina não encontrada!</h1>";
    }

    public function update(Request $request, string $id)
    {
        $disciplina = Disciplina::find($id);

        if(isset($disciplina)) {
            $disciplina->nome = $request->nome;
            $disciplina->carga_horaria = $request->carga_horaria;
            $disciplina->save();
            return redirect()->route('disciplinas.index');
        }

        return "<h1>Disciplina não encontrada!</h1>";
    }

    public function destroy(string $id)
    {
        $disciplina = Disciplina::find($id);

        if(isset($disciplina)) {
            $disciplina->delete();
            return redirect()->route('disciplinas.index');
        }

        return "<h1>Disciplina não encontrada!</h1>";
    }
}