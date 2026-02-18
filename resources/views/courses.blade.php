<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Cours - YOOL</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f4f8;
            margin: 0;
            padding: 0;
        }

        header {
            background-color: #2b6cb0;
            color: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .container {
            max-width: 1000px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        .card {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            margin-bottom: 1rem;
        }

        h1 {
            color: #2d3748;
        }

        .course-list {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .course-item {
            border: 1px solid #e2e8f0;
            padding: 1rem;
            border-radius: 6px;
        }

        .course-item h3 {
            margin-top: 0;
            color: #3182ce;
        }

        .badge {
            background: #48bb78;
            color: white;
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            font-size: 0.8rem;
        }
    </style>
</head>

<body>
    <header>
        <div>YOOL Platform</div>
        <div style="display: flex; align-items: center; gap: 15px;">
            <div>Étudiant ID: <strong>{{ $user->id }}</strong></div>
            <a href="{{ route('logout') }}"
                style="color: #feb2b2; text-decoration: none; font-size: 0.9rem; border: 1px solid #feb2b2; padding: 2px 8px; border-radius: 4px;">Déconnexion</a>
        </div>
    </header>

    <div class="container">
        <div class="card">
            <p class="subtitle">Bienvenue sur votre espace de formation YOOL</p>
            <div
                style="background: #f7fafc; padding: 15px; border-radius: 8px; margin-top: 20px; border-left: 4px solid #48bb78; text-align: left;">
                <p style="margin: 0; font-weight: bold; color: #2d3748;">{{ $user->name }}</p>
                <p style="margin: 0; font-size: 0.9rem; color: #718096;">{{ $user->email }}</p>
                <p style="margin: 5px 0 0 0; font-size: 0.8rem; color: #a0aec0;">ID Étudiant:
                    <strong>{{ $user->id }}</strong>
                </p>
            </div>
        </div>

        <div class="course-list">
            <div class="card course-item">
                <span class="badge">En cours</span>
                <h3>Introduction au JWT</h3>
                <p>Apprenez les bases de la sécurisation des APIs avec JSON Web Tokens.</p>
            </div>
            <div class="card course-item">
                <span class="badge">Nouveau</span>
                <h3>Sécurité Web Avancée</h3>
                <p>Maîtrisez l'authentification Single Sign-On et OAuth2.</p>
            </div>
        </div>
    </div>
    <script>
        /**
         * Fonction globale appelée par l'hôte (Electron)
         * lorsque le Station Server reçoit un signal de déconnexion.
         */
        window.forceLogout = function () {
            console.log("🛡️ Commande de déconnexion reçue de l'hôte.");
            window.location.reload();
        };

        console.log("🛡️ En attente d'un signal de l'hôte (forceLogout)...");
    </script>
</body>

</html>