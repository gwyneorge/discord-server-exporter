<template>
<!-- <img src="../../assets/gwyn_icon.png"> -->

<div class="sidebar-container">
  <button class="toggle-button" @click="toggleSidebar">
    <font-awesome-icon icon="bars" />
  </button>
  <transition name="slide">
    <nav v-if="isOpen" class="sidebar">
      <ul>
        <li v-for="item in menuItems" :key="item.text">
          <a :href="item.link">{{ item.text }}</a>
        </li>
      </ul>
    </nav>
  </transition>
</div>
</template>

<script>
export default {
  data() {
    return {
      isOpen: false,
      menuItems: [
        { text: "Home", link: "#" },
        { text: "About", link: "#" },
        { text: "Services", link: "#" },
        { text: "Contact", link: "#" },
      ],
    };
  },
  methods: {
    toggleSidebar() {
      this.isOpen = !this.isOpen;
    },
  },
};
</script>

<style scoped>
/* Sidebar Container */
.sidebar-container {
  position: relative;
}

/* Toggle Button */
.toggle-button {
  position: absolute;
  top: 15px;
  left: 15px;
  /* background: url(../../assets/gwyn_icon.png); */
  /* color: white;
  border: none;
  padding: 16px;
  font-size: 20px; */
  /* cursor: pointer; */
}

/* Sidebar */
.sidebar {
  position: fixed;
  top: 0;
  left: 0;
  width: 250px;
  height: 100%;
  background: #222;
  color: white;
  padding: 20px;
  box-shadow: 2px 0 5px rgba(0, 0, 0, 0.2);
}

.sidebar ul {
  list-style: none;
  padding: 0;
}

.sidebar ul li {
  margin: 20px 0;
}

 /*text color*/
.sidebar ul li a {
  color: rgb(14, 239, 67); 
  text-decoration: none;
  font-size: 18px;
}

/* Vue Transition Animation */
.slide-enter-active, .slide-leave-active {
  transition: transform 0.3s ease-in-out;
}
.slide-enter-from, .slide-leave-to {
  transform: translateX(-100%);
}
</style>
