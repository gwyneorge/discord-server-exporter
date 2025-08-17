<template>
  <div style="text-align: center;">
    This is a home page
  </div>
  <pre class="text-center font-bold text-green-500" v-for="(lol, index) in lols" :key="index">{{ lol }}</pre>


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
</style>