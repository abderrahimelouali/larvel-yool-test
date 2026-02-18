<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Platform</title>
    <style>
        body {
            font-family: sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #ebf8ff;
            margin: 0;
        }

        .card {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
        }

        h1 {
            text-align: center;
            color: #2b6cb0;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            color: #4a5568;
        }

        input {
            width: 100%;
            padding: 0.5rem;
            border: 1px solid #cbd5e0;
            border-radius: 4px;
            box-sizing: border-box;
        }

        .btn {
            width: 100%;
            padding: 0.75rem;
            border: none;
            border-radius: 4px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-primary {
            background: #3182ce;
            color: white;
            margin-bottom: 1rem;
        }

        .btn-primary:hover {
            background: #2b6cb0;
        }

        .btn-sso {
            background: #48bb78;
            color: white;
            text-decoration: none;
            display: block;
            text-align: center;
        }

        .btn-sso:hover {
            background: #38a169;
        }

        .divider {
            text-align: center;
            margin: 1rem 0;
            color: #718096;
            position: relative;
        }

        .divider::before,
        .divider::after {
            content: "";
            position: absolute;
            top: 50%;
            width: 40%;
            height: 1px;
            background: #cbd5e0;
        }

        .divider::before {
            left: 0;
        }

        .divider::after {
            right: 0;
        }
    </style>
</head>

<body>
    <div class="card">
        <h1>Plateforme YOOL</h1>

        @if($errors->any())
            <div id="error-toast"
                style="background: #fff5f5; color: #c53030; padding: 12px; border-radius: 4px; margin-bottom: 20px; text-align: center; font-size: 0.9rem; border: 1px solid #feb2b2; animation: shake 0.5s;">
                {{ $errors->first() }}
            </div>
            <style>
                @keyframes shake {

                    0%,
                    100% {
                        transform: translateX(0);
                    }

                    25% {
                        transform: translateX(-5px);
                    }

                    75% {
                        transform: translateX(5px);
                    }
                }
            </style>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="etudiant@yool.fr" required>
            </div>
            <div class="form-group">
                <label>Mot de passe</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn-primary">Se connecter</button>
        </form>
        <div class="divider">OU</div>
        <a href="#" class="btn btn-sso"
            onclick="alert('En attente du jeton SSO depuis l\'Agent (Lien: /sso/verify?token=...)')">Connexion par
            Badge (SSO)</a>

        <div style="margin-top: 20px; font-size: 12px; color: #718096; text-align: center;">
            Mock Test URL: <code>/sso/verify?token=[JWT]</code>
        </div>
    </div>
</body>

</html>