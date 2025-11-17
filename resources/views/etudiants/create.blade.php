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
    <form action="{{route('etud.store')}}" method="POST">
        @csrf
        @method('post')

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
            <input class="form-control" type="text" name="matricule">
        </div>
        <div class="col">
            <label for="nom">Nom</label>
            <input class="form-control" type="text" name="nom">
        </div>
        <div class="col">
            <label for="prenom">Prenom</label>
            <input class="form-control" type="text" name="prenom">
        </div>
        <div class="col">
            <label for="date_de_naissance">Date de naissance</label>
            <input class="form-control" type="date" name="date_de_naissance">
        </div>
        <div class="col">
            <label for="adresse">Adresse</label>
            <input class="form-control" type="text" name="adresse">
        </div>
        <div class="col">
            <label for="id_classe">Classe</label>
            <select name="id_classe" id="">
                @foreach ($classes as $classe)
                    <option value="{{$classe->id}}">
                        {{$classe->nom}}
                    </option>
                @endforeach
            </select>
        </div>
        <input type="submit" value="Ajouter">
    </form>
</body>
</html>
