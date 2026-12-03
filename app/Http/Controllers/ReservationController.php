<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function create()
    {
        return view('reservation');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            [
                'name' => ['required', 'string', 'max:100'],
                'email' => ['required', 'email', 'max:150'],
                'phone' => ['required', 'regex:/^[0-9+\s().-]{6,20}$/'],
                'reservation_date' => ['required', 'date', 'after_or_equal:today'],
                'reservation_time' => ['required', 'date_format:H:i'],
                'guests' => ['required', 'integer', 'min:1', 'max:20'],
                'message' => ['nullable', 'string', 'max:500'],
            ],
            [
                'required' => 'Ce champ est obligatoire.',
                'email' => 'Adresse email invalide.',
                'regex' => 'Numéro de téléphone invalide.',
                'date' => 'Date invalide.',
                'date_format' => 'Heure invalide.',
                'integer' => 'Nombre invalide.',
                'max' => 'Texte trop long.',
                'reservation_date.after_or_equal' => 'La date doit être aujourd\'hui ou plus tard.',
                'guests.min' => 'Minimum 1 personne.',
                'guests.max' => 'Pour plus de 20 personnes, contactez-nous directement.',
            ]
        );

        Reservation::create($validated);

        return redirect()
            ->route('reservation.create')
            ->with('success', 'Votre réservation a bien été enregistrée. Nous vous contacterons pour la confirmer.');
    }
}
