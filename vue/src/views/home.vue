<template>
  <div class="lol">
    This is a home page
  </div>
    <pre v-for="(lol, index) in lols" :key="index">{{ lol }}</pre>


</template>

<script setup>
import { ref } from 'vue'
let lols = []

for (let i = 0; i <= 50; i++) {
  lols.push(i)
} 
console.log(lols)
</script>

<style scoped>
.lol{
    display: flex;
    justify-content: center;
}
</style>