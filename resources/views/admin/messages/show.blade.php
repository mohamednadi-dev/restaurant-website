@extends('admin.layout')

@section('title', 'Message')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">{{ $contactMessage->subject }}</h1>
        <a href="{{ route('admin.messages.index') }}" class="btn btn-outline-dark">Retour</a>
    </div>

    <div class="card dish-card">
        <div class="card-body p-4">
            <p class="mb-1">
                <strong>De :</strong> {{ $contactMessage->name }}
                (<a href="mailto:{{ $contactMessage->email }}">{{ $contactMessage->email }}</a>)
            </p>
            <p class="text-muted small mb-4">
                Reçu le {{ $contactMessage->created_at->format('d/m/Y à H:i') }}
            </p>

            <div class="border rounded p-3 bg-light mb-4">
                {!! nl2br(e($contactMessage->message)) !!}
            </div>

            <a href="mailto:{{ $contactMessage->email }}?subject={{ rawurlencode('Re: ' . $contactMessage->subject) }}"
               class="btn btn-gold">Répondre par email</a>
        </div>
    </div>
@endsection
