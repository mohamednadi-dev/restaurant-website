<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    private const STATUSES = ['pending', 'confirmed', 'cancelled'];

    public function index(Request $request)
    {
        $status = $request->query('status');

        $reservations = Reservation::query()
            ->when(
                in_array($status, self::STATUSES, true),
                fn ($query) => $query->where('status', $status)
            )
            ->orderByDesc('reservation_date')
            ->orderByDesc('reservation_time')
            ->paginate(10)
            ->withQueryString();

        return view('admin.reservations.index', compact('reservations', 'status'));
    }

    public function updateStatus(Request $request, Reservation $reservation): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:' . implode(',', self::STATUSES)],
        ]);

        $reservation->update($data);

        return back()->with('success', 'Statut de la réservation mis à jour.');
    }

    public function destroy(Reservation $reservation): RedirectResponse
    {
        $reservation->delete();

        return back()->with('success', 'Réservation supprimée.');
    }
}
