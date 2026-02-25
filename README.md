# 🎮 JVCGabi

Forum de jeux vidéo Symfony PHP (API) + Vue.js 3 / TypeScript (frontend)

---

## Lancement

### Backend (Symfony) SQLite3 natif

```bash
cd backend
composer install
php -S localhost:8000 -t public
```

La base SQLite3 est créée automatiquement dans `var/data.db` au premier démarrage.

### Frontend

```bash
cd frontend
npm install
npm run dev
```

**http://localhost:3000**, cliquer sur **"Charger la démo"** pour ajouter une base fictive.

---

## API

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

## Code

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

