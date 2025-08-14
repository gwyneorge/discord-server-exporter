<script setup>
  import { useStore } from 'vuex'
  import { computed,ref } from 'vue'
  import sidebar from './components/sidebar/Sidebar.vue';

  const store = useStore()
  const user = computed(() => store.state.user) // Access the user state
  const sidebarWidth = computed(() => store.getters.sidebarWidthMargin)

let count = ref(0)
</script>

<template>
  <div class="layout">
  <div id="sidebar">
    <sidebar/>
  </div>
  <div id="main-content" class="main-content">
    <button @click="count++">
      Count is: {{ count }}
    </button>
    <router-view/>
  </div>
</div>


</template>


<style>

.layout {
  display: flex;
  flex-direction: row;
  column-gap: 4em;
}

.main-content {
  padding-top: 1em;
}

:root{
  --sidebar-bg-color:#2f855a;
  --sidebar-item-hover:#38a169;
  --sidebar-item-active: #276749;
}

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
