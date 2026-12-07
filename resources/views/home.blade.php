@extends('layouts.app')

@section('title', 'Accueil | Restaurant')

@section('hero')
    <section class="hero">
        <div class="container">
            <p class="eyebrow mb-3">Cuisine marocaine</p>
            <h1 class="mb-4">Bienvenue au Restaurant</h1>
            <p class="lead mb-4 mx-auto" style="max-width: 600px;">
                Une cuisine authentique, préparée avec des produits frais et beaucoup de passion.
            </p>
            <a href="{{ route('menu') }}" class="btn btn-gold btn-lg">Découvrir le menu</a>
        </div>
    </section>
@endsection

@section('content')
    <section class="mb-5">
        <h2 class="section-title">Nos plats à découvrir</h2>

        <div class="row g-4">
            @forelse ($featuredDishes as $dish)
                <div class="col-md-4">
                    <div class="card dish-card h-100 overflow-hidden">
                        @if ($dish->image_url)
                            <img src="{{ $dish->image_url }}" alt="{{ $dish->name }}"
                                 class="card-img-top dish-img" loading="lazy">
                        @endif

                        <div class="card-body p-4">
                            <span class="badge badge-category mb-3">{{ $dish->category->name }}</span>
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <h3 class="dish-name mb-2">{{ $dish->name }}</h3>
                                <span class="dish-price">{{ number_format($dish->price, 2, ',', ' ') }} DH</span>
                            </div>
                            <p class="text-muted small mb-0">{{ $dish->description }}</p>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-center text-muted">Aucun plat disponible pour le moment.</p>
            @endforelse
        </div>

        <div class="text-center mt-5">
            <a href="{{ route('menu') }}" class="btn btn-outline-gold">Voir tout le menu</a>
        </div>
    </section>

    <section class="py-4">
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="feature-icon">✦</div>
                <h3 class="h5">Produits frais</h3>
                <p class="text-muted small">Des ingrédients sélectionnés chaque jour.</p>
            </div>
            <div class="col-md-4">
                <div class="feature-icon">✦</div>
                <h3 class="h5">Recettes traditionnelles</h3>
                <p class="text-muted small">Des saveurs authentiques, transmises de génération en génération.</p>
            </div>
            <div class="col-md-4">
                <div class="feature-icon">✦</div>
                <h3 class="h5">Service chaleureux</h3>
                <p class="text-muted small">Un accueil simple et attentionné pour chaque client.</p>
            </div>
        </div>
    </section>
@endsection
