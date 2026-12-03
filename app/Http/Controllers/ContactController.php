<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function create()
    {
        return view('contact');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            [
                'name' => ['required', 'string', 'max:100'],
                'email' => ['required', 'email', 'max:150'],
                'subject' => ['required', 'string', 'max:150'],
                'message' => ['required', 'string', 'min:10', 'max:2000'],
            ],
            [
                'required' => 'Ce champ est obligatoire.',
                'email' => 'Adresse email invalide.',
                'max' => 'Texte trop long.',
                'message.min' => 'Votre message doit contenir au moins 10 caractères.',
            ]
        );

        ContactMessage::create($validated);

        return redirect()
            ->route('contact.create')
            ->with('success', 'Merci pour votre message. Nous vous répondrons dans les plus brefs délais.');
    }
}
