<template>
  <div ref="cadre" class="youtube"></div>
</template>

<script>
import { chargerYoutube } from '../youtube.js';

export default {
  props: {
    videoId: { type: String, required: true },
    volume: { type: Number, default: 100 }
  },
  emits: ['play', 'pause', 'ended', 'time', 'titre', 'erreur'],
  async mounted() {
    let YT;
    try {
      YT = await chargerYoutube();
    } catch {
      this.$emit('erreur', 'YouTube est inaccessible. Vérifiez votre connexion.');
      return;
    }
    // Le titre a pu être supprimé pendant le chargement
    if (!this.$refs.cadre) return;

    // YouTube remplace cet élément par sa vidéo
    const cible = document.createElement('div');
    this.$refs.cadre.appendChild(cible);
    this.lecteur = new YT.Player(cible, {
      width: '100%',
      height: '100%',
      videoId: this.videoId,
      playerVars: { autoplay: 1, playsinline: 1 },
      events: {
        onReady: () => {
          this.pret = true;
          this.changerVolume(this.volume);
          this.play();
          this.minuterie = setInterval(this.envoyerTemps, 250);
        },
        onStateChange: ({ data }) => {
          if (data === YT.PlayerState.PLAYING) {
            this.$emit('play');
            this.$emit('titre', this.lecteur.getVideoData().title);
          }
          if (data === YT.PlayerState.PAUSED) this.$emit('pause');
          if (data === YT.PlayerState.ENDED) this.$emit('ended');
        },
        onError: ({ data }) => {
          this.$emit('erreur', data === 101 || data === 150
            ? "L'auteur de cette vidéo interdit sa lecture en dehors de YouTube."
            : 'Cette vidéo YouTube ne peut pas être lue.');
        }
      }
    });
  },
  beforeUnmount() {
    clearInterval(this.minuterie);
    this.pret = false;
    if (this.lecteur) this.lecteur.destroy();
  },
  methods: {
    play() {
      if (this.pret) this.lecteur.playVideo();
    },
    pause() {
      if (this.pret) this.lecteur.pauseVideo();
    },
    allerA(secondes) {
      if (this.pret) this.lecteur.seekTo(secondes, true);
    },
    changerVolume(volume) {
      if (this.pret) this.lecteur.setVolume(volume);
    },
    envoyerTemps() {
      this.$emit('time', this.lecteur.getCurrentTime() || 0, this.lecteur.getDuration() || 0);
    }
  }
};
</script>

<style scoped>
.youtube { aspect-ratio: 16 / 9; min-height: 200px; width: 100%; border-radius: 12px; overflow: hidden; background: #000; }
.youtube :deep(iframe) { display: block; width: 100%; height: 100%; border: 0; }
</style>
