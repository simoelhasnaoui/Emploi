# Application de gestion des emplois du temps

Application web **Laravel** pour le **Pôle Digital & Intelligence Artificielle** : planification des séances, gestion des filières, groupes, formateurs et salles, consultation par rôle (administrateur, formateur, stagiaire / public) et export PDF.

**Stack :** Laravel 12 · PHP 8.2 · MySQL (recommandé) ou SQLite (développement rapide) · Blade · Vite · DomPDF

---

## Contenu du dépôt Git

Le dépôt contient notamment :

| Élément | Emplacement |
|--------|-------------|
| **Migrations** | `database/migrations/` |
| **Seeders** | `database/seeders/` |
| **Configuration** | `config/`, `.env.example`, `vite.config.js`, `tailwind.config.js`, `phpunit.xml` |
| **Code applicatif** | `app/`, `routes/`, `resources/` |
| **Assets publics** | `public/` |

> Ne pas versionner le fichier **`.env`** (secrets et environnement local). Copier **`.env.example`** vers **`.env`** après clonage.

---


## 1. Étapes d’installation

1. **Cloner** le dépôt GitHub sur votre machine :
   ```bash
   git clone https://github.com/VOTRE_COMPTE/Emploi.git
   cd Emploi
   ```

2. **Installer les dépendances PHP** :
   ```bash
   composer install
   ```

3. **Créer l’environnement** : copier le fichier d’exemple et générer la clé d’application :
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```
   Sous Linux / macOS : `cp .env.example .env`

4. **Configurer la base de données** dans `.env` :
   - **MySQL (recommandé, conforme au cahier des charges)** : renseigner `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, puis créer la base vide dans MySQL.
   - **SQLite (rapide)** : laisser `DB_CONNECTION=sqlite`, créer un fichier vide `database/database.sqlite` (PowerShell : `New-Item database\database.sqlite -ItemType File`), puis exécuter les migrations (étape 5).

5. **Lancer les migrations et les seeders** (schéma + données de test) :
   ```bash
   php artisan migrate --seed
   ```

6. **Lier le stockage public** (avatars / fichiers publics si utilisés) :
   ```bash
   php artisan storage:link
   ```

7. **Installer les dépendances front et compiler les assets** :
   ```bash
   npm install
   npm run build
   ```
   En développement, vous pouvez utiliser à la place :
   ```bash
   npm run dev
   ```

8. **Démarrer le serveur de développement** :
   ```bash
   php artisan serve
   ```
   Ouvrir [http://127.0.0.1:8000](http://127.0.0.1:8000) dans le navigateur.

---

## 2. Commandes utiles (récapitulatif)

| Commande | Rôle |
|----------|------|
| `composer install` | Installe les paquets PHP |
| `php artisan migrate` | Applique les migrations |
| `php artisan migrate --seed` | Migrations + remplissage via seeders |
| `php artisan migrate:fresh --seed` | **Réinitialise** toute la base puis seed (données de test perdues) |
| `php artisan storage:link` | Lien symbolique `public/storage` → `storage/app/public` |
| `npm install` | Dépendances JavaScript |
| `npm run build` | Build production des assets Vite |
| `npm run dev` | Serveur Vite + rechargement à chaud |
| `php artisan serve` | Serveur HTTP local |


---

## 3. Accès aux comptes de test

Tous les mots de passe générés par les seeders sont identiques pour simplifier les tests locaux :

| Rôle | E-mail | Mot de passe | Remarque |
|------|--------|--------------|----------|
| **Administrateur** | `admin@dia.ma` | `password` | Accès complet : CRUD, planification, export PDF |
| **Formateur** | `a.barra.ma` | `password` | Exemple (Ayoub Barra) |
| **Stagiaire** (optionnel) | `imane.f@etud.dia.ma` | `password` | Consultation selon les règles de l’application |

**Connexion :** page `/login` (ou lien « Connexion » sur la page d’accueil publique).

> **Sécurité :** en production, changez tous les mots de passe, désactivez `APP_DEBUG`, et ne réutilisez pas ces comptes tels quels.

---

## Rôles fonctionnels (rappel)

- **Administrateur** : filières, groupes, formateurs, salles, séances, filtres planning, export.
- **Formateur** : consultation de son emploi du temps, filtres filière/groupe, profil — pas de modification des séances ni des référentiels.
- **Stagiaire / public** : consultation de l’emploi du temps par filière et groupe (page d’accueil publique).

---

## Licence

Projet pédagogique — cadre défini par l’établissement. Le framework **Laravel** reste soumis à sa [licence MIT](https://opensource.org/licenses/MIT).
