@extends('layouts.app')

@section('title', 'Accueil | Restaurant')

@section('content')
    <section class="bg-dark text-white rounded-3 p-5 mb-5 text-center">
        <h1 class="display-5 fw-bold">Bienvenue au Restaurant</h1>
        <p class="lead mb-4">Une cuisine marocaine authentique, préparée avec des produits frais.</p>
        <a href="{{ route('menu') }}" class="btn btn-light btn-lg">Voir le menu</a>
    </section>

    <section>
        <h2 class="text-center mb-4">Nos plats à découvrir</h2>

        <div class="row g-3">
            @forelse ($featuredDishes as $dish)
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <span class="badge bg-secondary mb-2">{{ $dish->category->name }}</span>
                            <div class="d-flex justify-content-between align-items-start">
                                <h3 class="h5 card-title mb-1">{{ $dish->name }}</h3>
                                <span class="badge bg-dark">{{ number_format($dish->price, 2, ',', ' ') }} DH</span>
                            </div>
                            <p class="card-text text-muted mb-0">{{ $dish->description }}</p>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-center text-muted">Aucun plat disponible pour le moment.</p>
            @endforelse
        </div>

        <div class="text-center mt-4">
            <a href="{{ route('menu') }}" class="btn btn-outline-dark">Voir tout le menu</a>
        </div>
    </section>
@endsection
