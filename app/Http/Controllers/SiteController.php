<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        return view('pages.home', ['pageTitle' => null]);
    }

    public function menu(): View
    {
        return view('pages.menu', ['pageTitle' => 'Cardápio']);
    }

    public function item(string $slug): View
    {
        $item = \App\Support\FdData::getItem($slug);

        return view('pages.item', [
            'pageTitle' => $item['slug'] ?? 'Cardápio',
            'slug' => $slug,
            'item' => $item,
        ]);
    }

    public function location(): View
    {
        return view('pages.location', ['pageTitle' => 'Onde estamos']);
    }

    public function about(): View
    {
        return view('pages.about', ['pageTitle' => 'Sobre']);
    }
}
