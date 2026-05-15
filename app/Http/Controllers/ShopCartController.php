<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Shoe;

class ShopCartController extends Controller
{
    public function index()
    {
        $shopcart = session()->get('shopcart', []);
        return view('shopcart.index', compact('shopcart'));
    }

    public function agregar(Request $request, $id)
    {
        $shoe = Shoe::findOrFail($id);
        $shopcart = session()->get('shopcart', []);

        if (isset($shopcart[$id])) {
            $shopcart[$id]['cantidad']++;
        } else {
            $shopcart[$id] = [
                "nombre" => $shoe->title,
                "cantidad" => 1,
                "precio" => $shoe->price,
                "imagen" => $shoe->imagen ?? null
            ];
        }

        session()->put('shopcart', $shopcart);
        return redirect()->back()->with('success', '!Producto agregado al carrito de compras!');
    }

    public function quitar($id)
    {
        $shopcart = session()->get('shopcart', []);
        if (isset($shopcart[$id])) {
            unset($shopcart[$id]);
            session()->put('shopcart', $shopcart);
        }
        return redirect()->back()->with('success', '!Producto eliminado del carrito de compras!');
    }

    public function vaciar()
    {
        session()->forget('shopcart');
        return redirect()->back()->with('success', '!Carrito de compras vacío!');
    }

    public function aumentarCantidad($id)
{
    $shopcart = session()->get('shopcart', []);

    if (isset($shopcart[$id])) {
        $shopcart[$id]['cantidad']++;
        session()->put('shopcart', $shopcart);
    }

    return redirect()->back()->with('success', 'Cantidad aumentada');
}

    public function disminuirCantidad($id)
    {
    $shopcart = session()->get('shopcart', []);

    if (isset($shopcart[$id])) {
        if ($shopcart[$id]['cantidad'] > 1) {
            $shopcart[$id]['cantidad']--;
        } else {
            unset($shopcart[$id]); // Si llega a 0 lo elimina
        }
        session()->put('shopcart', $shopcart);
    }

    return redirect()->back()->with('success', 'Cantidad disminuida');
    }
}
