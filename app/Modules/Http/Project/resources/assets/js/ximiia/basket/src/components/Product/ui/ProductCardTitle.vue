<script setup lang="ts">
const { title, endpoint } = defineProps<{ title: string, endpoint?: string }>()
</script>

<template>
  <div class="productBasket-title">{{ title }}</div>
</template>
