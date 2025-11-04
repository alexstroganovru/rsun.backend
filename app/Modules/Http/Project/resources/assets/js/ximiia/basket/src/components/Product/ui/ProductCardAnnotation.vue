<script setup lang="ts">
const { article, minimal, unit } = defineProps<{ article?: string, minimal: number, unit?: string }>()
</script>

<template>
  <ul class="productBasket-annotation">
    <li class="productBasket-article" v-if="article !== null">
      арт. {{ article }}
    </li>
    <li class="productBasket-volume" v-if="minimal > 1">
      по {{ minimal }} {{ unit }}
    </li>
  </ul>
</template>
