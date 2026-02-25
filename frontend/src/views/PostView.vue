<template>
  <div>
    <RouterLink to="/" class="back">← Retour</RouterLink>
    <div v-if="loading" class="spinner"></div>
    <div v-else-if="store.currentPost" class="post-detail">
      <div class="card main-post">
        <div class="meta">
          <span class="badge">{{ store.currentPost.category }}</span>
          <span class="author">par {{ store.currentPost.author }}</span>
          <span class="date">{{ formatDate(store.currentPost.createdAt) }}</span>
        </div>
        <h1>{{ store.currentPost.title }}</h1>
        <p class="content-text">{{ store.currentPost.content }}</p>
        <div class="vote-row">
          <button class="btn-ghost" @click="store.vote(store.currentPost!.id, 'up')">▲ Upvote</button>
          <span class="votes">{{ store.currentPost.votes }} points</span>
          <button class="btn-ghost" @click="store.vote(store.currentPost!.id, 'down')">▼ Downvote</button>
        </div>
      </div>

      <div class="comments-section">
        <h2>Commentaires ({{ store.currentPost.commentsCount }})</h2>
        <div class="card comment-form">
          <h3>Laisser un commentaire</h3>
          <input v-model="commentAuthor" placeholder="Ton pseudo" />
          <textarea v-model="commentContent" placeholder="Ton commentaire..." rows="3"></textarea>
          <button class="btn-primary" @click="submitComment" :disabled="!commentContent || !commentAuthor">
            Commenter
          </button>
        </div>
        <div class="comments-list">
          <div v-for="comment in store.currentPost.comments" :key="comment.id" class="card comment">
            <div class="comment-meta">
              <strong>{{ comment.author }}</strong>
              <span class="date">{{ formatDate(comment.createdAt) }}</span>
            </div>
            <p>{{ comment.content }}</p>
          </div>
          <div v-if="!store.currentPost.comments?.length" class="empty-comments">
            Aucun commentaire. Sois le premier !
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useRoute, RouterLink } from 'vue-router'
import { usePostStore } from '../stores/posts'

const route = useRoute()
const store = usePostStore()
const loading = ref(true)
const commentContent = ref('')
const commentAuthor = ref('')

onMounted(async () => {
  await store.fetchPost(Number(route.params.id))
  loading.value = false
})

async function submitComment() {
  if (!commentContent.value || !commentAuthor.value) return
  await store.addComment(store.currentPost!.id, commentContent.value, commentAuthor.value)
  commentContent.value = ''
}

function formatDate(d: string): string {
  return new Date(d).toLocaleDateString('fr-FR', { day: 'numeric', month: 'short', year: 'numeric' })
}
</script>

<style scoped>
.back {
  display: inline-block;
  margin-bottom: 1.5rem;
  color: var(--text-muted);
  font-size: 0.875rem;
}
.post-detail { display: flex; flex-direction: column; gap: 1.5rem; }
.main-post h1 { font-size: 1.6rem; margin: 0.75rem 0; }
.meta { display: flex; gap: 0.75rem; align-items: center; flex-wrap: wrap; margin-bottom: 0.25rem; }
.author, .date { font-size: 0.8rem; color: var(--text-muted); }
.content-text { line-height: 1.7; margin-bottom: 1.25rem; color: var(--text-muted); }
.vote-row { display: flex; align-items: center; gap: 1rem; }
.votes { font-weight: 700; color: var(--accent-light); }

.comments-section h2 { margin-bottom: 1rem; font-size: 1.1rem; }
.comment-form { display: flex; flex-direction: column; gap: 0.75rem; margin-bottom: 1rem; }
.comment-form h3 { font-size: 0.9rem; }
.comment-form button { align-self: flex-start; }
.comments-list { display: flex; flex-direction: column; gap: 0.75rem; }
.comment-meta { display: flex; gap: 1rem; align-items: center; margin-bottom: 0.4rem; }
.comment p { color: var(--text-muted); font-size: 0.9rem; }
.empty-comments { text-align: center; color: var(--text-muted); padding: 2rem; }
</style>
