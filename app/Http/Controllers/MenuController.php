<?php

namespace App\Http\Controllers;

use App\Models\Category;

class MenuController extends Controller
{
    public function index()
    {
        $categories = Category::with([
            'dishes' => fn ($query) => $query->where('is_available', true),
        ])->get();

        return view('menu', compact('categories'));
    }
}
