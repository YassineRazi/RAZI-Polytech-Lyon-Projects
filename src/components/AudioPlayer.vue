<template>
  <section class="panneau" aria-label="Lecteur">
    <template v-if="currentAudio">
      <YoutubePlayer
        v-if="videoId"
        ref="youtubePlayer"
        :key="currentAudio.src"
        :videoId="videoId"
        :volume="volume"
        @play="isPlaying = true"
        @pause="isPlaying = false"
        @ended="onAudioEnded"
        @time="(temps, duree) => { currentTime = temps; duration = duree; }"
        @titre="$emit('titre', $event)"
        @erreur="message => erreur = message"
      />
      <audio v-else ref="audioPlayer" @loadedmetadata="changeVolume" @error="onAudioError" :src="currentAudio.src" @ended="onAudioEnded" @timeupdate="updateTime" @play="isPlaying = true" @pause="isPlaying = false" autoplay></audio>
    </template>

    <!-- Disque holographique, qui tourne pendant la lecture (YouTube montre sa vidéo à la place) -->
    <div v-if="!videoId" class="disque" :class="{ tourne: isPlaying }" aria-hidden="true"></div>

    <p class="titre">{{ currentAudio ? currentAudio.name : 'Choisissez un titre' }}</p>
    <p v-if="erreur" class="erreur" role="alert">{{ erreur }}</p>

    <!-- Position de lecture -->
    <input type="range" aria-label="Position" min="0" :max="duration" step="any" :disabled="!currentAudio" v-model.number="currentTime" @input="seekAudio" />
    <div class="temps doux">
      <span>{{ formatTime(currentTime) }}</span>
      <span>{{ formatTime(duration) }}</span>
    </div>

    <div class="commandes">
      <button aria-label="Titre précédent" :disabled="!plusieurs" @click="changerTitre(-1)">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6h2.500v12H6zM19 6v12l-9-6z" /></svg>
      </button>
      <button class="principal" :aria-label="isPlaying ? 'Pause' : 'Lire'" :disabled="!currentAudio" @click="playPauseAudio">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path :d="isPlaying ? 'M7 5h4v14H7zM13 5h4v14h-4z' : 'M8 5v14l11-7z'" /></svg>
      </button>
      <button aria-label="Stop" :disabled="!currentAudio" @click="stopAudio">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6.500 6.500h11v11h-11z" /></svg>
      </button>
      <button aria-label="Titre suivant" :disabled="!plusieurs" @click="changerTitre(1)">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15.500 6H18v12h-2.500zM5 6v12l9-6z" /></svg>
      </button>
    </div>

    <label class="volume">
      <span>Volume</span>
      <input type="range" min="0" max="100" v-model.number="volume" @input="changeVolume" />
      <span class="valeur">{{ volume }}%</span>
    </label>

    <!-- Mode de répétition -->
    <fieldset>
      <legend>Répéter</legend>
      <label v-for="mode in modes" :key="mode.valeur">
        <input type="radio" name="repetition" class="cache" :value="mode.valeur" :checked="repeatMode === mode.valeur" @change="$emit('update:repeatMode', mode.valeur)" />
        <span>{{ mode.nom }}</span>
      </label>
    </fieldset>
  </section>
</template>

<script>
import YoutubePlayer from './YoutubePlayer.vue';
import { youtubeId } from '../youtube.js';

