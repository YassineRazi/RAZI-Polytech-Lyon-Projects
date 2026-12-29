import { createApp } from 'vue'; // Importation de la fonction pour créer une application Vue
import App from './App.vue'; // Importation du composant racine App
import './style.css'; // Styles communs à toutes les pages
import router from './router'; // Importation de la configuration du routeur Vue

// Les fichiers importés ont une URL temporaire, invalide après un rechargement :
// on les retire des listes sauvegardées au démarrage
const playlists = JSON.parse(localStorage.getItem('playlists')) || [];
playlists.forEach(playlist => {
  playlist.tracks = playlist.tracks.filter(audio => audio.type !== 'file');
});
localStorage.setItem('playlists', JSON.stringify(playlists));

// Création de l'application Vue, ajout du routeur et montage sur l'élément avec l'ID #app
createApp(App)
  .use(router) // Intégration de Vue Router pour la gestion des routes
  .mount('#app'); // Attache l'application Vue au DOM, à l'élément avec l'ID "app"
