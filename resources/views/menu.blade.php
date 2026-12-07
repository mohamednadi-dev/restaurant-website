@extends('layouts.app')

@section('title', 'Menu | Restaurant')

@section('hero')
    <section class="page-header">
        <div class="container">
            <h1 class="mb-2">Notre Menu</h1>
            <p class="mb-0">Des plats préparés avec soin, du matin au soir.</p>
        </div>
    </section>
@endsection

@section('content')
    @forelse ($categories as $category)
        @continue($category->dishes->isEmpty())

        <section class="mb-5">
            <h2 class="category-title h3">{{ $category->name }}</h2>

            <div class="row g-4">
                @foreach ($category->dishes as $dish)
                    <div class="col-md-6 col-lg-4">
                        <div class="card dish-card h-100 overflow-hidden">
                            @if ($dish->image_url)
                                <img src="{{ $dish->image_url }}" alt="{{ $dish->name }}"
                                     class="card-img-top dish-img" loading="lazy">
                            @endif

                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-start gap-2">
                                    <h3 class="dish-name mb-2">{{ $dish->name }}</h3>
                                    <span class="dish-price">{{ number_format($dish->price, 2, ',', ' ') }} DH</span>
                                </div>
                                <p class="text-muted small mb-0">{{ $dish->description }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @empty
        <p class="text-center text-muted">Aucun plat disponible pour le moment.</p>
    @endforelse
@endsection
