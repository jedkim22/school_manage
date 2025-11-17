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
                        <!-- <span></span> -->
                        <h2>Classe de {{$classes->nom}}</h2>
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
            <div class="col-md-3" id="note-form">
                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif
                <h3>Affecter une note</h3>
                <form action="{{ route('notes.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="id_classe" value="{{ request('id_classe') }}" class="input">
                    <input type="hidden" name="id_matiere" value="{{ request('id_matiere') }}">
                    <input type="hidden" name="id_etudiant" id="etudiant-id">


                    <div class="inp">
                        <label>Nom:</label>
                        <!-- <input type="text"  id="formGroupExampleInput" placeholder=""> -->
                        <span class="form-control" id="etudiant-nom"></span></input>
                    </div>
                    <div class="inp">
                        <label>Prénom:</label>
                        <!-- <input type="text"  id="formGroupExampleInput2" placeholder=""> -->
                        <span class="form-control" id="etudiant-prenom"></span>
                    </div>
                    <div>
                        <label>Trimestre:</label>
                        <select name="trimestre" id="trimestre-select" class="form-select">
                            <option value="Trimestre I">Trimestre I</option>
                            <option value="Trimestre II">Trimestre II</option>
                            <option value="Trimestre III">Trimestre III</option>
                        </select>
                    </div>
                    <div>
                        <label>Note:</label>
                        <input type="number" step="0.01" name="note" id="note-input" class="form-control" id="formGroupExampleInput2" placeholder="">
                        <br>
                    </div>
                    <button type="submit" class="btn btn-success bt">Enregistrer la note</button>
                </form>
            </div>
            <div class="col-md-9">
                <!-- <h2>Classe de {{$classes->nom}}</h2> -->
                <!-- <h4>Matiere {{$matieres->nom}}</h4> -->
                <table class="table table-bordered">
                    <thead class="table-dark">
                        <tr>
                            <th>Nom</th>
                            <th>Trim I</th>
                            <th>Trim II</th>
                            <th>Trim III</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($etudiants as $etudiant)
                            <tr>
                                <td>{{ $etudiant->nom . " " . $etudiant->prenom }}</td>
                                @php
                                    // Chercher la note de l'étudiant
                                    $examenTrim1 = $examens->where('id_etudiant', $etudiant->id)->where('trimestre', 'Trimestre I') ->first();
                                    $examenTrim2 = $examens->where('id_etudiant', $etudiant->id)->where('trimestre', 'Trimestre II') ->first();
                                    $examenTrim3 = $examens->where('id_etudiant', $etudiant->id)->where('trimestre', 'Trimestre III') ->first();
                                @endphp
                                <td>
                                    @if ($examenTrim1 && $examenTrim1->trimestre == 'Trimestre I')
                                        {{ $examenTrim1->note }}
                                    @else
                                        N/A
                                    @endif
                                </td>
                                <td>
                                    @if ($examenTrim2 &&  $examenTrim2->trimestre == 'Trimestre II')
                                        {{ $examenTrim2->note }}
                                    @else
                                        N/A
                                    @endif
                                </td>
                                <td>
                                    @if ($examenTrim3 &&  $examenTrim3->trimestre == 'Trimestre III')
                                        {{ $examenTrim3->note }}
                                    @else
                                        N/A
                                    @endif
                                </td><td>
                                    <button type="button" class="select-student btn btn-success" data-id="{{ $etudiant->id }}" data-nom="{{ $etudiant->nom }}" data-prenom="{{ $etudiant->prenom }}">Sélectionner</button>
                                    <a href="{{ route('bulletin.show', ['id_etudiant' => $etudiant->id, 'id_classe' => $id_classe]) }}"><i class="btn btn-primary">Voir le bulletin</i></a>
                              </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <script>
        document.querySelectorAll('.select-student').forEach(button => {
            button.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const nom = this.getAttribute('data-nom');
                const prenom = this.getAttribute('data-prenom');

                // Remplir le formulaire avec les informations de l'étudiant
                document.getElementById('etudiant-id').value = id;
                document.getElementById('etudiant-nom').innerText = nom;
                document.getElementById('etudiant-prenom').innerText = prenom;

                // Afficher le formulaire
                document.getElementById('note-form').style.display = 'block';
            });
        });
    </script>
</body>
</html>
