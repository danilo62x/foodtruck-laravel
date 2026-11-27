<?php

use App\Http\Controllers\AppController;
use App\Http\Controllers\AppShopController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

// ─── Public site (navbar + footer + cart drawer) ─────────────────────────────
Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/cardapio', [SiteController::class, 'menu'])->name('menu');
Route::get('/item/{slug}', [SiteController::class, 'item'])->name('item');
Route::get('/onde-estamos', [SiteController::class, 'location'])->name('location');
Route::get('/sobre', [SiteController::class, 'about'])->name('about');

// ─── Cart + order tracking (public) ──────────────────────────────────────────
Route::get('/carrinho', [CartController::class, 'cart'])->name('cart');
Route::get('/pedido/{code}', [CartController::class, 'track'])->name('track');

// ─── Auth (guest only) ───────────────────────────────────────────────────────
Route::middleware('guest.mock')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registro', [AuthController::class, 'register'])->name('register.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ─── App (truck operation — auth-gated, mock) ────────────────────────────────
Route::middleware('auth.mock')->group(function () {
    Route::get('/app', [AppController::class, 'dashboard'])->name('dashboard');
    Route::get('/app/pedidos', [AppController::class, 'orders'])->name('app.orders');
    Route::get('/app/cardapio', [AppShopController::class, 'menu'])->name('app.menu');
    Route::get('/app/localizacao', [AppController::class, 'location'])->name('app.location');
    Route::get('/app/configuracoes', [AppController::class, 'settings'])->name('app.settings');
});

// ─── Fallback 404 ────────────────────────────────────────────────────────────
Route::fallback(fn () => response()->view('pages.not-found', ['pageTitle' => '404'], 404));
