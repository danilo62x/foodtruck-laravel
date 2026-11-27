<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class CartController extends Controller
{
    public function cart(): View
    {
        return view('pages.cart', ['pageTitle' => 'Carrinho']);
    }

    public function track(string $code): View
    {
        return view('pages.track', [
            'pageTitle' => 'Acompanhar pedido',
            'code' => $code,
        ]);
    }
}
