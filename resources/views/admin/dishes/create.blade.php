@extends('admin.layout')

@section('title', 'Ajouter un plat')

@section('content')
    <h1 class="h3 mb-4">Ajouter un plat</h1>

    <div class="card dish-card">
        <div class="card-body p-4">
            <form action="{{ route('admin.dishes.store') }}" method="POST" enctype="multipart/form-data" novalidate>
                @csrf

                @include('admin.dishes._form')

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-gold">Enregistrer</button>
                    <a href="{{ route('admin.dishes.index') }}" class="btn btn-outline-dark">Annuler</a>
                </div>
            </form>
        </div>
    </div>
@endsection
