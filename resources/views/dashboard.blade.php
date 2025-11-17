<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ asset('bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('bootstrap/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <title>Tableau de Bord</title>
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
                    <li class="active">
                        <a href="{{ route('dash.index') }}">
                            <i class="fa fa-compass tb"></i>
                            <span class="tb">Tableau de bord</span>
                        </a>
                    </li>
                    @if(Auth::user()->role === 'admin')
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
                    <li>
                        <a href="{{ route('enseignants.index') }}">
                            <i class="fas fa-chalkboard-teacher"></i>
                            <span>Enseignants</span>
                        </a>
                    </li>
                    @else
                    <li>
                        <a href="{{ route('exam.select_class') }}">
                            <i class="fas fa-question-circle"></i>
                            <span>Notes</span>
                        </a>
                    </li>
                    @endif
                </ul>
            </nav>

            <!-- Main Content -->
            <div class="main--content col-md-10">
                <div class="header--wrapper">
                    <div class="header--title">
                        <h2>Tableau de bord</h2>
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
                    <div class="card--wrapper">
                        <div class="payment--card card-1">
                            <div class="card--header">
                                <div class="ammount">
                                    <span class="amount--value">{{ $totalEtudiants }}</span><br><br>
                                    <span class="title">Nombre total des étudiants</span>
                                </div>
                                <i class="fas fa-user icon"></i>
                            </div>
                        </div>

                        @foreach ($etudiant_par_classe as $classe)
                            <div class="payment--card card-2">
                                <div class="card--header">
                                    <div class="ammount">
                                        <span class="amount--value">{{ $classe->etudiants_count }}</span><br><br>
                                        <span class="title">{{ $classe->nom }}</span>
                                    </div>
                                    <i class="fas fa-list icon dark-purple ico"></i>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Canvas for Chart -->
                <br>
                <div class="card--container">
                    <canvas id="etudiantsParClasse" width="982" height="280" style="border: 1px solid rgba(0, 0, 0, 0); display: block; box-sizing: border-box; height: 379px; width: 1010px;"></canvas>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/chart.umd.js') }}"></script>
    <script>
        const labels = @json($labels);
        const data = @json($data);

        const ctx = document.getElementById('etudiantsParClasse').getContext('2d');
        const etudiantsParClasseChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Nombre d\'étudiants',
                    data: data,
                    backgroundColor: ['rgba(75,62,54, 0.5)','rgba(218, 61, 39, 0.5)', 'rgba(31, 153, 31, 0.5)'],
                    borderColor: ['rgba(75,62,54, 1)','rgba(218, 61, 39, 1)', 'rgba(14, 51, 50, 1)'],
                    barThickness : 100,
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</body>
</html>
