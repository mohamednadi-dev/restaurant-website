@extends('admin.layout')

@section('title', 'Modifier un plat')

@section('content')
    <h1 class="h3 mb-4">Modifier : {{ $dish->name }}</h1>

    <div class="card dish-card">
        <div class="card-body p-4">
            <form action="{{ route('admin.dishes.update', $dish) }}" method="POST" enctype="multipart/form-data" novalidate>
                @csrf
                @method('PUT')

                @include('admin.dishes._form')

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-gold">Mettre à jour</button>
                    <a href="{{ route('admin.dishes.index') }}" class="btn btn-outline-dark">Annuler</a>
                </div>
            </form>
        </div>
    </div>
@endsection
