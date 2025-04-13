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
    <form action="{{route('etud.update', ['etudiant' => $etudiant])}}" method="post">
        @csrf
        @method('put')
        <div class="col">
            <label for="matricule">Matricule</label>
            <input class="form-control" type="text" name="matricule" value="{{$etudiant->matricule}}"   >
        </div>
        <div class="col">
            <label for="nom">Nom</label>
            <input class="form-control" type="text" name="nom" value="{{$etudiant->nom}}">
        </div>
        <div class="col">
            <label for="prenom">Prenom</label>
            <input class="form-control" type="text" name="prenom" value="{{$etudiant->prenom}}">
        </div>
        <div class="col">
            <label for="date_de_naissance">Date de naissance</label>
            <input class="form-control" type="date" name="date_de_naissance" value="{{$etudiant->date_de_naissance}}">
        </div>
        <div class="col">
            <label for="adresse">Adresse</label>
            <input class="form-control" type="text" name="adresse" value="{{$etudiant->adresse}}">
        </div>
        <div class="col">
            <label for="id_classe">Classe</label>
            <select name="id_classe" id="id_classe">
                @foreach ($classes as $classe)
                    <option value="{{$classe->id}}"{{$etudiant->id_classe == $classe->id ? 'selected' : ''}}>
                        {{$classe->nom}}
                    </option>
                @endforeach
            </select>
        </div>
        <input type="submit" value="mettre à jour">
    </form>
</body>
</html>
