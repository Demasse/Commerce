import { createApp } from 'vue';
import GestionEtudiants from './components/GestionEtudiants.vue';
import Accueil from './components/Accueil.vue';
import Commandes from './components/Commandes.vue';

const app = createApp({});

// Enregistrement du composant
app.component('gestion-etudiants', GestionEtudiants);
app.component('accueil-page', Accueil);
app.component('commandes-page', Commandes);
// app.component('accueil-page', Accueil);

// Montage de Vue
app.mount('#app');
