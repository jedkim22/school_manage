<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ asset('bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('bootstrap/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <title>Gestion des Enseignants</title>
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
                        <h2>Gestion des Enseignants</h2>
                    </div>
                    <div class="user--info">
                        <a href="{{ route('enseignants.create') }}" class="btn btn-primary">Ajouter un Enseignant</a>
                        <form action="{{ route('auth.logout') }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="submit" class="fa fa-sign-out-alt"></button>
                        </form>
                        <img src="img/pdp.jpg" alt="">
                    </div>
                </div>

                <div class="card--container">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Nom</th>
                                    <th>Email</th>
                                    <th>Matière</th>
                                    <th>Classe</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($enseignants as $enseignant)
                                <tr>
                                    <td>{{ $enseignant->name }}</td>
                                    <td>{{ $enseignant->email }}</td>
                                    <td>{{ $enseignant->matiere->nom ?? 'N/A' }}</td>
                                    <td>{{ $enseignant->classe->nom ?? 'N/A' }}</td>
                                    <td>
                                        <a href="{{ route('enseignants.edit', $enseignant) }}" class="btn btn-warning btn-sm">Modifier</a>
                                        <form action="{{ route('enseignants.destroy', $enseignant) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet enseignant ?')">Supprimer</button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
