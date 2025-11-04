<script setup lang="ts">
const { className, style } = defineProps<{
  className?: string,
  style?: CSSStyleValue
}>()
</script>

<template>
  <div :class="['form-group', className]" :style="style"><slot /></div>
</template>
