<script setup lang="ts">
const {className, style} = defineProps<{ className?: string, style?: string  }>()
</script>

<template>
  <span :class="['loader', className]" :style="style"></span>
</template>

<style lang="scss" scoped>
.loader {
  display: inline-block;
  width: 100px;
  height: 20px;
  background-color: #f3f3f3;
  border-radius: 5px;

  animation: loader 1s infinite;
}

@keyframes loader {
  0% { background-color: #f3f3f3; }
  50% { background-color: #e9e9e9; }
  100% { background-color: #f3f3f3; }
}
</style>
