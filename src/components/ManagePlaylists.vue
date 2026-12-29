<template>
  <main class="page">
    <h1>Mes listes de lecture</h1>
    <!-- Formulaire pour créer une nouvelle playlist -->
    <form class="panneau" @submit.prevent="createPlaylist">
      <label for="nom">Nouvelle liste</label>
      <div class="ligne">
        <input id="nom" class="champ" v-model="newPlaylistName" placeholder="Son nom, par exemple Soirée" />
        <button class="bouton" type="submit">Créer</button>
      </div>
    </form>

    <!-- Liste des playlists -->
    <p v-if="playlists.length === 0" class="doux">Aucune liste pour le moment. Créez la première juste au-dessus.</p>
    <ul>
      <li v-for="(playlist, index) in playlists" :key="index" class="panneau">
        <div class="tete">
          <h2>{{ playlist.name }}</h2>
          <span v-if="index === selectedPlaylistIndex" class="badge">Sélectionnée</span>
        </div>
        <p class="doux">{{ playlist.tracks.length }} {{ playlist.tracks.length > 1 ? 'titres' : 'titre' }}</p>
        <div class="ligne actions">
          <button class="bouton" @click="selectPlaylist(index)">Ouvrir</button>
          <button
            v-if="index !== selectedPlaylistIndex"
            class="bouton discret"
            :aria-label="'Supprimer la liste ' + playlist.name"
            @click="deletePlaylist(index)"
          >Supprimer</button>
        </div>
      </li>
    </ul>
  </main>
</template>

<script>
export default {
  data() {
    return {
      playlists: JSON.parse(localStorage.getItem('playlists')) || [], // Liste des playlists
      newPlaylistName: '', // Nom de la nouvelle playlist à créer
      selectedPlaylistIndex: JSON.parse(localStorage.getItem('selectedPlaylistIndex')) || 0 // Index de la playlist sélectionnée
    };
  },
  methods: {
    // Créer une nouvelle playlist
    createPlaylist() {
      if (this.newPlaylistName.trim()) {
        this.playlists.push({ name: this.newPlaylistName.trim(), tracks: [] });
        this.newPlaylistName = '';
        this.savePlaylists();
      }
    },
    // Sélectionner une playlist et naviguer vers la page d'accueil
    selectPlaylist(index) {
      this.selectedPlaylistIndex = index;
      this.saveSelectedPlaylistIndex();
      this.$router.push('/');
    },
    // Supprimer une playlist
    deletePlaylist(index) {
      this.playlists.splice(index, 1);
      if (index === this.selectedPlaylistIndex) {
        this.selectedPlaylistIndex = 0;
      } else if (index < this.selectedPlaylistIndex) {
        // La liste sélectionnée a reculé d'une place
        this.selectedPlaylistIndex--;
      }
      this.savePlaylists();
      this.saveSelectedPlaylistIndex();
    },
    // Enregistrer les playlists dans le localStorage
    savePlaylists() {
      localStorage.setItem('playlists', JSON.stringify(this.playlists));
    },
    // Enregistrer l'index de la playlist sélectionnée dans le localStorage
    saveSelectedPlaylistIndex() {
      localStorage.setItem('selectedPlaylistIndex', JSON.stringify(this.selectedPlaylistIndex));
    }
  }
};
</script>

<style scoped>
form { margin: 24px 0; }
form label { display: block; margin-bottom: 8px; font-weight: 700; }
ul { display: grid; grid-template-columns: repeat(auto-fill, minmax(min(100%, 280px), 1fr)); gap: 18px; }
li { display: flex; flex-direction: column; border-top: 4px solid var(--cerise); }
.tete { display: flex; align-items: flex-start; justify-content: space-between; gap: 10px; }
h2 { min-width: 0; overflow-wrap: anywhere; }
.badge { flex: none; padding: 2px 10px; border-radius: 999px; font-size: .85rem; font-weight: 700; color: var(--encre); background: var(--creme); }
.actions { margin-top: auto; padding-top: 18px; }
</style>
