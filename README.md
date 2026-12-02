://github.com/maram595/api-souk-agricole.git
cd api-souk-agricole

Installer les dépendances :

composer install

Configurer l'environnement :

copy .env.example .env
php artisan key:generate

Créer la base SQLite si nécessaire :

New-Item database/database.sqlite -ItemType File

Configurer DB_CONNECTION=sqlite dans .env, puis exécuter :

php artisan migrate --seed

Lancer le serveur :

php artisan serve

L'API est accessible à l'adresse :

http://127.0.0.1:8000/api

4. Fonctionnalités

Inscription et authentification des utilisateurs.

Authentification par jeton avec Laravel Sanctum.

Consultation des annonces disponibles.

Consultation des produits et de leurs annonces.

Création, modification et suppression des annonces.

Association de plusieurs régions à une annonce.

Protection des opérations privées.

Autorisation de modification et suppression réservée au propriétaire de l'annonce.

Validation des données avec des messages en français.

5. Endpoints API

Méthode

URL

Accès

Description

POST

/api/register

Public

Inscription

POST

/api/login

Public

Connexion

POST

/api/logout

Authentifié

Déconnexion

GET

/api/annonces

Public

Liste des annonces

GET

/api/annonces/{id}

Public

Détail d'une annonce

POST

/api/annonces

Authentifié

Créer une annonce

PUT/PATCH

/api/annonces/{id}

Propriétaire

Modifier une annonce

DELETE

/api/annonces/{id}

Propriétaire

Supprimer une annonce

GET

/api/produits

Public

Liste des produits

GET

/api/produits/{slug}

Public

Détail d'un produit

GET

/api/produits/{slug}/annonces

Public

Annonces d'un produit

6. Authentification

Après une connexion réussie, l'API retourne un token Sanctum.

Pour les routes protégées, ajouter l'en-tête HTTP :

Authorization: Bearer VOTRE_TOKEN
Accept: application/json

7. Exemple de création d'annonce

Envoyer une requête POST /api/annonces avec un token valide :

{
  "produit_id": 1,
  "titre": "Tomates fraîches",
  "description": "Tomates récoltées récemment.",
  "prix": 2.5,
  "quantite": 100,
  "unite": "kg",
  "date_recolte": "2026-12-02",
  "disponible": true,
  "regions": [1, 2]
}

8. Codes HTTP

200 : opération réussie.

201 : ressource créée.

401 : authentification nécessaire.

403 : accès interdit.

404 : ressource introuvable.

422 : données invalides.

9. Tests

Exécuter les tests :

php artisan test

Les tests couvrent notamment la structure JSON, le filtrage par produit, l'authentification, les autorisations, la validation et la création avec les régions associées.

10. Données de démonstration

Le seeder principal crée des utilisateurs, des produits, des régions et des annonces de démonstration.

php artisan db:seed

Remarque : les données sont générées par les factories. Les identifiants et contenus peuvent varier d'une exécution à l'autre.

11. Dépôt GitHub

https://github.com/maram595/api-souk-agricole