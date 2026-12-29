<template>
  <header>
    <router-link to="/" class="marque">Jukebox</router-link>
    <nav>
      <router-link to="/">Lecteur</router-link>
      <router-link to="/manage-playlists">Mes listes</router-link>
    </nav>
  </header>
</template>

<style scoped>
header {
  max-width: 1080px;
  margin: 0 auto;
  padding: 18px 20px 0;
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  justify-content: space-between;
  gap: 10px;
}
a { color: var(--texte); text-decoration: none; }
.marque { font: 600 1.35rem/1.2 var(--titre); color: transparent; background: var(--holo); background-clip: text; }
nav { display: flex; gap: 6px; }
nav a { padding: 8px 14px; border-radius: 999px; font-weight: 500; }
nav a:hover { background: var(--panneau); }
nav a.router-link-exact-active { background: var(--panneau); box-shadow: inset 0 0 0 1px var(--cyan), 0 0 20px -6px var(--cyan); }
</style>
