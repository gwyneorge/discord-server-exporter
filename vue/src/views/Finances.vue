<template>
    <div class="widget">
        <LittleWidget class="widget-div">
            Expenses Analytics
        </LittleWidget>

        <LittleWidget class="widget-div">
            Expenses Request
        </LittleWidget>

        <LittleWidget class="widget-div">
            monthly planer
        </LittleWidget>

        <LittleWidget class="widget-div">
            Dreams
        </LittleWidget>
    </div>
</template>

<script setup>
import LittleWidget from '../components/LittleWidget.vue';
import { ref } from 'vue'

</script>

<style scoped>
.widget{
    width: 100%;
    display: flex;
    /* flex-direction: row; */
    /* justify-content: center; */
    flex-flow: wrap;
    position: relative;
    gap: 2em;
}

.widget2 {
    width: 100%;
    display: flex;
    gap: 2em; /* Modern way to add spacing between flex items */
}
.widget-div{
    flex: 0 1 calc(20% - 8px);
}

</style>