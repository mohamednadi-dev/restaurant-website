@extends('layouts.app')

@section('title', 'Contact | Restaurant')

@section('hero')
    <section class="page-header">
        <div class="container">
            <h1 class="mb-2">Contactez-nous</h1>
            <p class="mb-0">Une question, une remarque ? Écrivez-nous, nous vous répondons rapidement.</p>
        </div>
    </section>
@endsection

@section('content')
    <div class="row g-4 justify-content-center">

        <div class="col-lg-4">
            <div class="card dish-card h-100">
                <div class="card-body p-4">
                    <h2 class="h4 mb-4">Nos coordonnées</h2>

                    <p class="mb-3">
                        <strong>Adresse</strong><br>
                        <span class="text-muted">Béni Mellal, Maroc</span>
                    </p>
                    <p class="mb-3">
                        <strong>Téléphone</strong><br>
                        <span class="text-muted">+212 6 00 00 00 00</span>
                    </p>
                    <p class="mb-3">
                        <strong>Email</strong><br>
                        <span class="text-muted">contact@restaurant.com</span>
                    </p>
                    <p class="mb-0">
                        <strong>Horaires</strong><br>
                        <span class="text-muted">Lundi - Dimanche<br>12h00 - 23h00</span>
                    </p>
                </div>
            </div>
        </div>

        <div class="col-lg-8">

            @if (session('success'))
                <div class="alert alert-success" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            <div class="card dish-card">
                <div class="card-body p-4 p-md-5">
                    <form action="{{ route('contact.store') }}" method="POST" novalidate>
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
                                <label for="email" class="form-label">Email</label>
                                <input type="email" id="email" name="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email') }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="subject" class="form-label">Sujet</label>
                                <input type="text" id="subject" name="subject"
                                       class="form-control @error('subject') is-invalid @enderror"
                                       value="{{ old('subject') }}" required>
                                @error('subject')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="message" class="form-label">Message</label>
                                <textarea id="message" name="message" rows="5"
                                          class="form-control @error('message') is-invalid @enderror"
                                          required>{{ old('message') }}</textarea>
                                @error('message')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 text-center mt-4">
                                <button type="submit" class="btn btn-gold btn-lg">Envoyer</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
@endsection
