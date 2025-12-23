@section('header')
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="{{ route('contacts.index') }}">
            <i class="bi bi-people-fill me-2"></i>
            <img src="https://picsum.photos/seed/contactmanager/30/30.jpg" alt="Logo" class="rounded-circle me-2" style="width: 30px; height: 30px;">
            <span class="fw-bold">Contact Manager</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center" href="{{ route('contacts.index') }}">
                        <i class="bi bi-house-door me-1"></i>
                        Accueil
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center" href="{{ route('contacts.create') }}">
                        <i class="bi bi-person-plus me-1"></i>
                        Ajouter Contact
                    </a>
                </li>
            </ul>
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center" href="#" onclick="toggleTheme()">
                        <i class="bi bi-palette me-1"></i>
                        Thème
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
@endsection