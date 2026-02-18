---
description: How to deploy the YOOL SSO platform on a new machine
---

# 🚀 Guide de Déploiement (Nouvelle Machine)

Après avoir cloné le projet, suivez ces étapes pour le rendre opérationnel sur Windows (XAMPP).

## 1. Préparation de l'Environnement

Si la nouvelle machine n'est pas configurée, assurez-vous d'utiliser le `php.ini` fourni à la racine.

- **Copie du PHP.ini** : Si vous utilisez XAMPP, remplacez le `php.ini` de `C:\xampp\php\php.ini` par celui à la racine du projet (ou assurez-vous que les extensions `pdo_mysql`, `curl`, `mbstring`, `openssl`, `gd`, `intl` sont activées).

## 2. Commandes d'Installation

Ouvrez un terminal dans le dossier du projet et exécutez les commandes suivantes :

```bash
# 1. Installer les dépendances PHP
composer install

# 2. Préparer le fichier d'environnement
copy .env.example .env

# 3. Générer la clé de l'application
php artisan key:generate

# 4. Configurer la base de données
# -> Ouvrez .env et configurez DB_DATABASE (yool_laravel), DB_USERNAME (root), DB_PASSWORD.
# -> Créez la base de données dans phpMyAdmin si elle n'existe pas.

# 5. Lancer les migrations
php artisan migrate --force

# 6. Lancer le serveur de développement
php artisan serve
```

## 3. Checklist Post-Installation

- [ ] Vérifiez que `JWT_SECRET` dans le `.env` correspond à la clé de la plateforme YOOL.
- [ ] Vérifiez que `SESSION_DRIVER=database` est bien défini dans le `.env`.
- [ ] Lancez le frontend si nécessaire : `npm install && npm run dev`.