export default {
  components: { YoutubePlayer },
  props: {
    playlist: {
      type: Array,
      required: true
    },
    // null quand aucun titre n'est sélectionné
    currentAudioIndex: {
      type: Number,
      default: null
    },
    repeatMode: {
      type: String,
      default: 'none'
    }
  },
  emits: ['play-audio', 'update:repeatMode', 'lecture', 'titre'],
  data() {
    return {
      isPlaying: false,
      erreur: '',
      modes: [
        { valeur: 'none', nom: 'Non' },
        { valeur: 'track', nom: 'Le titre' },
        { valeur: 'list', nom: 'La liste' }
      ],
      volume: 100,
      currentTime: 0,
      duration: 0
    };
  },
  computed: {
    currentAudio() {
      return this.playlist[this.currentAudioIndex];
    },
    plusieurs() {
      return this.currentAudio !== undefined && this.playlist.length > 1;
    },
    videoId() {
      return this.currentAudio ? youtubeId(this.currentAudio.src) : null;
    }
  },
  watch: {
    isPlaying(valeur) {
      this.$emit('lecture', valeur);
    },
    // Nouveau titre : on repart de zéro
    'currentAudio.src'() {
      this.erreur = '';
      this.isPlaying = false;
      this.currentTime = 0;
      this.duration = 0;
    }
  },
  methods: {
    // Le lecteur affiché : celui de YouTube ou la balise audio
    lecteur() {
      return this.videoId ? this.$refs.youtubePlayer : this.$refs.audioPlayer;
    },
    lire() {
      const lecture = this.lecteur().play();
      // Un lien illisible est déjà signalé par onAudioError
      if (lecture) lecture.catch(() => {});
    },
    allerA(secondes) {
      if (this.videoId) {
        this.lecteur().allerA(secondes);
      } else {
        this.lecteur().currentTime = secondes;
      }
    },
    playPauseAudio() {
      if (this.isPlaying) {
        this.lecteur().pause();
      } else {
        this.lire();
      }
      // isPlaying est mis à jour par les événements play et pause du lecteur
    },
    stopAudio() {
      this.lecteur().pause();
      this.allerA(0);
    },
    onAudioError() {
      this.isPlaying = false;
      this.erreur = "Ce lien n'est pas lisible. Utilisez un lien direct vers un fichier audio (.mp3) ou un lien YouTube.";
    },
    updateTime() {
      const audio = this.$refs.audioPlayer;
      // Le titre vient d'être supprimé : le lecteur n'existe plus
      if (!audio) return;
      this.currentTime = audio.currentTime;
      // La durée vaut NaN tant que le fichier n'est pas chargé
      this.duration = Number.isFinite(audio.duration) ? audio.duration : 0;
    },
    seekAudio() {
      this.allerA(this.currentTime);
    },
    // Titre précédent (-1) ou suivant (1), en boucle
    changerTitre(pas) {
      const n = this.playlist.length;
      this.$emit('play-audio', (this.currentAudioIndex + pas + n) % n);
    },
    changeVolume() {
      if (!this.lecteur()) return; // aucun titre choisi
      if (this.videoId) {
        this.lecteur().changerVolume(this.volume);
      } else {
        this.lecteur().volume = this.volume / 100;
      }
    },
    formatTime(seconds) {
      const minutes = Math.floor(seconds / 60);
      const remainingSeconds = Math.floor(seconds % 60);
      return `${minutes}:${remainingSeconds < 10 ? '0' + remainingSeconds : remainingSeconds}`;
    },
    onAudioEnded() {
      const nextIndex = (this.currentAudioIndex + 1) % this.playlist.length;
      if (this.repeatMode === 'track' || (this.repeatMode === 'list' && nextIndex === this.currentAudioIndex)) {
        // Répéter le même titre (ou une liste d'un seul titre)
        this.allerA(0);
        this.lire();
      } else if (this.repeatMode === 'list') {
        // Passer au titre suivant ou répéter la liste
        this.$emit('play-audio', nextIndex);
      } else {
        // Aucun mode de répétition
        this.isPlaying = false;
      }
    }
  }
};
</script>

<style scoped>
.disque {
  width: min(100%, 260px);
  aspect-ratio: 1;
  margin: 6px auto 0;
  border-radius: 50%;
  background:
    radial-gradient(circle, var(--fond) 0 9%, #ffffff66 9.5% 10%, #2b2350 10.5% 17%, #ffffff80 17.5% 18%, transparent 18.5% 97%, #ffffff80 98%),
    repeating-radial-gradient(circle, #ffffff12 0 1px, transparent 1px 4px),
    conic-gradient(#ff5cad, #ffd28a, #7dffcf, #63f1ff, #8a7dff, #ff5cad, #63f1ff, #d6ff9e, #ff9ac9, #8a7dff, #63f1ff, #ff5cad);
  box-shadow: 0 0 60px -8px #8a6bffb0;
  animation: tourner 5s linear infinite paused;
}
.tourne { animation-play-state: running; }
@keyframes tourner { to { transform: rotate(1turn); } }

.titre { margin: 26px 0 14px; font: 600 1.02rem/1.45 var(--titre); text-align: center; overflow-wrap: anywhere; }
.erreur { margin-bottom: 14px; padding: 10px 14px; border-radius: 10px; color: #fff; background: #a3212a; }
.temps { display: flex; justify-content: space-between; font-size: .9rem; font-variant-numeric: tabular-nums; }

.commandes { display: flex; justify-content: center; align-items: center; gap: 12px; margin: 16px 0 20px; }
.commandes button { display: grid; place-items: center; width: 46px; height: 46px; border-radius: 50%; background: var(--bord); }
.commandes button:hover:not(:disabled) { background: #4c3e85; }
.commandes .principal { width: 66px; height: 66px; color: var(--encre); background: var(--holo); box-shadow: 0 0 30px -6px var(--rose); }
.commandes .principal:hover:not(:disabled) { background: var(--holo); filter: brightness(1.18); }
svg { width: 24px; height: 24px; fill: currentColor; }
.principal svg { width: 34px; height: 34px; }

.volume { display: flex; align-items: center; gap: 12px; }
.valeur { min-width: 3.2em; text-align: right; font-variant-numeric: tabular-nums; }

fieldset { display: flex; align-items: center; gap: 4px; margin: 18px 0 0; padding: 0; border: 0; }
legend { float: left; margin-right: 14px; padding: 0; }
fieldset span { display: block; padding: 7px 13px; border-radius: 999px; white-space: nowrap; cursor: pointer; }
fieldset span:hover { background: var(--bord); }
fieldset input:checked + span { color: var(--encre); background: var(--cyan); font-weight: 700; }
fieldset input:focus-visible + span { outline: 3px solid var(--cyan); outline-offset: 2px; }
</style>
