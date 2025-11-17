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
    <form action="{{route('mat.store')}}" method="POST">
        @csrf
        <div>
            <label for="matiere">Matiere</label>
            <input type="text" name="nom">
        </div>
        <input type="submit" value="Ajouter">
    </form>
</body>
</html>
