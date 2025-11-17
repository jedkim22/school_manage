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
                        <h2>Notes</h2>
                    </div>
                    <div class="user--info">
                        <div class="search--box">
                            <form action="{{route('etud.index')}}" method="GET" class="mb-3">
                                <input type="text" name="search" value="{{request('search')}}">
                                <button type="submit"><i class="fa-solid fa-search"></i></button>
                            </form>
                        </div>
                        <a href="{{route('matiere.index')}}"><i class="fa fa-sync"></i></a>
                        <img src="img/pdp.jpg" alt="">
                    </div>
                </div>
            </div>
            <div class="tableau row">
                <div class="col-md-4">
                    <form action="{{route('exam.store')}}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="id_etudiant">Étudiant</label>
                            <select name="id_etudiant" id="id_etudiant" class="form-control" required>
                                <option value="">Sélectionnez un étudiant</option>
                                @foreach($etudiants as $etudiant)
                                    <option value="{{ $etudiant->id }}" data-classe="{{ $etudiant->id_classe }}">{{ $etudiant->nom }} {{ $etudiant->prenom }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="id_matiere">Matière</label>
                            <select name="id_matiere" id="id_matiere" class="form-control" required>
                                <option value="">Sélectionnez une matière</option>
                                @foreach($matieres as $matiere)
                                    <option value="{{ $matiere->id }}"  {{(isset($idMatiere) && $idMatiere == $matiere->id) ? 'selected' : '' }} >{{ $matiere->nom }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="coef">Coefficient</label>
                            <input type="text" id="coef" class="form-control" readonly>
                        </div>
                        <div class="form-group">
                            <label for="trimestre">Trimestre</label>
                            <select name="trimestre" id="trimestre" class="form-control" required>
                                <option value="1">1er Trimestre</option>
                                <option value="2">2ème Trimestre</option>
                                <option value="3">3ème Trimestre</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="note">Note</label>
                            <div class="input-group">
                                <input type="number" name="note" id="note" class="form-control" step="0.01" required>
                                <span class="input-group-text">/20</span>
                            </div>
                        </div><br>
                        <button type="submit" class="btn btn-primary">Ajouter la Note</button>
                    </form>
                    <script>
                        document.getElementById('id_etudiant').addEventListener('change', updateCoefficient);
                        document.getElementById('id_matiere').addEventListener('change', updateCoefficient);

                        function updateCoefficient() {
                            const etudiantSelect = document.getElementById('id_etudiant');
                            const matiereSelect = document.getElementById('id_matiere');
                            const coefInput = document.getElementById('coef');

                            const etudiantId = etudiantSelect.value;
                            const matiereId = matiereSelect.value;

                            if (etudiantId && matiereId) {
                                const classeId = etudiantSelect.options[etudiantSelect.selectedIndex].dataset.classe;

                                fetch(`/coefficients/${classeId}/${matiereId}`)
                                    .then(response => response.json())
                                    .then(data => {
                                        coefInput.value = data.coef;
                                    })
                                    .catch(error => console.error('Error:', error));
                            } else {
                                coefInput.value = '';
                            }
                        }
                    </script>
                </div>

                <div class="col-md-8">
                    <table class="table table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <td>Nom</td>
                                <td>Prenom</td>
                                <td>Matiere</td>
                                <td>Trimestre</td>
                                <td>Note</td>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($examens as $examen)
                                <tr>
                                    <td>{{$examen->etudiant_ao_aminy_model_examen->nom}}</td>
                                    <td>{{$examen->etudiant_ao_aminy_model_examen->prenom}}</td>
                                    <td>{{$examen->matiere_ao_aminy_model_examen->nom}}</td>
                                    <td>{{$examen->trimestre}}</td>
                                    <td>{{$examen->note}}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    {{-- lien de la pagination --}}
                    {{ $examens->links('vendor.pagination.custom-pagination') }}
                </div>
                {{-- <h1>Index</h1>
                <a href="{{route('exam.create')}}">Create</a> --}}

            </div>
        </div>
    </div>
</body>
</html>
