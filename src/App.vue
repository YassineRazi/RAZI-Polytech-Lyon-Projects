<template>
  <EnTete />
  <!-- Composant de Vue Router pour afficher les différentes vues -->
  <router-view></router-view>
</template>

<script>
import EnTete from './components/EnTete.vue';

export default {
  name: 'App', // Nom du composant racine
  components: { EnTete }
};
</script>
