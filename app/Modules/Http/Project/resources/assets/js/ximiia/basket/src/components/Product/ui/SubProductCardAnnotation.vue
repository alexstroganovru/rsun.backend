<script setup lang="ts">
const { article, minimal, unit } = defineProps<{ article?: string, minimal: number, unit?: string }>()
</script>

<template>
  <ul class="subProductBasket-annotation">
    <li class="subProductBasket-article" v-if="article !== null">
      арт. {{ article }}
    </li>
    <li class="subProductBasket-volume" v-if="minimal > 1">
      по {{ minimal }} {{ unit }}
    </li>
  </ul>
</template>
