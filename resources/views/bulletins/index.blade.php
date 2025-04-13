<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{asset('bootstrap/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('bootstrap/all.min.css') }}">
    <link rel="stylesheet" href="{{asset('css/style.css')}}">
    <title>Bulletin de l'Élève</title>
</head>
<body><style>
    @media print {
        body {
            -webkit-print-color-adjust: exact; /* Pour Chrome */
            print-color-adjust: exact; /* Pour Firefox */
        }
        .sidebar, .user--info, .header--wrapper {
            display: none; /* Masquer la barre latérale et l'en-tête lors de l'impression */
        }
        .main--content {
            margin: 0; /* Supprimer les marges */
        }
        button {
            display: none; /* Masquer le bouton d'impression */
        }
    }
</style>
    <div class="container-fluid">
        <div class="row">
            <nav class="sidebar">
                <div class="logo">
                    <img src="img/pdp.jpg" alt=""><span>Hidan Ram.</span>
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
                        <a href="{{route('exam.select_class')}}">
                            <i class="fas fa-question-circle tb"></i>
                            <span class="tb">Notes</span>
                        </a>
                    </li>
                </ul>
            </nav>

            <div class="main--content">
                <div class="header--wrapper">
                    <div class="header--title">
                        <span>Gestion</span>
                        <h2>Bulletin</h2>
                    </div>
                    <div class="user--info">
                        <div class="search--box">
                            <form action="{{route('etudiants.index')}}" method="GET" class="mb-3">
                                <input type="text" name="search" value="{{request('search')}}">
                                <button type="submit"><i class="fa-solid fa-search"></i></button>
                            </form>

                        </div>
                        <img src="img/pdp.jpg" alt="">
                    </div>
                </div>
            </div>
            <div class="tableau row">
                <div class="col-md-9">
                    <h1>Bulletin de l'Élève: {{ $examens->first()->etudiant_ao_aminy_model_examen->nom }}</h1>

                    <!-- Bouton d'impression -->
                    <button onclick="window.print()" class="btn btn-primary mb-3">Imprimer le Bulletin</button>

                    <table class="table">
                        <thead class="table-dark">
                            <tr>
                                <th>Matières</th>
                                <th>Coefficient</th>
                                <th>Notes Trimestre I</th>
                                <th>Notes Trimestre II</th>
                                <th>Notes Trimestre III</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($notes as $matiere => $noteTrimestres)
                                <tr>
                                    <td>{{ $matiere }}</td>
                                    <td>{{ $noteTrimestres['coefficient'] }}</td>
                                    <td>{{ $noteTrimestres['Trimestre I'] !== null ? number_format($noteTrimestres['Trimestre I'], 2) : 'N/A' }}</td>
                                    <td>{{ $noteTrimestres['Trimestre II'] !== null ? number_format($noteTrimestres['Trimestre II'], 2) : 'N/A' }}</td>
                                    <td>{{ $noteTrimestres['Trimestre III'] !== null ? number_format($noteTrimestres['Trimestre III'], 2) : 'N/A' }}</td>
                                </tr>
                            @endforeach
                            <tr class="table-info"> <!-- Ligne pour les moyennes -->
                                <td><strong>Moyenne</strong></td>
                                <td></td> <!-- Colonne vide pour le coefficient -->
                                <td><strong>{{ number_format($moyennesTrimestre['Trimestre I']['moyenne'], 2) }}</strong></td>
                                <td><strong>{{ number_format($moyennesTrimestre['Trimestre II']['moyenne'], 2) }}</strong></td>
                                <td><strong>{{ number_format($moyennesTrimestre['Trimestre III']['moyenne'], 2) }}</strong></td>
                            </tr>
                        </tbody>
                    </table>

                    <h3>Moyenne générale de l'élève : {{ number_format($moyenneGenerale, 2) }}</h3>
                    <h3>Rang : {{ $rang }} / {{ $totalEtudiant }}</h3>
                </div>
    </div>
</body>
</html>
