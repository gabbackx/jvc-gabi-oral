<template>
  <div class="card post-card">
    <div class="vote-col">
      <button class="vote-btn" @click.stop="$emit('vote', post.id, 'up')">▲</button>
      <span class="votes">{{ post.votes }}</span>
      <button class="vote-btn down" @click.stop="$emit('vote', post.id, 'down')">▼</button>
    </div>
    <div class="content">
      <div class="meta">
        <span class="badge">{{ post.category }}</span>
        <span class="author">par {{ post.author }}</span>
        <span class="date">{{ formatDate(post.createdAt) }}</span>
      </div>
      <RouterLink :to="`/posts/${post.id}`">
        <h2 class="title">{{ post.title }}</h2>
      </RouterLink>
      <p class="excerpt">{{ post.content.slice(0, 150) }}{{ post.content.length > 150 ? '...' : '' }}</p>
      <div class="footer">
        <RouterLink :to="`/posts/${post.id}`" class="comments-link">
          {{ post.commentsCount }} commentaire{{ post.commentsCount !== 1 ? 's' : '' }}
        </RouterLink>
        <button class="btn-ghost delete-btn" @click.stop="$emit('delete', post.id)">🗑</button>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { Post } from '../types'
import { RouterLink } from 'vue-router'

defineProps<{ post: Post }>()
defineEmits<{
  vote: [id: number, direction: 'up' | 'down']
  delete: [id: number]
}>()

function formatDate(d: string): string {
  return new Date(d).toLocaleDateString('fr-FR', { day: 'numeric', month: 'short', year: 'numeric' })
}
</script>

<style scoped>
.post-card {
  display: flex;
  gap: 1rem;
  transition: border-color 0.15s;
}
.post-card:hover { border-color: var(--accent); }

.vote-col {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 0.25rem;
  min-width: 40px;
}
.vote-btn {
  background: transparent;
  color: var(--text-muted);
  padding: 0.2rem;
  font-size: 1rem;
  border-radius: 4px;
}
.vote-btn:hover { color: var(--accent-light); background: var(--surface2); }
.vote-btn.down:hover { color: var(--danger); }
.votes {
  font-weight: 700;
  font-size: 1rem;
  color: var(--accent-light);
}

.content { flex: 1; min-width: 0; }
.meta {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  margin-bottom: 0.5rem;
  flex-wrap: wrap;
}
.author, .date { font-size: 0.8rem; color: var(--text-muted); }
.title {
  font-size: 1.1rem;
  font-weight: 700;
  margin-bottom: 0.4rem;
  color: var(--text);
}
.title:hover { color: var(--accent-light); }
.excerpt { color: var(--text-muted); font-size: 0.875rem; line-height: 1.5; margin-bottom: 0.75rem; }
.footer { display: flex; align-items: center; justify-content: space-between; }
.comments-link { font-size: 0.8rem; color: var(--text-muted); }
.comments-link:hover { color: var(--accent-light); }
.delete-btn { padding: 0.3rem 0.5rem; font-size: 0.8rem; }
</style>
