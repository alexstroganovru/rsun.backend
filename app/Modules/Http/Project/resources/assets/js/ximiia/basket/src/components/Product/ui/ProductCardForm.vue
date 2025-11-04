<script setup lang="ts">
const {
  minimal,
  inStock,
  quantity,

  unit,

  decrement,
  increment,
} = defineProps<{
  minimal: number,
  inStock: number,
  quantity: number,

  unit?: string

  decrement: () => void,
  increment: () => void,
}>()
</script>

<template>
  <div class="productBasket-no-product" v-if="minimal > inStock">
    <a href="javascript:void(0)">Нет в наличии</a>
  </div>
  <form action="/basket/product/add" method="POST" v-else>
    <button class="js-product-decrement" @click.prevent="decrement">
      <i class="icon icon-product-decrement">-</i>
    </button>
    <span>
        <span class="js-product-text-count">{{ quantity }}</span>
        <span v-if="unit">{{ unit }}</span>
    </span>
    <button class="js-product-increment" @click.prevent="increment">
      <i class="icon icon-product-increment">+</i>
    </button>
  </form>
</template>
