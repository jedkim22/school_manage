<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ asset('bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('bootstrap/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <title>Modifier un Enseignant</title>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar Navigation -->
            <nav class="sidebar">
                <div class="logo">
                    <img src="img/pdp.jpg" alt="">
                    <span>School Management</span>
                </div>
                <ul class="menu">
                    <li>
                        <a href="{{ route('dash.index') }}">
                            <i class="fa fa-compass tb"></i>
                            <span class="tb">Tableau de bord</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('etudiants.index') }}">
                            <i class="fas fa-user"></i>
                            <span>Etudiants</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('classes.index') }}">
                            <i class="fas fa-users"></i>
                            <span>Classes</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('matiere.index') }}">
                            <i class="fas fa-chart-bar"></i>
                            <span>Matières</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('coef.index') }}">
                            <i class="fas fa-briefcase"></i>
                            <span>Coefficients</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('exam.select_class') }}">
                            <i class="fas fa-question-circle"></i>
                            <span>Notes</span>
                        </a>
                    </li>
                    <li class="active">
                        <a href="{{ route('enseignants.index') }}">
                            <i class="fas fa-chalkboard-teacher"></i>
                            <span>Enseignants</span>
                        </a>
                    </li>
                </ul>
            </nav>

            <!-- Main Content -->
            <div class="main--content col-md-10">
                <div class="header--wrapper">
                    <div class="header--title">
                        <h2>Modifier un Enseignant</h2>
                    </div>
                    <div class="user--info">
                        <form action="{{ route('auth.logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="fa fa-sign-out-alt"></button>
                        </form>
                        <img src="img/pdp.jpg" alt="">
                    </div>
                </div>

                <div class="card--container">
                    <form action="{{ route('enseignants.update', $enseignant) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label for="name">Nom</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ $enseignant->name }}" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" class="form-control" id="email" name="email" value="{{ $enseignant->email }}" required>
                        </div>
                        <div class="form-group">
                            <label for="matiere_id">Matière</label>
                            <select class="form-control" id="matiere_id" name="matiere_id" required>
                                <option value="">Sélectionner une matière</option>
                                @foreach($matieres as $matiere)
                                <option value="{{ $matiere->id }}" {{ $enseignant->matiere_id == $matiere->id ? 'selected' : '' }}>{{ $matiere->nom }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="classe_id">Classe</label>
                            <select class="form-control" id="classe_id" name="classe_id" required>
                                <option value="">Sélectionner une classe</option>
                                @foreach($classes as $classe)
                                <option value="{{ $classe->id }}" {{ $enseignant->classe_id == $classe->id ? 'selected' : '' }}>{{ $classe->nom }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Mettre à jour</button>
                        <a href="{{ route('enseignants.index') }}" class="btn btn-secondary">Annuler</a>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
