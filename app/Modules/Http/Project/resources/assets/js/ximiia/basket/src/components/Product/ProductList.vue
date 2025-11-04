<script setup lang="ts">
import {useProductListStore} from "@/stores/productListStore.tsx";

import BasketTitle from "@/components/Basket/ui/BasketTitle.vue";
import ProductListEmpty from "./ProductListEmpty.vue";
import ProductListLoading from "./ProductListLoading.vue";
import ProductCard from './ProductCard.vue'


const store = useProductListStore();
</script>

<template>
  <BasketTitle>Корзина</BasketTitle>
  <template v-if="store.isLoading === false">
    <section class="basket-products" v-if="store.productList.count > 0">
      <ProductCard v-for="product in store.productList.data" :key="product.id" :product="product"/>
    </section>
    <ProductListEmpty v-else />
  </template>
  <ProductListLoading v-else />
</template>
