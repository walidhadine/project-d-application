@extends('base')
@section('title', 'Modifier un Contact')
@section('header')
@include('header')
@endsection
@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card card-custom">
            <div class="card-header card-header-custom">
                <h1 class="mb-0 d-flex align-items-center">
                    <i class="bi bi-pencil me-2"></i>
                    Modifier un Contact
                </h1>
            </div>
            <div class="card-body">
                @if ($errors->any())
                <div class="alert alert-danger d-flex align-items-center">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <div>
                        <strong>Erreurs:</strong>
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>   
                @endif
                <form action="{{route('contacts.update',$contact->id)}}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="first_name" class="form-label d-flex align-items-center">
                            <i class="bi bi-person me-2 text-primary"></i>
                            Prénom
                        </label>
                        <input type="text" class="form-control" id="first_name" name="first_name" value="{{ $contact->first_name }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="last_name" class="form-label d-flex align-items-center">
                            <i class="bi bi-person-badge me-2 text-primary"></i>
                            Nom
                        </label>
                        <input type="text" class="form-control" id="last_name" name="last_name" value="{{ $contact->last_name }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label d-flex align-items-center">
                            <i class="bi bi-envelope me-2 text-primary"></i>
                            Adresse Email
                        </label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ $contact->email }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="country" class="form-label d-flex align-items-center">
                            <i class="bi bi-globe me-2 text-primary"></i>
                            Pays
                        </label>
                        <input type="text" class="form-control" id="country" name="country" value="{{ $contact->country }}">
                    </div>
                    <div class="mb-3">
                        <label for="city" class="form-label d-flex align-items-center">
                            <i class="bi bi-geo-alt me-2 text-primary"></i>
                            Ville
                        </label>
                        <input type="text" class="form-control" id="city" name="city" value="{{ $contact->city }}">
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('contacts.index') }}" class="btn btn-secondary d-flex align-items-center">
                            <i class="bi bi-arrow-left me-2"></i>
                            Annuler
                        </a>
                        <button type="submit" class="btn btn-warning d-flex align-items-center">
                            <i class="bi bi-check-circle me-2"></i>
                            Mettre à jour
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@section('footer')
@include('footer')
@endsection