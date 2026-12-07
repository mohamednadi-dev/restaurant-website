@extends('admin.layout')

@section('title', 'Messages')

@section('content')
    <h1 class="h3 mb-4">Messages</h1>

    <ul class="nav nav-pills mb-4">
        <li class="nav-item">
            <a class="nav-link {{ $filter !== 'unread' ? 'active' : '' }}"
               href="{{ route('admin.messages.index') }}">Tous</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $filter === 'unread' ? 'active' : '' }}"
               href="{{ route('admin.messages.index', ['filter' => 'unread']) }}">Non lus</a>
        </li>
    </ul>

    <div class="card dish-card">
        <div class="card-body p-4">
            @if ($messages->isEmpty())
                <p class="text-muted mb-0">Aucun message.</p>
            @else
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th></th>
                                <th>Expéditeur</th>
                                <th>Sujet</th>
                                <th>Reçu le</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($messages as $item)
                                <tr class="{{ $item->is_read ? '' : 'fw-semibold' }}">
                                    <td>
                                        @unless ($item->is_read)
                                            <span class="badge text-bg-warning">Nouveau</span>
                                        @endunless
                                    </td>
                                    <td>
                                        {{ $item->name }}<br>
                                        <small class="text-muted fw-normal">{{ $item->email }}</small>
                                    </td>
                                    <td>{{ \Illuminate\Support\Str::limit($item->subject, 50) }}</td>
                                    <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.messages.show', $item) }}"
                                           class="btn btn-sm btn-outline-dark">Lire</a>

                                        <form action="{{ route('admin.messages.destroy', $item) }}" method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Supprimer ce message ?');">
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
                    {{ $messages->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
