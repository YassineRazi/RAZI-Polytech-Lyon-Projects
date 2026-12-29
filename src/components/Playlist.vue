<template>
  <section>
    <p v-if="playlist.length === 0" class="vide doux">Cette liste est vide. Ajoutez un premier titre juste au-dessus.</p>
    <ul v-else>
      <!-- Chaque titre ressemble à une étiquette de juke-box -->
      <li v-for="(audio, index) in playlist" :key="index" :class="{ actif: index === currentAudioIndex }">
        <button
          class="lire"
          :aria-label="(joue(index) ? 'Mettre en pause ' : 'Lire ') + audio.name"
          @click="$emit('play-audio', index)"
        >
          <svg viewBox="0 0 24 24" aria-hidden="true">
            <path :d="joue(index) ? 'M7 5h4v14H7zM13 5h4v14h-4z' : 'M8 5v14l11-7z'" />
          </svg>
        </button>
        <span class="nom" :title="audio.name">{{ audio.name }}</span>
        <button class="supprimer" :aria-label="'Supprimer ' + audio.name" @click="$emit('remove-audio', index)">
          <svg viewBox="0 0 24 24" aria-hidden="true">
            <path d="M6.4 5 5 6.4 10.600 12 5 17.600 6.400 19 12 13.400 17.600 19 19 17.600 13.400 12 19 6.400 17.600 5 12 10.600z" />
          </svg>
        </button>
      </li>
    </ul>
  </section>
</template>

<script>
export default {
  emits: ['play-audio', 'remove-audio'],
  props: {
    // La playlist est passée en tant que prop depuis le composant parent
    playlist: {
      type: Array,
      required: true
    },
    currentAudioIndex: {
      type: Number,
      default: null
    },
    enLecture: {
      type: Boolean,
      default: false
    }
  },
  methods: {
    joue(index) {
      return this.enLecture && index === this.currentAudioIndex;
    }
  }
};
</script>

<style scoped>
ul { display: grid; gap: 10px; }
li {
  display: flex;
  align-items: center;
  gap: 14px;
  padding: 10px 12px;
  border-radius: 10px;
  color: var(--encre);
  background: linear-gradient(var(--cerise), var(--cerise)) 0 100% / 100% 4px no-repeat var(--creme);
  overflow: hidden;
}
li.actif { background-color: var(--ambre); }
.nom {
  flex: 1;
  min-width: 0;
  font-weight: 500;
  display: -webkit-box;
  -webkit-box-orient: vertical;
  -webkit-line-clamp: 2;
  overflow: hidden;
  overflow-wrap: anywhere;
}
.actif .nom { font-weight: 700; }
button { flex: none; display: grid; place-items: center; width: 44px; height: 44px; border-radius: 50%; }
button:focus-visible { outline-color: var(--encre); }
svg { width: 22px; height: 22px; fill: currentColor; }
.lire { color: var(--creme); background: var(--encre); }
.lire:hover { background: var(--cerise); }
.supprimer { color: var(--encre); background: transparent; }
.supprimer:hover { background: rgb(42 23 28 / .14); }
.vide { padding: 28px; text-align: center; border: 1px dashed var(--bord); border-radius: var(--rayon); }
</style>
