<template>
  <section class="panneau">
    <h2>Ajouter un titre</h2>
    <form class="ligne" @submit.prevent="addAudio">
      <label for="lien" class="cache">Lien audio ou YouTube</label>
      <input id="lien" class="champ" type="text" v-model="newAudioUrl" placeholder="Lien YouTube ou .mp3" />
      <button class="bouton" type="submit">Ajouter</button>
    </form>
    <!-- Sélection d'un fichier audio local -->
    <label class="fichier">
      <input type="file" class="cache" @change="uploadFile" accept="audio/*" />
      <span>Choisir un fichier sur mon ordinateur</span>
    </label>
  </section>
</template>

<script>
export default {
  emits: ['add-audio', 'upload-file'],
  data() {
    return {
      // Variable pour stocker l'URL du nouvel audio
      newAudioUrl: ''
    };
  },
  methods: {
    // Méthode appelée lors de l'ajout d'un audio via un lien
    addAudio() {
      // Émet un événement vers le parent avec l'URL de l'audio
      this.$emit('add-audio', this.newAudioUrl);
      // Réinitialise le champ de saisie après l'ajout
      this.newAudioUrl = '';
    },
    // Méthode appelée lors de la sélection d'un fichier local
    uploadFile(event) {
      // Récupère le fichier sélectionné par l'utilisateur
      const file = event.target.files[0];
      if (file) {
        // Génère une URL temporaire pour accéder au fichier
        const fileUrl = URL.createObjectURL(file);
        // Émet un événement vers le parent avec les informations du fichier
        this.$emit('upload-file', { name: file.name.replace(/\.\w+$/, ''), src: fileUrl, type: 'file' });
        // Permet de choisir à nouveau le même fichier
        event.target.value = '';
      }
    }
  }
};
</script>

<style scoped>
form { margin: 14px 0 12px; }
.fichier { cursor: pointer; }
.fichier span { color: var(--ambre); text-decoration: underline; text-underline-offset: 4px; }
.fichier:hover span { color: #ffc76b; }
.fichier input:focus-visible + span { outline: 3px solid var(--ambre); outline-offset: 4px; border-radius: 4px; }
</style>
