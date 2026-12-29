<template>
  <div v-if="currentAudio">
    <!-- Audio player sans l'attribut 'controls' -->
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
      @erreur="message => erreur = message"
    />
    <audio v-else ref="audioPlayer" @loadedmetadata="changeVolume" @error="onAudioError" :src="currentAudio.src" @ended="onAudioEnded" @timeupdate="updateTime" @play="isPlaying = true" @pause="isPlaying = false" autoplay></audio>

    <p v-if="erreur" class="alert alert-danger">{{ erreur }}</p>

    <!-- Affichage de la durée totale et du temps actuel -->
    <div class="audio-info">
      <span>{{ formatTime(currentTime) }} / {{ formatTime(duration) }}</span>
    </div>

    <!-- Contrôles personnalisés -->
    <div class="audio-controls">
      <button @click="playPauseAudio">{{ isPlaying ? 'Pause' : 'Play' }}</button>
      <button @click="stopAudio">Stop</button>

      <!-- Contrôle de la position de lecture -->
      <div>
        <input type="range" min="0" :max="duration" v-model.number="currentTime" @input="seekAudio" />
        <div class="range-value">{{ formatTime(currentTime) }} / {{ formatTime(duration) }}</div>
      </div>
      
      <!-- Contrôle du volume -->
      <div>
        <input type="range" min="0" max="100" v-model.number="volume" @input="changeVolume" />
        <div class="range-value">{{ volume }}%</div>
      </div>
    </div>
  </div>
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
  emits: ['play-audio'],
  data() {
    return {
      isPlaying: false,
      erreur: '',
      volume: 100,
      currentTime: 0,
      duration: 0
    };
  },
  computed: {
    currentAudio() {
      return this.playlist[this.currentAudioIndex];
    },
    videoId() {
      return this.currentAudio ? youtubeId(this.currentAudio.src) : null;
    }
  },
  watch: {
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
    changeVolume() {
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
.audio-info {
  margin-bottom: 10px;
}

.audio-controls {
  display: flex;
  align-items: center;
  gap: 10px;
  flex-direction: column;
}

.audio-controls div {
  display: flex;
  flex-direction: column;
  align-items: center;
}

.audio-controls input[type="range"] {
  width: 200px;
}

.range-value {
  font-size: 14px;
  margin-top: 5px;
}
</style>