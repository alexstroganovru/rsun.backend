<script setup lang="ts">
const { remove } = defineProps<{ remove: () => void }>()
</script>

<template>
  <a href="javascript:void(0)" class="js-sub-product-delete" @click.prevent="remove">
    <i class="icon icon-sub-product-delete"></i>
  </a>
</template>
