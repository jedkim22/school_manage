<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{asset('bootstrap/bootstrap.min.css')}}">
    <title>Document</title>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <main class="col-md-10">
                <h1>create examens</h1>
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
                                <option value="{{ $matiere->id }}">{{ $matiere->nom }}</option>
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
                        <input type="number" name="note" id="note" class="form-control" step="0.01" required>
                    </div>

                    <button type="submit" class="btn btn-primary">Ajouter la Note</button>
                </form>

            </main>
        </div>
    </div>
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
</body>
</html>
