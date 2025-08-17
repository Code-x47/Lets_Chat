import './bootstrap';
import './echo'; 

// ✅ Alpine.js Setup
import Alpine from 'alpinejs';
window.Alpine = Alpine;
Alpine.start();

// ✅ Vue.js Setup
import { createApp } from 'vue';
import ChatComponent from './components/ChatComponent.vue';

const app = createApp({});
app.component('chat-component', ChatComponent);
app.mount('#app');  // Make sure your Blade template has <div id="app">

console.log('Vue mounted');
