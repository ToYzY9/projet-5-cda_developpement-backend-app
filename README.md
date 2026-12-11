# API de gestion des congés et absences

API REST (back-end) pour gérer les demandes d'absence d'une entreprise : les salariés posent des demandes, les RH gèrent les types d'absence, chacun voit ce que son rôle l'autorise à voir.

**Technologies** : PHP 8.4+, Symfony 8.1, API Platform 5, Doctrine ORM, MySQL/MariaDB, authentification par jeton JWT.

---

## Sommaire

1. [Ce qu'il faut installer](#1-ce-quil-faut-installer)
2. [Installation pas à pas](#2-installation-pas-à-pas)
3. [Lancer l'application](#3-lancer-lapplication)
4. [Utiliser l'API](#4-utiliser-lapi)
5. [Les routes disponibles](#5-les-routes-disponibles)
6. [Règles métier](#6-règles-métier)
7. [Lancer les tests](#7-lancer-les-tests)
8. [Problèmes fréquents](#8-problèmes-fréquents)
9. [Structure du projet](#9-structure-du-projet)

---

## 1. Ce qu'il faut installer

| Outil | Version | Pourquoi |
|---|---|---|
| PHP | 8.4 ou plus | Langage du projet (extensions `ctype`, `iconv`, `pdo_mysql`, `openssl`) |
| Composer | 2.x | Installer les dépendances PHP |
| MySQL 8.4 ou MariaDB | | Base de données |
| Symfony CLI *(recommandé)* | | Lancer le serveur (`symfony serve`) |
| Docker *(optionnel)* | | Démarrer la base de données sans l'installer |

Vérifier que tout est présent :

```bash
php -v
composer -V
symfony -V   # optionnel
```

---

## 2. Installation pas à pas

### Étape 1 : récupérer le projet et installer les dépendances

```bash
git clone https://github.com/ToYzY9/projet-5-cda_developpement-backend-app.git
cd projet-5-cda_developpement-backend-app
composer install
```

### Étape 2 : préparer la base de données

**Option A, avec Docker (le plus simple)** : le projet fournit un `compose.yaml` avec MySQL 8.4.

```bash
docker compose up -d database
```

La base est alors accessible sur le port **3307** avec l'utilisateur `app` / mot de passe `app` / base `app`.

**Option B, avec un MySQL/MariaDB déjà installé** : créez simplement un utilisateur ayant le droit de créer une base (l'étape 4 crée la base elle-même).

### Étape 3 : créer le fichier `.env.local`

Ce fichier contient **vos réglages personnels** (il n'est jamais envoyé sur Git). Créez-le à la racine du projet :

```dotenv
# Base de données : adaptez utilisateur, mot de passe, port et nom de base.

# Avec Docker (option A) :
DATABASE_URL="mysql://app:app@127.0.0.1:3307/app?serverVersion=8.4&charset=utf8mb4"

# Avec MySQL/MariaDB local (option B), exemple :
# DATABASE_URL="mysql://root:MON_MOT_DE_PASSE@127.0.0.1:3306/absences_tp?serverVersion=8.4&charset=utf8mb4"

# Clés du jeton JWT (étape suivante). Choisissez votre propre phrase secrète.
JWT_SECRET_KEY=%kernel.project_dir%/config/jwt/private.pem
JWT_PUBLIC_KEY=%kernel.project_dir%/config/jwt/public.pem
JWT_PASSPHRASE=une_phrase_secrete_de_votre_choix
```

> Pour MariaDB, mettez `serverVersion=10.4.32-MariaDB` (ou votre version).

### Étape 4 : générer les clés JWT

Les clés servent à signer les jetons de connexion. Elles ne sont pas dans Git, il faut les créer :

```bash
php bin/console lexik:jwt:generate-keypair --overwrite
```

Deux fichiers apparaissent dans `config/jwt/` (`private.pem` et `public.pem`).

### Étape 5 : créer la base, les tables et les données de démo

```bash
php bin/console doctrine:database:create --if-not-exists
php bin/console doctrine:migrations:migrate --no-interaction
php bin/console doctrine:fixtures:load --no-interaction
```

- La 1ʳᵉ commande crée la base.
- La 2ᵉ crée les tables.
- La 3ᵉ ajoute des comptes et des données d'exemple (voir ci-dessous). **Attention : elle vide d'abord la base.**

---

## 3. Lancer l'application

```bash
symfony serve -d
```

L'API répond alors sur **http://127.0.0.1:8000**.

Sans Symfony CLI :

```bash
php -S 127.0.0.1:8000 -t public
```

Pour arrêter : `symfony server:stop`.

**Vérification rapide** : ouvrez http://127.0.0.1:8000/api/docs dans un navigateur. La documentation interactive (Swagger) doit s'afficher.

---

## 4. Utiliser l'API

### 4.1 Les comptes de démo

Créés par `doctrine:fixtures:load`. **Mot de passe de tous les comptes : `password`**

| Email | Rôle | Ce qu'il peut faire |
|---|---|---|
| `salarie1@test.fr` | Salarié | Poser des absences, voir les siennes |
| `salarie2@test.fr` | Salarié | Idem |
| `manager@test.fr` | Manager | Comme un salarié (manager des deux salariés) |
| `rh@test.fr` | RH | Gérer les types d'absence, voir toutes les absences |
| `admin@test.fr` | Admin | Gérer les types d'absence (ne peut pas poser d'absence) |

Hiérarchie des rôles : un Manager et un RH ont aussi tous les droits d'un Salarié.

### 4.2 Étape 1 : se connecter pour obtenir un jeton

```bash
curl -X POST http://127.0.0.1:8000/api/login_check \
  -H "Content-Type: application/json" \
  -d '{"email": "salarie1@test.fr", "password": "password"}'
```

Réponse :

```json
{ "token": "eyJ0eXAiOiJKV1QiLCJhbGciOi..." }
```

Le jeton est valable **1 heure** (puis il faut se reconnecter).

### 4.3 Étape 2 : utiliser le jeton

Ajoutez l'en-tête `Authorization: Bearer <votre_token>` à chaque requête :

```bash
curl http://127.0.0.1:8000/api/absences/me \
  -H "Accept: application/json" \
  -H "Authorization: Bearer VOTRE_TOKEN"
```

### 4.4 Exemple : poser une demande d'absence

```bash
curl -X POST http://127.0.0.1:8000/api/absences \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer VOTRE_TOKEN" \
  -d '{
        "absenceTypeId": 1,
        "startDate": "2027-06-07",
        "endDate": "2027-06-11",
        "comment": "Vacances"
      }'
```

Réponse `201 Created` :

```json
{
  "id": 4,
  "type": "Congés payés",
  "startDate": "2027-06-07",
  "endDate": "2027-06-11",
  "workingDays": 5,
  "status": "PENDING"
}
```

Le champ `comment` est facultatif. Les dates sont au format `AAAA-MM-JJ`.

### 4.5 Utiliser un outil graphique

- **Swagger intégré** : http://127.0.0.1:8000/api/docs. Cliquez sur *Authorize*, collez le jeton, puis testez chaque route avec *Try it out*.
- **VS Code (extension REST Client)** : le fichier [src/Requests/globals.request.rest](src/Requests/globals.request.rest) contient des requêtes prêtes à l'emploi (connexion, création d'absence, types d'absence...). Cliquez sur *Send Request* au-dessus de chaque requête.
- **Postman / Insomnia** : importez la même logique (POST de connexion, puis en-tête `Bearer`).

### 4.6 Codes de réponse à connaître

| Code | Signification |
|---|---|
| `200` / `201` / `204` | Succès (lecture / création / suppression) |
| `401` | Pas de jeton, jeton invalide ou expiré : reconnectez-vous |
| `403` | Connecté, mais votre rôle n'a pas le droit |
| `404` | Ressource introuvable |
| `409` | Conflit (ex. chevauchement avec une autre absence, type d'absence déjà utilisé) |
| `422` | Données invalides (ex. date de début dans le passé, champ manquant) |

---

## 5. Les routes disponibles

Toutes les routes commençant par `/api` attendent le jeton, sauf la connexion.

### Authentification

| Méthode | Route | Description | Accès |
|---|---|---|---|
| POST | `/api/login_check` | Obtenir un jeton JWT (`email` + `password`) | Public |

### Absences

| Méthode | Route | Description | Accès |
|---|---|---|---|
| POST | `/api/absences` | Créer une demande d'absence | Salarié, Manager, RH (pas Admin) |
| GET | `/api/absences/me` | Lister **mes** demandes | Utilisateur connecté |
| GET | `/api/absences/{id}` | Voir une demande | RH, ou propriétaire de la demande |

### Types d'absence (congés payés, RTT, maladie...)

Toutes ces routes sont réservées aux **RH et Admin**.

| Méthode | Route | Description |
|---|---|---|
| GET | `/api/absence_types` | Lister (filtre : `?isActive=true`) |
| GET | `/api/absence_types/{id}` | Voir un type |
| POST | `/api/absence_types` | Créer un type |
| PUT | `/api/absence_types/{id}` | Remplacer un type (tous les champs) |
| PATCH | `/api/absence_types/{id}` | Modifier partiellement (`Content-Type: application/merge-patch+json`) |
| DELETE | `/api/absence_types/{id}` | Supprimer (refusé avec `409` s'il est déjà utilisé : désactivez-le avec `isActive: false`) |

Exemple de corps pour créer un type :

```json
{
  "label": "Congé paternité",
  "description": "Congé paternité légal",
  "deductsBalance": false,
  "isActive": true
}
```

### Utilisateurs

| Méthode | Route | Description |
|---|---|---|
| GET | `/api/users` | Lister les utilisateurs |
| GET | `/api/users/{id}` | Voir un utilisateur |
| POST | `/api/users` | Créer un utilisateur |
| PUT / PATCH | `/api/users/{id}` | Modifier un utilisateur |
| DELETE | `/api/users/{id}` | Supprimer un utilisateur |

Exemple pour créer un utilisateur (le mot de passe est haché automatiquement) :

```json
{
  "email": "nouveau@test.fr",
  "plainPassword": "MotDePasse123@",
  "firstname": "Nina",
  "lastname": "Martin",
  "roles": ["ROLE_EMPLOYEE"],
  "manager": "/api/users/3"
}
```

Rôles possibles : `ROLE_EMPLOYEE`, `ROLE_MANAGER`, `ROLE_HR`, `ROLE_ADMIN`.

> **À noter** : pour l'instant, les routes `/api/users` ne sont pas encore restreintes par rôle dans le code (seule la connexion et les routes absences / types d'absence le sont). Pensez à les protéger avant toute mise en production.

---

## 6. Règles métier

Quand on crée une absence (`POST /api/absences`) :

1. Le type d'absence doit exister **et être actif**.
2. La date de début ne peut pas être dans le passé.
3. La date de fin doit être égale ou postérieure à la date de début.
4. La période doit contenir **au moins un jour ouvré** (lundi à vendredi). Le nombre de jours ouvrés est calculé automatiquement.
5. La période ne doit pas chevaucher une autre absence du même salarié.
6. La demande est créée avec le statut `PENDING` (en attente). Les statuts possibles sont `PENDING`, `APPROVED`, `REJECTED`.

> Pas encore géré : la vérification du solde de congés et la validation par le manager via l'API (les entités `Balance` et `Validation` existent déjà en base).

---

## 7. Lancer les tests

Il y a deux familles de tests :

| Type | Dossier | Base de données nécessaire ? |
|---|---|---|
| Unitaires | `tests/Unit` | Non |
| Fonctionnels (requêtes HTTP réelles) | `tests/Functional` | Oui (base de test) |

### Tests unitaires (rapides)

```bash
composer tests
# équivalent à : php bin/phpunit tests/Unit
```

### Tests fonctionnels

1. Dans `.env.test.local` (fichier personnel, non versionné), indiquez **votre** base de test :

   ```dotenv
   DATABASE_URL="mysql://app:app@127.0.0.1:3307/app?serverVersion=8.4&charset=utf8mb4"
   ```

   Le nom de la base sera suffixé automatiquement par `_test`.

2. Préparez la base de test, puis lancez :

   ```bash
   php bin/console doctrine:database:create --env=test --if-not-exists
   php bin/console doctrine:migrations:migrate --env=test --no-interaction
   php bin/console doctrine:fixtures:load --env=test --no-interaction
   php bin/phpunit tests/Functional
   ```

Pour tout lancer d'un coup : `php bin/phpunit`.

Le détail des scénarios de test est décrit dans [tests/plan_test.md](tests/plan_test.md) et [tests/tests_réalisés.md](tests/tests_réalisés.md).

> L'intégration continue (GitHub Actions) exécute automatiquement les tests unitaires à chaque push sur `dev` et à chaque pull request vers `main`.

---

## 8. Problèmes fréquents

| Symptôme | Cause probable | Solution |
|---|---|---|
| `Could not resolve host` / `Connection refused` à la création de la base | Le serveur MySQL n'est pas démarré | `docker compose up -d database` ou démarrez MySQL |
| `Access denied for user` | Mauvais identifiants dans `DATABASE_URL` | Corrigez `.env.local` |
| `Unable to create a signed JWT` / `Unable to load key` | Clés absentes ou mauvaise phrase secrète | Relancez `lexik:jwt:generate-keypair --overwrite` avec la `JWT_PASSPHRASE` de votre `.env.local` |
| `401 Expired JWT Token` | Jeton de plus d'une heure | Reconnectez-vous via `/api/login_check` |
| `401 JWT Token not found` | En-tête manquant | Ajoutez `Authorization: Bearer <token>` |
| `403 Access Denied` | Rôle insuffisant | Connectez-vous avec le bon compte (voir tableau 4.1) |
| Erreur après un changement de code ou de config | Cache périmé | `php bin/console cache:clear` |
| Autre erreur inexpliquée | | Consultez `var/log/dev.log` ou le profiler : http://127.0.0.1:8000/_profiler |

---

## 9. Structure du projet

```
src/
├── Controller/     Contrôleurs fins (création d'absence, sécurité)
├── Dto/            Objets de validation des requêtes (CreateAbsenceRequest)
├── Entity/         Tables : User, Absence, AbsenceType, Balance, Validation
├── Enum/           Rôles (Role) et statuts (AbsenceStatus)
├── Service/        Logique métier (AbsenceService, WorkingDaysCalculator)
├── State/          Providers/Processors API Platform
├── Security/       Authentificateur et voters
├── DataFixtures/   Données de démonstration
├── Repository/     Requêtes Doctrine
└── Requests/       Requêtes de test pour l'extension REST Client
config/             Configuration (sécurité, JWT, CORS, API Platform...)
migrations/         Évolutions du schéma de base de données
tests/              Tests unitaires et fonctionnels
compose.yaml        Base MySQL pour Docker
```

---

## Aide-mémoire des commandes

```bash
composer install                                      # installer les dépendances
docker compose up -d database                         # démarrer la base (Docker)
php bin/console lexik:jwt:generate-keypair --overwrite # créer les clés JWT
php bin/console doctrine:database:create --if-not-exists
php bin/console doctrine:migrations:migrate           # créer/mettre à jour les tables
php bin/console doctrine:fixtures:load                # charger les données de démo
symfony serve -d                                      # lancer le serveur
php bin/console debug:router                          # lister toutes les routes
php bin/phpunit                                       # lancer tous les tests
```
