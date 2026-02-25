<template>
  <div class="card form-card">
    <h3>Nouveau post</h3>
    <form @submit.prevent="submit">
      <div class="fields">
        <input v-model="form.title" placeholder="Titre du post" required />
        <div class="row">
          <input v-model="form.author" placeholder="Ton pseudo" required />
          <select v-model="form.category">
            <option v-for="c in categories" :key="c" :value="c">{{ c }}</option>
          </select>
        </div>
        <textarea v-model="form.content" placeholder="Contenu..." rows="4" required></textarea>
        <button type="submit" class="btn-primary" :disabled="loading">
          {{ loading ? 'Publication...' : 'Publier' }}
        </button>
      </div>
    </form>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'

const emit = defineEmits<{ submit: [data: { title: string; content: string; author: string; category: string }] }>()

const categories = ['RPG', 'FPS', 'Indie', 'Sport', 'Stratégie']
const loading = ref(false)

const form = ref({ title: '', content: '', author: '', category: 'RPG' })

async function submit() {
  loading.value = true
  emit('submit', { ...form.value })
  form.value = { title: '', content: '', author: '', category: 'RPG' }
  loading.value = false
}
</script>

<style scoped>
.form-card h3 { margin-bottom: 1rem; font-size: 1rem; }
.fields { display: flex; flex-direction: column; gap: 0.75rem; }
.row { display: flex; gap: 0.75rem; }
.row input { flex: 1; }
.row select { flex: 1; }
button[type="submit"] { align-self: flex-start; }
</style>
