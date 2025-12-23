@extends('base')
@section('title', 'Liste des Contacts')
@section('header')
@include('header')
@endsection
@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <h1 class="mb-0 d-flex align-items-center">
                <i class="bi bi-people-fill me-3 text-primary"></i>
                Liste des Contacts
            </h1>
            <a href="{{ route('contacts.create') }}" class="btn btn-primary-custom d-flex align-items-center">
                <i class="bi bi-person-plus me-2"></i>
                Ajouter un Contact
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="table-responsive table-custom">
            <table class="table table-hover mb-0">
                <thead class="table-primary">
                    <tr>
                        <th><i class="bi bi-hash me-1"></i>ID</th>
                        <th><i class="bi bi-person me-1"></i>Prénom</th>
                        <th><i class="bi bi-person-badge me-1"></i>Nom</th>
                        <th><i class="bi bi-envelope me-1"></i>Email</th>
                        <th><i class="bi bi-globe me-1"></i>Pays</th>
                        <th><i class="bi bi-geo-alt me-1"></i>Ville</th>
                        <th><i class="bi bi-gear me-1"></i>Actions</th>
                    </tr>
                </thead>
                <tbody>
                @foreach ($contacts as $contact)
                    <tr>
                        <td><span class="badge bg-primary">{{ $contact->id }}</span></td>
                        <td>{{ $contact->first_name }}</td>
                        <td>{{ $contact->last_name }}</td>
                        <td><a href="mailto:{{ $contact->email }}" class="text-decoration-none">{{ $contact->email }}</a></td>
                        <td>{{ $contact->country }}</td>
                        <td>{{ $contact->city }}</td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('contacts.edit', $contact->id) }}" class="btn btn-sm btn-outline-warning d-flex align-items-center">
                                    <i class="bi bi-pencil me-1"></i>Modifier
                                </a>
                                <form action="{{ route('contacts.destroy', $contact->id) }}" method="POST" style="display:inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger d-flex align-items-center" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce contact?')">
                                        <i class="bi bi-trash me-1"></i>Supprimer
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr> 
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
@section('footer')
@include('footer')
@endsection

<script>
function toggleTheme() {
    document.body.classList.toggle('dark-theme');
}
</script>