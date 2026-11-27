<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class AppController extends Controller
{
    public function dashboard(): View
    {
        return view('pages.app.dashboard', ['pageTitle' => 'Painel']);
    }

    public function orders(): View
    {
        return view('pages.app.orders', ['pageTitle' => 'Pedidos']);
    }

    public function location(): View
    {
        return view('pages.app.location', ['pageTitle' => 'Localização & Agenda']);
    }

    public function settings(): View
    {
        return view('pages.app.settings', ['pageTitle' => 'Configurações']);
    }
}
