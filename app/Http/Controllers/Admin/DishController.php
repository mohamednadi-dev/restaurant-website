<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Dish;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DishController extends Controller
{
    public function index()
    {
        $dishes = Dish::with('category')
            ->orderBy('category_id')
            ->orderBy('name')
            ->paginate(10);

        return view('admin.dishes.index', compact('dishes'));
    }

    public function create()
    {
        return view('admin.dishes.create', [
            'dish' => new Dish(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Dish::create($this->validated($request));

        return redirect()
            ->route('admin.dishes.index')
            ->with('success', 'Plat ajouté avec succès.');
    }

    public function edit(Dish $dish)
    {
        return view('admin.dishes.edit', [
            'dish' => $dish,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Dish $dish): RedirectResponse
    {
        $dish->update($this->validated($request));

        return redirect()
            ->route('admin.dishes.index')
            ->with('success', 'Plat modifié avec succès.');
    }

    public function destroy(Dish $dish): RedirectResponse
    {
        $dish->delete();

        return redirect()
            ->route('admin.dishes.index')
            ->with('success', 'Plat supprimé.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate(
            [
                'category_id' => ['required', 'exists:categories,id'],
                'name' => ['required', 'string', 'max:150'],
                'description' => ['nullable', 'string', 'max:500'],
                'price' => ['required', 'numeric', 'min:0', 'max:99999.99'],
            ],
            [
                'required' => 'Ce champ est obligatoire.',
                'numeric' => 'Valeur invalide.',
                'max' => 'Valeur trop grande ou texte trop long.',
                'min' => 'Valeur invalide.',
                'category_id.exists' => 'Catégorie invalide.',
            ]
        );

        $data['is_available'] = $request->boolean('is_available');

        return $data;
    }
}
