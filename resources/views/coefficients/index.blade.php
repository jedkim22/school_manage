<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{asset('bootstrap/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('bootstrap/all.min.css') }}">
    <link rel="stylesheet" href="{{asset('css/style.css')}}">
    <title>Listes des Coefficients</title>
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
                        <li>
                            <a href="{{route('matiere.index')}}">
                                <i class="fas fa-chart-bar"></i>
                                <span>Matières</span>
                            </a>
                        </li>
                        <li class="active">
                            <a href="{{route('coef.index')}}">
                                <i class="fas fa-briefcase tb"></i>
                                <span class="tb">Coefficients</span>
                            </a>
                        </li><li>
                            <a href="{{route('exam.select_class')}}">
                                <i class="fas fa-question-circle"></i>
                                <span>Notes</span>
                            </a>
                        </li>
                    </ul>
        </nav>

            <div class="main--content">
                <div class="header--wrapper">
                    <div class="header--title">
                        <!-- <span>Gestion</span> -->
                        <h2>Coefficients</h2>
                    </div>
                    <div class="user--info">
                        <div class="search--box">
                            <form action="{{route('etudiants.index')}}" method="GET" class="mb-3">
                                <input type="text" name="search" value="{{request('search')}}">
                                <button type="submit"><i class="fa-solid fa-search"></i></button>
                            </form>
                        </div>
                        <a href="{{route('coef.index')}}"><i class="fa fa-sync"></i></a>
                        <form action="{{ route('auth.logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="fa fa-sign-out-alt"></button>
                        </form>
                        <img src="img/pdp.jpg" alt="">
                    </div>
                </div>
            </div>

            <div class="tableau row">
                <div class="col-md-4">

                    <form action="{{ route('coef.store') }}" method="POST">
                        @csrf
                        <label for="matiere" class="form-label">Matières</label>
                        <select name="id_matiere" class="form-select" id="matiere" required>
                            @foreach($matieres as $matiere)
                                <option value="{{ $matiere->id }}">{{ $matiere->nom }}</option>
                            @endforeach
                        </select>

                        <label for="classe" class="form-label">Classes</label>
                        <select name="id_classe" class="form-select" id="classe" required>
                            @foreach($classes as $classe)
                                <option value="{{ $classe->id }}">{{ $classe->nom }}</option>
                            @endforeach
                        </select>

                        <label for="coefficient" class="form-label">Coefficient</label>
                        <input type="number" name="coef" class="form-control" id="coefficient" placeholder="Entrez le coefficient" required>

                        <button type="submit" class="btn btn-primary mt-3">Ajouter</button>
                    </form>
                </div>

                <main class="col-md-8">
                    <a href="{{route('coef.create')}}">Create</a>
                    <table class="table table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <td>Matiere</td>
                                <td>Classe</td>
                                <td>Coefficient</td>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($coefficients as $coefficient)
                                <tr>
                                    <td>{{$coefficient->matiere_ao_aminy_model_coefficient->nom}}</td>
                                    <td>{{$coefficient->classe_ao_aminy_model_coefficient->nom}}</td>
                                    <td>{{$coefficient->coef}}</td>
                                </tr>
                            @endforeach
                        </tbody>
                </main>
            </div>
        </div>
    </table>
</body>
</html>
