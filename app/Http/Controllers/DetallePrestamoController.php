<?php

namespace App\Http\Controllers;

use App\Models\DetallePrestamo;
use Illuminate\Http\Request;

class DetallePrestamoController extends Controller
{
    public function index()
    {
        return response()->json(DetallePrestamo::with(['prestamo', 'libro'])->get());
    }

    public function show($id)
    {
        $detalle = DetallePrestamo::with(['prestamo', 'libro'])->find($id);
        if (!$detalle) {
            return response()->json(['message' => 'No encontrado'], 404);
        }
        return response()->json($detalle);
    }

    public function store(Request $request)
    {
        $detalle = DetallePrestamo::create($request->all());
        return response()->json($detalle, 201);
    }

    public function update(Request $request, $id)
    {
        $detalle = DetallePrestamo::find($id);
        if (!$detalle) {
            return response()->json(['message' => 'No encontrado'], 404);
        }
        $detalle->update($request->all());
        return response()->json($detalle);
    }

    public function destroy($id)
    {
        $detalle = DetallePrestamo::find($id);
        if (!$detalle) {
            return response()->json(['message' => 'No encontrado'], 404);
        }
        $detalle->delete();
        return response()->json(['message' => 'Eliminado correctamente']);
    }
}