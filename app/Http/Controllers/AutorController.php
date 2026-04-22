<?php

namespace App\Http\Controllers;

use App\Models\Autor;
use Illuminate\Http\Request;

class AutorController extends Controller
{
    public function index()
    {
        return response()->json(Autor::all());
    }

    public function show($id)
    {
        $autor = Autor::find($id);
        if (!$autor) {
            return response()->json(['message' => 'No encontrado'], 404);
        }
        return response()->json($autor);
    }

    public function store(Request $request)
    {
        $autor = Autor::create($request->all());
        return response()->json($autor, 201);
    }

    public function update(Request $request, $id)
    {
        $autor = Autor::find($id);
        if (!$autor) {
            return response()->json(['message' => 'No encontrado'], 404);
        }
        $autor->update($request->all());
        return response()->json($autor);
    }

    public function destroy($id)
    {
        $autor = Autor::find($id);
        if (!$autor) {
            return response()->json(['message' => 'No encontrado'], 404);
        }
        $autor->delete();
        return response()->json(['message' => 'Eliminado correctamente']);
    }
}