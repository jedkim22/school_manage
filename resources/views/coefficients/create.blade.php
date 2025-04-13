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
    <h1>Create coef</h1>
    <form action="{{route('coef.store')}}" method="post">
        @csrf
        @method('post')
        <div>
            <label for="">Matiere</label>
            <select name="id_matiere" id="" class="form-control">
                @foreach ($matieres as $matiere)
                    <option value="{{$matiere->id}}">{{$matiere->nom}}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="">Classe</label>
            <select name="id_classe" id="" class="form-control">
                @foreach ($classes as $classe)
                    <option value="{{$classe->id}}">{{$classe->nom}}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="coef">Coefficient</label>
            <input type="text" name="coef" class="form-control">
        </div>
        <input type="submit" value="Ajouter">
    </form>
</body>
</html>
