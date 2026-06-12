<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index()
    {
        $productos = Producto::all();
        return view('productos', compact('productos'));
    }

    public function store(Request $request)
    {
        Producto::create($request->all());

        return redirect()->back()
            ->with('success', 'Producto registrado');
    }

    public function update(Request $request, Producto $producto)
    {
        $producto->update($request->all());

        return redirect()->back()
            ->with('success', 'Producto actualizado');
    }

    public function destroy(Producto $producto)
    {
        $producto->delete();

        return redirect()->back()
            ->with('success', 'Producto eliminado');
    }
}
