@extends('admin.layout')

@section('title', 'Plats')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Plats</h1>
        <a href="{{ route('admin.dishes.create') }}" class="btn btn-gold">Ajouter un plat</a>
    </div>

    <div class="card dish-card">
        <div class="card-body p-4">
            @if ($dishes->isEmpty())
                <p class="text-muted mb-0">Aucun plat pour le moment.</p>
            @else
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Catégorie</th>
                                <th>Prix</th>
                                <th>Statut</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($dishes as $dish)
                                <tr>
                                    <td>{{ $dish->name }}</td>
                                    <td>{{ $dish->category->name }}</td>
                                    <td>{{ number_format($dish->price, 2, ',', ' ') }} DH</td>
                                    <td>
                                        @if ($dish->is_available)
                                            <span class="badge text-bg-success">Disponible</span>
                                        @else
                                            <span class="badge text-bg-secondary">Indisponible</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.dishes.edit', $dish) }}"
                                           class="btn btn-sm btn-outline-dark">Modifier</a>

                                        <form action="{{ route('admin.dishes.destroy', $dish) }}" method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Supprimer ce plat ?');">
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
                    {{ $dishes->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
