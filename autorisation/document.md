# Documentation — Authentification & Autorisation (Laravel)

## 1. Zones principales du blog

| Zone / Page                | URL (exemple)               | Type d'accès souhaité              |
| -------------------------- | --------------------------- | ---------------------------------- |
| Accueil du blog            | /                           | Public (tout le monde)             |
| Liste des articles         | /articles                   | Public (tout le monde)             |
| Page d’un article          | /articles/{slug}            | Public (tout le monde)             |
| Dashboard d’administration | /admin                      | Réservé aux utilisateurs connectés |
| Création d’article         | /admin/articles/create      | Réservé à certains rôles           |
| Suppression d’article      | /admin/articles/{id}/delete | Réservé à certains rôles           |

---

## 2. Rôles du blog

| Rôle     | Description courte                                                    |
| -------- | --------------------------------------------------------------------- |
| Visiteur | Personne non connectée qui lit les articles publics.                  |
| Auteur   | Utilisateur connecté qui peut écrire des articles.                    |
| Admin    | Utilisateur connecté qui gère le blog (articles, utilisateurs, etc.). |

---

## 3. Tableau « Qui a le droit de faire quoi ? »

| Action / Rôle                    | Visiteur | Auteur | Admin |
| -------------------------------- | -------- | ------ | ----- |
| Lire les articles publics        | ✔️       | ✔️     | ✔️    |
| Accéder à /admin                 | ❌        | ✔️     | ✔️    |
| Créer un article                 | ❌        | ✔️     | ❌     |
| Modifier ses propres articles    | ❌        | ✔️     | ✔️    |
| Supprimer ses propres articles   | ❌        | ✔️     | ✔️    |
| Supprimer n’importe quel article | ❌        | ❌      | ✔️    |

---

## 4. Comment Laravel va gérer ça ?

* **Savoir qui est connecté** → Authentification → gérée par Laravel UI.
* **Empêcher les non connectés d’entrer dans /admin** → Middleware `auth`.
* **Différencier Auteur / Admin** → Champ `is_admin` dans la base, accessible via `Auth::user()`.
* **Autoriser ou interdire certaines actions** → Gestion fine par **Gates** et **Policies**.

En résumé :

* La connexion/déconnexion est assurée par l’authentification Laravel.
* La protection de l’espace /admin est gérée par le middleware `auth`.
* Les règles d’édition/suppression selon les rôles seront implémentées avec les Gates et Policies.

---

## 5. Synthèse

* **Authentification = "Qui es-tu ?"** (login, logout, utilisateur connecté)
* **Autorisation = "Qu’as-tu le droit de faire ?"**
* Les rôles Visiteur / Auteur / Admin définissent les règles du blog.
* Le tableau des droits est la base métier pour mettre en place la sécurité.
* Les prochaines étapes utiliseront : Laravel UI, middleware `auth`, Gates, Policies.

---
