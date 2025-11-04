<script setup lang="ts">
import type {BasketExtendedProductResponse} from "./product.types.ts";

import ProductCardMulti from "./ProductCardMulti.vue";
import ProductCardSingle from "./ProductCardSingle.vue";

const {product} = defineProps<{ product: BasketExtendedProductResponse }>();
</script>

<template>
  <ProductCardMulti :product="product" v-if="product.relationships.children && product.relationships.children.count > 0"/>
  <ProductCardSingle :product="product" v-else/>
</template>
