<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class AppShopController extends Controller
{
    public function menu(): View
    {
        return view('pages.app.menu', ['pageTitle' => 'Cardápio']);
    }
}
