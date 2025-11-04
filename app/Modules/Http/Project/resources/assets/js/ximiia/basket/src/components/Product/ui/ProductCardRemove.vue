<script setup lang="ts">
const { remove } = defineProps<{ remove: () => void }>()
</script>

<template>
  <a class="js-product-delete" href="javascript:void(0)" @click.prevent="remove">
    <i class="icon icon-product-delete"></i>
    <i class="_left"></i>
    <i class="_right"></i>
  </a>
</template>
