# 🎮 GameForum

Forum de jeux vidéo — Symfony PHP (API) + Vue.js 3 / TypeScript (frontend)

---

## 🚀 Lancement

### Backend (Symfony) — SQLite3 natif, aucune config DB nécessaire

```bash
cd backend
composer install
php -S localhost:8000 -t public
```

C'est tout. La base SQLite3 est créée automatiquement dans `var/data.db` au premier démarrage.

### Frontend — dans un autre terminal

```bash
cd frontend
npm install
npm run dev
```

Ouvre **http://localhost:3000**, puis clique sur **"🚀 Charger la démo"** pour peupler la base.

---

## ⚙️ Pourquoi SQLite3 et pas Doctrine/PDO ?

Le projet utilise l'extension `SQLite3` native de PHP (toujours disponible) plutôt que PDO ou Doctrine, pour éviter toute dépendance d'extension à configurer. Le service `App\Service\Database` crée et gère les tables automatiquement.

---

## 🐳 Option Docker

```bash
docker-compose up --build
```

---

## 🌐 Endpoints API

| Méthode | URL | Description |
|---------|-----|-------------|
| GET | `/api/posts` | Liste des posts |
| GET | `/api/posts?category=RPG` | Filtrer par catégorie |
| POST | `/api/posts` | Créer un post |
| GET | `/api/posts/{id}` | Détail + commentaires |
| DELETE | `/api/posts/{id}` | Supprimer |
| POST | `/api/posts/{id}/vote` | Voter (up/down) |
| POST | `/api/posts/{id}/comments` | Ajouter un commentaire |
| POST | `/api/setup` | Charger les données de démo |

---

## 📦 Stack

| Couche | Techno |
|--------|--------|
| Backend | Symfony 6.4 (PHP 8.x) |
| BDD | SQLite3 natif PHP |
| API | JSON REST |
| Frontend | Vue.js 3 + TypeScript |
| State | Pinia |
| Routing | Vue Router |
| HTTP | Axios |
| Build | Vite |

---

## 🗂 Structure

```
gameforum/
├── backend/
│   ├── src/
│   │   ├── Controller/      # PostController, CommentController, SetupController
│   │   ├── Service/         # Database.php (SQLite3)
│   │   └── EventListener/   # CorsListener.php
│   └── public/index.php
├── frontend/
│   └── src/
│       ├── views/           # HomeView, PostView
│       ├── components/      # PostCard, NewPostForm
│       ├── stores/          # Pinia (posts.ts)
│       ├── api/             # Axios (posts.ts)
│       ├── types/           # Interfaces TypeScript
│       └── router/          # Vue Router
└── docker-compose.yml
```
