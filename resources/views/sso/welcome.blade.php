<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenue</title>
    <style>
        body {
            font-family: sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f4f7f6;
            margin: 0;
        }

        .card {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        h1 {
            color: #2d3748;
        }

        .student-id {
            font-size: 1.5rem;
            font-weight: bold;
            color: #4a5568;
            margin-top: 1rem;
        }
    </style>
</head>

<body>
    <div class="card">
        <h1>Bienvenue sur la plateforme YOOL</h1>
        <p>Connexion SSO réussie.</p>
        <div class="student-id">Bienvenue Étudiant ID : {{ $studentId }}</div>
    </div>
</body>

</html>