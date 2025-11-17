<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{asset('bootstrap/bootstrap.min.css')}}">
    <title>Document</title>
</head>
<body>
<div class="container">
    <h1>Modifier la Classe</h1>

    <form action="{{ route('classe.update', $classe->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="nom" class="form-label">Nom de la Classe</label>
            <input type="text" class="form-control" id="nom" name="nom" value="{{ $classe->nom }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Mettre à jour</button>
        <a href="{{ route('classe.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
</body>
</html>