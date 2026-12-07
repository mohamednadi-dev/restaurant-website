@extends('admin.layout')

@section('title', 'Réservations')

@section('content')
    <h1 class="h3 mb-4">Réservations</h1>

    <ul class="nav nav-pills mb-4">
        <li class="nav-item">
            <a class="nav-link {{ $status === null ? 'active' : '' }}"
               href="{{ route('admin.reservations.index') }}">Toutes</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $status === 'pending' ? 'active' : '' }}"
               href="{{ route('admin.reservations.index', ['status' => 'pending']) }}">En attente</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $status === 'confirmed' ? 'active' : '' }}"
               href="{{ route('admin.reservations.index', ['status' => 'confirmed']) }}">Confirmées</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $status === 'cancelled' ? 'active' : '' }}"
               href="{{ route('admin.reservations.index', ['status' => 'cancelled']) }}">Annulées</a>
        </li>
    </ul>

    <div class="card dish-card">
        <div class="card-body p-4">
            @if ($reservations->isEmpty())
                <p class="text-muted mb-0">Aucune réservation.</p>
            @else
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Client</th>
                                <th>Date</th>
                                <th>Heure</th>
                                <th>Pers.</th>
                                <th>Message</th>
                                <th>Statut</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($reservations as $reservation)
                                @php
                                    $badge = [
                                        'pending' => ['warning', 'En attente'],
                                        'confirmed' => ['success', 'Confirmée'],
                                        'cancelled' => ['secondary', 'Annulée'],
                                    ][$reservation->status] ?? ['secondary', $reservation->status];
                                @endphp
                                <tr>
                                    <td>
                                        <strong>{{ $reservation->name }}</strong><br>
                                        <small class="text-muted">{{ $reservation->phone }}</small><br>
                                        <small class="text-muted">{{ $reservation->email }}</small>
                                    </td>
                                    <td>{{ $reservation->reservation_date->format('d/m/Y') }}</td>
                                    <td>{{ substr($reservation->reservation_time, 0, 5) }}</td>
                                    <td>{{ $reservation->guests }}</td>
                                    <td>
                                        <small class="text-muted" title="{{ $reservation->message }}">
                                            {{ \Illuminate\Support\Str::limit($reservation->message, 40) ?: '-' }}
                                        </small>
                                    </td>
                                    <td>
                                        <span class="badge text-bg-{{ $badge[0] }}">{{ $badge[1] }}</span>
                                    </td>
                                    <td class="text-end">
                                        @if ($reservation->status !== 'confirmed')
                                            <form action="{{ route('admin.reservations.status', $reservation) }}"
                                                  method="POST" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="confirmed">
                                                <button type="submit" class="btn btn-sm btn-outline-success">Confirmer</button>
                                            </form>
                                        @endif

                                        @if ($reservation->status !== 'cancelled')
                                            <form action="{{ route('admin.reservations.status', $reservation) }}"
                                                  method="POST" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="cancelled">
                                                <button type="submit" class="btn btn-sm btn-outline-secondary">Annuler</button>
                                            </form>
                                        @endif

                                        <form action="{{ route('admin.reservations.destroy', $reservation) }}"
                                              method="POST" class="d-inline"
                                              onsubmit="return confirm('Supprimer cette réservation ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $reservations->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
