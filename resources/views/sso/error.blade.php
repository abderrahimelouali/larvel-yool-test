<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Erreur Auth</title>
    <meta name="referrer" content="no-referrer">
    <style>
        body {
            font-family: sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #fff5f5;
            margin: 0;
        }

        .card {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border-top: 4px solid #f56565;
            text-align: center;
            max-width: 400px;
        }

        h1 {
            color: #c53030;
        }

        .message {
            margin-top: 1rem;
            color: #4a5568;
            line-height: 1.5;
        }

        .btn {
            display: inline-block;
            margin-top: 2rem;
            padding: 0.5rem 1rem;
            background: #c53030;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
    </style>
</head>

<body>
    <div class="card">
        <h1>Accès Refusé (403)</h1>
        <div class="message">{{ $message }}</div>
        <a href="{{ route('login') }}" class="btn">Retour à la connexion</a>
    </div>
</body>

</html>