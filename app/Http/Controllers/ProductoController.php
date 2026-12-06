<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    // Muestra los productos, los productos solicitados y el formulario de datos del pedido
    public function getProductos()
    {
        $productos = Producto::orderBy('nombre', 'asc')->get();

        // El pedido se guarda en la sesión como [id_producto => cantidad]
        $pedido = session('pedido', []);

        $solicitados = [];
        foreach (Producto::whereIn('id', array_keys($pedido))->orderBy('nombre')->get() as $producto) {
            $solicitados[] = [
                'producto' => $producto,
                'cantidad' => $pedido[$producto->id],
            ];
        }

        return view('ordenarProductos', compact('productos', 'solicitados'));
    }

    // Agrega un producto al pedido (si ya estaba, suma una unidad)
    public function agregarProducto($id)
    {
        $producto = Producto::findOrFail($id);

        $pedido = session('pedido', []);
        $pedido[$producto->id] = ($pedido[$producto->id] ?? 0) + 1;
        session(['pedido' => $pedido]);

        return redirect('/ordenarProductos');
    }

    // Valida y guarda los datos del pedido: cliente, fecha y hora
    public function guardarDatos(Request $request)
    {
        $datos = $request->validate([
            'cliente' => 'required|string|max:100',
            'fecha'   => 'required|date',
            'hora'    => 'required|date_format:H:i',
        ], [
            'cliente.required' => 'Escribe el nombre del cliente.',
            'cliente.max'      => 'El nombre no puede pasar de 100 caracteres.',
            'fecha.required'   => 'Elige la fecha del pedido.',
            'fecha.date'       => 'La fecha no es válida.',
            'hora.required'    => 'Elige la hora del pedido.',
            'hora.date_format' => 'La hora no es válida.',
        ]);

        session([
            'cliente' => $datos['cliente'],
            'fecha'   => $datos['fecha'],
            'hora'    => $datos['hora'],
        ]);

        return redirect('/ordenarProductos')->with('exito', 'Datos del pedido guardados.');
    }
}
