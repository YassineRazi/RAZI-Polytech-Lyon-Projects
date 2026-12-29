<template>
  <main class="page">
    <h1>{{ selectedPlaylistName }}</h1>
    <p class="doux compte">{{ currentPlaylist.tracks.length }} {{ currentPlaylist.tracks.length > 1 ? 'titres' : 'titre' }}</p>

    <div class="grille">
      <AudioPlayer
        ref="lecteur"
        class="lecteur"
        :playlist="currentPlaylist.tracks"
        :currentAudioIndex="currentAudioIndex"
        v-model:repeatMode="repeatMode"
        @play-audio="playAudio"
        @lecture="enLecture = $event"
        @titre="renommer"
      />
      <div class="colonne">
        <AudioForm @add-audio="addAudio" @upload-file="uploadFile" />
        <Playlist
          :playlist="currentPlaylist.tracks"
          :currentAudioIndex="currentAudioIndex"
          :enLecture="enLecture"
          @play-audio="playAudio"
          @remove-audio="removeAudio"
        />
      </div>
    </div>
  </main>
</template>

<script>
import AudioForm from './AudioForm.vue';
import Playlist from './Playlist.vue';
import AudioPlayer from './AudioPlayer.vue';

export default {
  components: {
    AudioForm,
    Playlist,
    AudioPlayer
  },
  data() {
    return {
      playlists: JSON.parse(localStorage.getItem('playlists')) || [],
      selectedPlaylistIndex: JSON.parse(localStorage.getItem('selectedPlaylistIndex')) || 0,
      currentAudioIndex: null,
      enLecture: false,
      repeatMode: 'none' // Mode de répétition par défaut
    };
  },
  computed: {
    currentPlaylist() {
      return this.playlists[this.selectedPlaylistIndex] || { name: '', tracks: [] };
    },
    selectedPlaylistName() {
      return this.currentPlaylist.name;
    }
  },
  created() {
    this.loadPlaylist();
  },
  methods: {
    addAudio(lien) {
      const url = lien.trim();
      if (url && !this.currentPlaylist.tracks.find(audio => audio.src === url)) {
        const newAudio = { name: this.nomDepuisLien(url), src: url, type: 'url' };
        this.currentPlaylist.tracks.push(newAudio);
        this.savePlaylist();
      }
    },
    uploadFile(file) {
      this.currentPlaylist.tracks.push(file);
      this.savePlaylist();
    },
    // Intitulé déduit du lien : le nom du fichier, sinon le lien entier
    nomDepuisLien(url) {
      try {
        const fichier = decodeURIComponent(new URL(url).pathname.split('/').pop());
        return /\.\w{2,4}$/.test(fichier) ? fichier.replace(/\.\w+$/, '') : url;
      } catch {
        return url;
      }
    },
    // YouTube donne le vrai titre de la vidéo une fois chargée
    renommer(titre) {
      const audio = this.currentPlaylist.tracks[this.currentAudioIndex];
      if (audio && titre && audio.name === audio.src) {
        audio.name = titre;
        this.savePlaylist();
      }
    },
    playAudio(index) {
      if (index === this.currentAudioIndex) {
        // Titre déjà choisi : le bouton sert de lecture / pause
        this.$refs.lecteur.playPauseAudio();
        return;
      }
      this.currentAudioIndex = index;
    },
    removeAudio(index) {
      const wasPlaying = index === this.currentAudioIndex;
      this.currentPlaylist.tracks.splice(index, 1);
      if (wasPlaying) {
        this.currentAudioIndex = null;
      } else if (this.currentAudioIndex !== null && index < this.currentAudioIndex) {
        // Les titres suivants ont reculé d'une place
        this.currentAudioIndex--;
      }
      this.savePlaylist();
    },
    savePlaylist() {
      this.playlists[this.selectedPlaylistIndex] = this.currentPlaylist;
      localStorage.setItem('playlists', JSON.stringify(this.playlists));
    },
    loadPlaylist() {
      const savedPlaylists = localStorage.getItem('playlists');
      if (savedPlaylists) {
        this.playlists = JSON.parse(savedPlaylists);
      }
      if (this.playlists.length === 0) {
        // Premier lancement : on crée une liste pour pouvoir ajouter des titres
        this.playlists.push({ name: 'Ma liste', tracks: [] });
        this.selectedPlaylistIndex = 0;
      }
    }
  }
};
</script>

<style scoped>
.compte { margin: 4px 0 24px; }
.grille { display: grid; grid-template-columns: minmax(0, 380px) minmax(0, 1fr); gap: 24px; align-items: start; }
.lecteur { position: sticky; top: 20px; }
.colonne { display: grid; gap: 24px; min-width: 0; }
@media (max-width: 820px) {
  .grille { grid-template-columns: minmax(0, 1fr); }
  .lecteur { position: static; }
}
</style>
