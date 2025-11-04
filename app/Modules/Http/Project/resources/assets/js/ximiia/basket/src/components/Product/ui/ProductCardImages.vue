<script setup lang="ts">
const { images } = defineProps<{ images: string[] }>()
</script>

<template>
  <div class="productBasket-images">
    <div class="productBasket-no-image" v-if="images.length === 0">
      <i class="icon icon-product-no-photo"></i>
      <i class="_left"></i>
      <i class="_right"></i>
    </div>
    <div v-else>IMAGES</div>
  </div>
</template>
