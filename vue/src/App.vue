<script setup>
  import HelloWorld from './components/HelloWorld.vue'
  import testVueComponent from './components/testVueComponent.vue'
  import { useStore } from 'vuex'
  import { computed } from 'vue'
  // import Sidebar from './components/sidebar/Sidebar.vue';
  import sidebar from './components/sidebar/Sidebar.vue';

  const store = useStore()
  const user = computed(() => store.state.user) // Access the user state
  const sidebarWidth = computed(() => store.getters.sidebarWidth)
console.log('Sidebar Width:', sidebarWidth.value)
</script>

<template>
<sidebar/>
<!-- to do make this work -->
  <!-- <div :style="{ 'margin-left': sidebarWidth }"> -->
  <div :style="{ 'margin-left': '60px' }">

    <h1>AAAAA</h1>
  </div>
<router-view/>

</template>


<style>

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
