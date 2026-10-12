<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/abonnement', [PageController::class, 'pricing'])->name('pricing');
Route::get('/installation', [PageController::class, 'installation'])->name('installation');
Route::redirect('/iptv-installeren', '/installation', 301);
Route::get('/blog', [PageController::class, 'blog'])->name('blog');
Route::get('/blog/{slug}', [PageController::class, 'article'])->name('blog.show');
Route::get('/kontaktieren', [PageController::class, 'contact'])->name('contact');
Route::redirect('/contact', '/kontaktieren');
Route::get('/faq', [PageController::class, 'faq'])->name('faq');
Route::post('/kontaktieren', ContactController::class)->name('contact.submit');
