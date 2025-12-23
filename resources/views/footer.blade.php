@section('footer')
<footer class="footer-custom py-5 mt-5">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <div class="d-flex align-items-center mb-3">
                    <i class="bi bi-people-fill me-2 fs-4"></i>
                    <h5 class="mb-0">Contact Manager</h5>
                </div>
                <p class="text-light opacity-75">Application moderne de gestion des contacts avec Laravel et Bootstrap</p>
                <div class="d-flex gap-3">
                    <a href="#" class="text-light fs-5"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="text-light fs-5"><i class="bi bi-twitter"></i></a>
                    <a href="#" class="text-light fs-5"><i class="bi bi-linkedin"></i></a>
                    <a href="#" class="text-light fs-5"><i class="bi bi-github"></i></a>
                </div>
            </div>
            <div class="col-md-4">
                <h5 class="mb-3"><i class="bi bi-link-45deg me-2"></i>Liens utiles</h5>
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <a href="{{ route('contacts.index') }}" class="text-light text-decoration-none d-flex align-items-center">
                            <i class="bi bi-house-door me-2"></i>Liste des contacts
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="{{ route('contacts.create') }}" class="text-light text-decoration-none d-flex align-items-center">
                            <i class="bi bi-person-plus me-2"></i>Ajouter un contact
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="#" class="text-light text-decoration-none d-flex align-items-center">
                            <i class="bi bi-question-circle me-2"></i>Aide
                        </a>
                    </li>
                </ul>
            </div>
            <div class="col-md-4">
                <h5 class="mb-3"><i class="bi bi-info-circle me-2"></i>Informations</h5>
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <span class="text-light opacity-75 d-flex align-items-center">
                            <i class="bi bi-envelope me-2"></i>contact@manager.com
                        </span>
                    </li>
                    <li class="mb-2">
                        <span class="text-light opacity-75 d-flex align-items-center">
                            <i class="bi bi-telephone me-2"></i>+33 1 23 45 67 89
                        </span>
                    </li>
                    <li class="mb-2">
                        <span class="text-light opacity-75 d-flex align-items-center">
                            <i class="bi bi-geo-alt me-2"></i>Paris, France
                        </span>
                    </li>
                </ul>
            </div>
        </div>
        <hr class="border-secondary my-4">
        <div class="text-center">
            <p class="mb-0 text-light opacity-75">
                <i class="bi bi-c-circle me-1"></i>
                {{ date('Y') }} Contact Manager. Tous droits réservés.
            </p>
        </div>
    </div>
</footer>
@endsection