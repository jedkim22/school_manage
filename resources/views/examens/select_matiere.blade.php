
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
                        <!-- <img src="img/pdp.jpg" alt=""><span>School Management</span> -->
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
                        <li>
                            <a href="{{route('coef.index')}}">
                                <i class="fas fa-briefcase"></i>
                                <span>Coefficients</span>
                            </a>
                        </li>
                        <li class="active">
                            <a href="{{route('exam.index')}}">
                                <i class="fas fa-question-circle tb"></i>
                                <span class="tb">Notes</span>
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
                        <form action="{{ route('auth.logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="fa fa-sign-out-alt"></button>
                        </form>
                        <img src="img/pdp.jpg" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="tableau row">
        <div class="col-md-12">
            <h4>Sélectionner une Matière</h4>
        <div class="row">
            @foreach($matieres as $matiere)
                <div class="col-md-4 ">
                    <a href="{{ route('exam.create', ['id_classe' => $id_classe, 'id_matiere' => $matiere->id]) }}" class="btn btn-primary btn-block space mb-4">
                        {{ $matiere->nom }}
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>
