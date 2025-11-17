<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{asset('bootstrap/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('bootstrap/all.min.css') }}">
    <link rel="stylesheet" href="{{asset('css/style.css')}}">
    <title>Listes des étudiants</title>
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
                    <li class="active">
                        <a href="{{route('etudiants.index')}}">
                            <i class="fas fa-user tb"></i>
                            <span  class="tb">Etudiants</span>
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
                    <li>
                        <a href="{{route('coef.index')}}">
                            <i class="fas fa-briefcase"></i>
                            <span>Coefficientsssss</span>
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
                        <h2>Listes des étudiants</h2>
                    </div>
                    <div class="user--info">
                        <div class="search--box">
                            <form action="{{route('etudiants.index')}}" method="GET" class="mb-3">
                                <input type="text" name="search" value="{{request('search')}}">
                                <button type="submit"><i class="fa-solid fa-search"></i></button>
                            </form>
                        </div>
                        <a href="{{route('etudiants.index')}}"><i class="fa fa-sync"></i></a>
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
                <form action="{{ isset($etudiant) ? route('etudiants.update', $etudiant) : route('etudiants.store') }}" method="POST">
                    @csrf
                    @if (isset($etudiant))
                        @method('PUT')
                    @endif

                    @if ($errors->any())
                        <div>
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <div class="col">
                        <label for="matricule">Matricule</label>
                        <input class="form-control" type="text" name="matricule" value="{{ isset($etudiant) ? $etudiant->matricule : '' }}">
                    </div>
                    <div class="col">
                        <label for="nom">Nom</label>
                        <input class="form-control" type="text" name="nom" value="{{ isset($etudiant) ? $etudiant->nom : '' }}">
                    </div>
                    <div class="col">
                        <label for="prenom">Prenom</label>
                        <input class="form-control" type="text" name="prenom" value="{{ isset($etudiant) ? $etudiant->prenom : '' }}">
                    </div>
                    <div class="col">
                        <label for="date_de_naissance">Date de naissance</label>
                        <input class="form-control" type="date" name="date_de_naissance" value="{{ isset($etudiant) ? $etudiant->date_de_naissance : '' }}">
                    </div>
                    <div class="col">
                        <label for="adresse">Adresse</label>
                        <input class="form-control" type="text" name="adresse" value=" {{ isset($etudiant) ? $etudiant->adresse : '' }}">
                    </div>
                    <div class="col">
                        <label for="id_classe">Classe</label>
                        <select name="id_classe" class="form-control">
                            @foreach ($classes as $classe)
                                <option value="{{$classe->id}}" {{ isset($etudiant) && $etudiant->id_classe == $classe->id ? 'selected' : ''}}>
                                    {{$classe->nom}}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary ad"> {{ isset($etudiant) ? 'Mettre à jour' : 'Ajouter' }}</button>
                </form>
            </div>
            <div class="col-md-9">
                <table class="table table-bordered">
                    <thead class="table-dark">
                        <tr>
                            {{-- <td>ID</td> --}}
                            <td>Matricule</td>
                            <td>Nom</td>
                            <td>Prenom</td>
                            <td>Date de naissance</td>
                            <td>Adresse</td>
                            <td>Classe</td>
                            <td>Actions</td>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($etudiants as $etudiant)
                            <tr>
                                {{-- <td>{{$etudiant->id}}</td> --}}
                                <td>{{$etudiant->matricule}}</td>
                                <td>{{$etudiant->nom}}</td>
                                <td>{{$etudiant->prenom}}</td>
                                <td>{{$etudiant->date_de_naissance}}</td>
                                <td>{{$etudiant->adresse}}</td>
                                <td>{{$etudiant->classe->nom ?? 'N/A'}}</td>
                                <td class="d-flex justify-content-around">
                                    <form action="{{ route('etudiants.index') }}" method="GET">
                                        <input type="hidden" name="edit_id" value="{{ $etudiant->id }}">
                                        <button type="submit" value="Edit" class="btn btn-success"><i class="fa fa-edit"></i></button>
                                    </form>
                                    <form action="{{ route('etudiants.destroy', $etudiant->id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet étudiant ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger"><i class="fa fa-trash-alt"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                {{$etudiants->links('pagination::bootstrap-5')}}
            </div>
        </div>
    </div>
</body>
</html>
