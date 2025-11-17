<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="{{ asset('bootstrap/bootstrap.min.css') }}">
    <style>
        body {
            background-color: #f8f9fa; /* Couleur de fond douce */
        }
        .login-container {
            max-width: 400px; /* Largeur maximale du conteneur */
            margin: 100px auto; /* Centrer verticalement et horizontalement */
            padding: 20px;
            background-color: #ffffff; /* Couleur de fond blanche pour le formulaire */
            border-radius: 8px; /* Coins arrondis */
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); /* Ombre légère */
        }
        h2 {
            text-align: center; /* Centrer le titre */
            margin-bottom: 20px; /* Espacement en bas du titre */
        }
    </style>
</head>
<body>
    <div class="container login-container">
        <h2>Login</h2>
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form method="POST" action="{{ route('auth.login') }}">
            @csrf
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Login</button> <!-- btn-block pour un bouton plein -->
        </form>
        <div class="mt-3 text-center">
            <p>Don't have an account? <a href="{{ route('auth.register') }}">Register here</a></p>
        </div>
    </div>
</body>
</html>
