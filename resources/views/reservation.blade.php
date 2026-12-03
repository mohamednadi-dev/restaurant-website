@extends('layouts.app')

@section('title', 'Réservation | Restaurant')

@section('hero')
    <section class="page-header">
        <div class="container">
            <h1 class="mb-2">Réserver une table</h1>
            <p class="mb-0">Remplissez le formulaire, nous vous confirmons votre réservation rapidement.</p>
        </div>
    </section>
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">

            @if (session('success'))
                <div class="alert alert-success" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            <div class="card dish-card">
                <div class="card-body p-4 p-md-5">
                    <form action="{{ route('reservation.store') }}" method="POST" novalidate>
                        @csrf

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label">Nom complet</label>
                                <input type="text" id="name" name="name"
                                       class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name') }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="phone" class="form-label">Téléphone</label>
                                <input type="tel" id="phone" name="phone"
                                       class="form-control @error('phone') is-invalid @enderror"
                                       value="{{ old('phone') }}" required>
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" id="email" name="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email') }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="reservation_date" class="form-label">Date</label>
                                <input type="date" id="reservation_date" name="reservation_date"
                                       min="{{ date('Y-m-d') }}"
                                       class="form-control @error('reservation_date') is-invalid @enderror"
                                       value="{{ old('reservation_date') }}" required>
                                @error('reservation_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="reservation_time" class="form-label">Heure</label>
                                <input type="time" id="reservation_time" name="reservation_time"
                                       class="form-control @error('reservation_time') is-invalid @enderror"
                                       value="{{ old('reservation_time') }}" required>
                                @error('reservation_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="guests" class="form-label">Personnes</label>
                                <input type="number" id="guests" name="guests" min="1" max="20"
                                       class="form-control @error('guests') is-invalid @enderror"
                                       value="{{ old('guests', 2) }}" required>
                                @error('guests')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="message" class="form-label">Message (facultatif)</label>
                                <textarea id="message" name="message" rows="3"
                                          class="form-control @error('message') is-invalid @enderror"
                                          placeholder="Allergie, anniversaire, demande particulière...">{{ old('message') }}</textarea>
                                @error('message')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 text-center mt-4">
                                <button type="submit" class="btn btn-gold btn-lg">Réserver</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
@endsection
