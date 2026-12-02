<?php

namespace App\Http\Controllers;

use App\Models\Dish;

class HomeController extends Controller
{
    public function index()
    {
        $featuredDishes = Dish::with('category')
            ->where('is_available', true)
            ->latest()
            ->take(3)
            ->get();

        return view('home', compact('featuredDishes'));
    }
}
