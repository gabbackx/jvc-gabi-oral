<template>
  <div>
    <header class="navbar">
      <div class="navbar-inner">
        <RouterLink to="/" class="logo">🎮 JVCGabi</RouterLink>
        <nav class="nav-links">
          <RouterLink to="/">Accueil</RouterLink>
        </nav>
      </div>
    </header>
    <main class="container">
      <RouterView />
    </main>
  </div>
</template>

<script setup lang="ts">
import { RouterLink, RouterView } from 'vue-router'
</script>

<style scoped>
.navbar {
  background: var(--surface);
  border-bottom: 1px solid var(--border);
  padding: 0 1rem;
  position: sticky;
  top: 0;
  z-index: 100;
}
.navbar-inner {
  max-width: 900px;
  margin: 0 auto;
  display: flex;
  align-items: center;
  height: 56px;
  gap: 2rem;
}
.logo {
  font-size: 1.25rem;
  font-weight: 800;
  color: var(--accent-light);
}
.nav-links { display: flex; gap: 1rem; }
.nav-links a { color: var(--text-muted); font-weight: 500; }
.nav-links a:hover { color: var(--text); }
.container {
  max-width: 900px;
  margin: 0 auto;
  padding: 2rem 1rem;
}
</style>
