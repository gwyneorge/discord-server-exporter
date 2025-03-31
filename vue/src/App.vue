<script setup>
import HelloWorld from './components/HelloWorld.vue'
import testVueComponent from './components/testVueComponent.vue'
import { useStore } from 'vuex'
import { computed } from 'vue'
import Sidebar from './components/sidebar/Sidebar.vue';

const store = useStore()
const user = computed(() => store.state.user) // Access the user state

console.log('corrently on App.vue')
</script>

<template>
<div class="dark-mode">
<Sidebar/>

</div>
<router-view/>

</template>


<style>
.logo {
  height: 6em;
  padding: 1.5em;
  will-change: filter;
  transition: filter 300ms;
}
.logo:hover {
  filter: drop-shadow(0 0 2em #646cffaa);
}
.logo.vue:hover {
  filter: drop-shadow(0 0 2em #42b883aa);
}

/*dark mode*/

html, body {
  background-color: #222; /* Dark background */
  color: #fff; /* Light text */
  min-height: 100vh;
  margin: 0;
  padding: 0;
  width: 100%;
}

</style>
