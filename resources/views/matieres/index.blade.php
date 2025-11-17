<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{asset('bootstrap/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('bootstrap/all.min.css') }}">
    <link rel="stylesheet" href="{{asset('css/style.css')}}">
    <title>Document</title>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <nav class="sidebar">
                    <div class="logo">
                        <img src="img/pdp.jpg" alt=""><span>School Management</span>
                    </div>
                    <ul class="menu">
                        <li>
                            <a href="{{route('dash.index')}}">
                                <i class="fa fa-compass"></i>
                                <span>Tableau de bord</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{route('etudiants.index')}}">
                                <i class="fas fa-user"></i>
                                <span>Etudiants</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{route('classes.index')}}">
                                <i class="fas fa-users"></i>
                                <span>Classes</span>
                            </a>
                        </li>
                        <li class="active">
                            <a href="{{ route('matiere.index') }}">
                                <i class="fas fa-chart-bar tb"></i>
                                <span class="tb">Matières</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{route('coef.index')}}">
                                <i class="fas fa-briefcase"></i>
                                <span>Coefficients</span>
                            </a>
                        <li>
                            <a href="{{route('exam.select_class')}}">
                                <i class="fas fa-question-circle"></i>
                                <span>Notes</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{route('enseignants.index')}}">
                                <i class="fas fa-chalkboard-teacher"></i>
                                <span>Enseignants</span>
                            </a>
                        </li>
                    </ul>
            </nav>

            <div class="main--content">
                <div class="header--wrapper">
                    <div class="header--title">
                        <!-- <span>Gestion</span> -->
                        <h2>Matières</h2>
                    </div>
                    <div class="user--info">
                        <div class="search--box">
                            <form action="{{route('etudiants.index')}}" method="GET" class="mb-3">
                                <input type="text" name="search" value="{{request('search')}}">
                                <button type="submit"><i class="fa-solid fa-search"></i></button>
                            </form>
                        </div>
                        <a href="{{route('matiere.index')}}"><i class="fa fa-sync"></i></a>
                        <form action="{{ route('auth.logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="fa fa-sign-out-alt"></button>
                        </form>
                        <img src="img/pdp.jpg" alt="">
                    </div>
                </div>
            </div>

            <div class="tableau row">
                <div class="col-md-3">
                    <form action="{{ isset($matiere) ? route('matiere.update', $matiere) : route('matiere.store') }}" method="POST">
                        @csrf
                        @if (isset($matiere))
                            @method('PUT')
                        @endif

                        <div class="col">
                            <label for="nom">Nom de la matière</label>
                            <input class="form-control" type="text" name="nom" value="{{ isset($matiere) ? $matiere->nom : '' }}">
                        </div>
                        <button type="submit" class="btn btn-primary ad"> {{ isset($matiere) ? 'Mettre à jour' : 'Ajouter' }}</button>
                    </form>
                </div>
                <div class="col-md-9">
                    <table class="table table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <td>Nom</td>
                                <td>Actions</td>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($matieres as $matiere)
                                <tr>
                                    <td>{{ $matiere->nom }}</td>
                                    <td class="d-flex justify-content-around">
                                        <form action="{{ route('matiere.index') }}" method="GET">
                                            <input type="hidden" name="edit_id" value="{{ $matiere->id }}">
                                            <button type="submit" value="Edit" class="btn btn-success"><i class="fa fa-edit"></i></button>
                                        </form>
                                        <form action="{{ route('matiere.destroy', $matiere->id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette matière ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger"><i class="fa fa-trash-alt"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    {{$matieres->links('pagination::bootstrap-5')}}
                </div>
            </div>
</body>
</html>
