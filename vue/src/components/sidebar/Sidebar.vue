
<template>
  <div :style="{ width: sidebarWidth }" class="sidebar">

    <span v-if="!collapsed">
      <h1 style="color: rgba(11, 229, 91, 0.879);">
        Routes
      </h1>
    </span>
    
    <span v-else> <img src="../../assets/gwyn_icon.png" alt="icon" /></span>

    <SidebarLink to="/" icon="fa-solid fa-home">Home</SidebarLink>
    <SidebarLink to="/Discord" icon="fa-brands fa-discord">Discord</SidebarLink>
    <SidebarLink to="/Finances" icon="fa-solid fa-coins">Finances</SidebarLink>
    <SidebarLink to="/Dashboard" icon="fa-solid fa-columns">Dashboard</SidebarLink>
    <SidebarLink to="/Analytics" icon="fa-solid fa-chart-bar">Analytics</SidebarLink>
    <SidebarLink to="/Friends" icon="fa-solid fa-users">Friends</SidebarLink>
    <SidebarLink to="/Image" icon="fa-solid fa-image">Images</SidebarLink>
    
    <span 
      class="collapse-icon"
      :class="{'rotate-180': !collapsed}"
      @click="toggleSidebar"
    >
      <i class="fa-solid fa-angles-right"></i>
    </span>
  </div>
</template>

<script setup>
import { computed } from 'vue'
import { useStore } from 'vuex'
import SidebarLink from './SidebarLinks.vue'

const store = useStore()

const sidebarWidth = computed(() => store.getters.sidebarWidth)
const collapsed = computed(() => store.state.sidebar.collapsed)

const toggleSidebar = () => {
  store.commit('toggleSidebar')
}
</script>

<style scoped>

.sidebar{
  color: white;
  background-color: var(--sidebar-bg-color);

  float: left;
  position: fixed;
  z-index: 1;
  top: 0;
  left: 0;
  bottom: 0;
  padding: 0.5em;

  transition: 0.3s ease;

  display: flex;
  flex-direction: column;
}

.collapse-icon{
  position: absolute;
  bottom: 0;
  padding: 0.75em;

  color: rgba(127, 20, 20, 0.7);

  transition: 0.2s linear;
}

.rotate-180{
  transform: rotate(180deg);
  transition: 0.2s linear;
}

</style>