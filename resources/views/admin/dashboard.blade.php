@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')
    <h1 class="h3 mb-4">Dashboard</h1>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card dish-card h-100">
                <div class="card-body p-4">
                    <p class="text-muted mb-1">Plats</p>
                    <p class="display-6 mb-0">{{ $dishesCount }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card dish-card h-100">
                <div class="card-body p-4">
                    <p class="text-muted mb-1">Réservations en attente</p>
                    <p class="display-6 mb-0">{{ $pendingReservations }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card dish-card h-100">
                <div class="card-body p-4">
                    <p class="text-muted mb-1">Messages non lus</p>
                    <p class="display-6 mb-0">{{ $unreadMessages }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card dish-card">
        <div class="card-body p-4">
            <h2 class="h5 mb-3">Dernières réservations</h2>

            @if ($latestReservations->isEmpty())
                <p class="text-muted mb-0">Aucune réservation pour le moment.</p>
            @else
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Date</th>
                                <th>Heure</th>
                                <th>Personnes</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($latestReservations as $reservation)
                                <tr>
                                    <td>{{ $reservation->name }}</td>
                                    <td>{{ $reservation->reservation_date->format('d/m/Y') }}</td>
                                    <td>{{ substr($reservation->reservation_time, 0, 5) }}</td>
                                    <td>{{ $reservation->guests }}</td>
                                    <td><span class="badge text-bg-warning">{{ $reservation->status }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection
