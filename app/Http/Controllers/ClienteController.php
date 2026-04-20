<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Cliente;

class ClienteController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->buscar;

        $clientes = Cliente::when($buscar, function ($query, $buscar) {
                return $query->where('nombre', 'like', "%$buscar%");
            })
            ->orderBy('id', 'asc')
            ->paginate(10);

        return view('clientes.index', compact('clientes', 'buscar'));
    }

    public function create()
    {
        if(auth()->user()->esConsultor()){
            abort(403);
        }

        return view('clientes.create');
    }

    public function store(Request $request)
    {
        if(auth()->user()->esConsultor()){
            abort(403);
        }

        try {
            $request->validate([
                'nombre' => 'required|unique:clientes,nombre',
                'telefono' => 'nullable'
            ]);

            Cliente::create($request->all());
        
            return redirect()->route('clientes.index')->with('success', 'Cliente creado correctamente');
        } catch (\Illuminate\Database\QueryException $e) {
            return back()->withErrors(['nombre' => 'El cliente ya existe'])->withInput();
        }
    }

    public function edit($id)
    {
        if(auth()->user()->esConsultor()){
            abort(403);
        }

        $cliente = Cliente::findOrFail($id);
        return view('clientes.edit', compact('cliente'));
    }

    public function update(Request $request, $id)
    {
        if(auth()->user()->esConsultor()){
            abort(403);
        }
        
        $request->validate([
            'nombre' => [
                'required',
                Rule::unique('clientes')->ignore($id)
            ],
            'telefono' => 'nullable'
        ]);

        $cliente = Cliente::findOrFail($id);
        $cliente->update($request->all());

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente actualizado correctamente');
    }
}
