@extends('layouts.app')

@section('title', 'Menu | Restaurant')

@section('content')
    <h1 class="mb-4 text-center">Notre Menu</h1>

    @forelse ($categories as $category)
        @continue($category->dishes->isEmpty())

        <section class="mb-5">
            <h2 class="h3 border-bottom pb-2 mb-3">{{ $category->name }}</h2>

            <div class="row g-3">
                @foreach ($category->dishes as $dish)
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <h3 class="h5 card-title mb-1">{{ $dish->name }}</h3>
                                    <span class="badge bg-dark">{{ number_format($dish->price, 2, ',', ' ') }} DH</span>
                                </div>
                                <p class="card-text text-muted mb-0">{{ $dish->description }}</p>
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
