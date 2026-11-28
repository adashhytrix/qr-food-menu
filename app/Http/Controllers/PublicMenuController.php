<?php

namespace App\Http\Controllers;

use App\Models\Restaurant;
use Illuminate\Http\Request;

class PublicMenuController extends Controller
{
   
public function index(string $slug, ?string $token = null)
{
    $restaurant = \App\Models\Restaurant::where('slug', $slug)
        ->where('status', true)
        ->firstOrFail();

    $table = null;

    if ($token !== null) {
        $table = $restaurant->tables()
            ->where('qr_token', $token)
            ->where('status', true)
            ->firstOrFail();
    }

    $categories = $restaurant->categories()
        ->where('status', true)
        ->with([
            'products' => function ($query) {
                $query->where('is_available', true)
                    ->orderBy('name');
            }
        ])
        ->orderBy('sort_order')
        ->orderBy('name')
        ->get();

    return view('menu.index', compact(
        'restaurant',
        'categories',
        'table'
    ));
}

}