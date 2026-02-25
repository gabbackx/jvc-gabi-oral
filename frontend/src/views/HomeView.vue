<template>
  <div class="home">
    <aside class="sidebar">
      <NewPostForm @submit="handleNewPost" />
      <div class="card filter-card">
        <h3>Catégories</h3>
        <div class="categories">
          <button
            v-for="cat in allCategories"
            :key="cat"
            :class="['btn-ghost', 'cat-btn', { active: store.selectedCategory === cat }]"
            @click="store.setCategory(cat)"
          >
            {{ cat === 'all' ? 'Tout' : cat }}
          </button>
        </div>
      </div>
      <div class="card setup-card">
        <p>Première fois ? Charge les données de démo.</p>
        <button class="btn-primary" @click="seed" :disabled="seeding">
          {{ seeding ? 'Chargement...' : 'Charger la démo' }}
        </button>
      </div>
    </aside>

    <section class="feed">
      <div v-if="store.loading" class="spinner"></div>
      <div v-else-if="store.posts.length === 0" class="empty">
        <p>Aucun post pour l'instant.</p>
      </div>
      <TransitionGroup name="list" tag="div" class="posts-list">
        <PostCard
          v-for="post in store.posts"
          :key="post.id"
          :post="post"
          @vote="store.vote"
          @delete="store.removePost"
        />
      </TransitionGroup>
    </section>
  </div>
</template>

<script setup lang="ts">
import { onMounted, ref } from 'vue'
import { usePostStore } from '../stores/posts'
import PostCard from '../components/PostCard.vue'
import NewPostForm from '../components/NewPostForm.vue'
import { seedDatabase } from '../api/posts'

const store = usePostStore()
const seeding = ref(false)
const allCategories = ['all', 'RPG', 'FPS', 'Indie', 'Sport', 'Stratégie']

onMounted(() => store.fetchPosts())

async function handleNewPost(data: { title: string; content: string; author: string; category: string }) {
  await store.addPost(data)
}

async function seed() {
  seeding.value = true
  await seedDatabase()
  await store.fetchPosts()
  seeding.value = false
}
</script>

<style scoped>
.home {
  display: grid;
  grid-template-columns: 280px 1fr;
  gap: 1.5rem;
  align-items: start;
}

.sidebar { display: flex; flex-direction: column; gap: 1rem; position: sticky; top: 80px; }
.filter-card h3 { margin-bottom: 0.75rem; font-size: 0.9rem; }
.categories { display: flex; flex-direction: column; gap: 0.4rem; }
.cat-btn { text-align: left; }
.cat-btn.active { background: var(--accent); color: white; border-color: var(--accent); }
.setup-card { display: flex; flex-direction: column; gap: 0.75rem; }
.setup-card p { font-size: 0.8rem; color: var(--text-muted); }

.posts-list { display: flex; flex-direction: column; gap: 1rem; }
.empty { text-align: center; color: var(--text-muted); padding: 3rem; }

.list-enter-active, .list-leave-active { transition: all 0.3s ease; }
.list-enter-from { opacity: 0; transform: translateY(-12px); }
.list-leave-to { opacity: 0; transform: translateX(20px); }

@media (max-width: 700px) {
  .home { grid-template-columns: 1fr; }
  .sidebar { position: static; }
}
</style>
