<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Dish;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('dishes', 'public');
        }

        Dish::create($data);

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
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            $this->deleteImage($dish);
            $data['image'] = $request->file('image')->store('dishes', 'public');
        } elseif ($request->boolean('remove_image')) {
            $this->deleteImage($dish);
            $data['image'] = null;
        }

        $dish->update($data);

        return redirect()
            ->route('admin.dishes.index')
            ->with('success', 'Plat modifié avec succès.');
    }

    public function destroy(Dish $dish): RedirectResponse
    {
        $this->deleteImage($dish);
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
                'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            ],
            [
                'required' => 'Ce champ est obligatoire.',
                'numeric' => 'Valeur invalide.',
                'max' => 'Valeur trop grande ou texte trop long.',
                'min' => 'Valeur invalide.',
                'category_id.exists' => 'Catégorie invalide.',
                'image.image' => 'Le fichier doit être une image.',
                'image.mimes' => 'Formats acceptés : jpg, jpeg, png, webp.',
                'image.max' => 'L\'image ne doit pas dépasser 2 Mo.',
            ]
        );

        unset($data['image']);
        $data['is_available'] = $request->boolean('is_available');

        return $data;
    }

    private function deleteImage(Dish $dish): void
    {
        if ($dish->image) {
            Storage::disk('public')->delete($dish->image);
        }
    }
}
