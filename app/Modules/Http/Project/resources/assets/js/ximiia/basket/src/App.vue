<script setup lang="ts">
import {useBasketStore} from '@/stores/basketStore.tsx';
import {useBasketFormStore} from "@/stores/basketFormStore.tsx";
import {useProductListStore} from "@/stores/productListStore.tsx";

import ProductList from "@/components/Product/ProductList.vue";
import BasketForm from "@/components/Basket/BasketForm.vue";
import BasketTotal from "@/components/Basket/BasketTotal.vue";
import BasketAlertList from "@/components/Alert/AlertList.vue";


const storeBasket = useBasketStore();
storeBasket.fetch();

const storeBasketForm = useBasketFormStore();

const storeProductList = useProductListStore();
storeProductList.fetch();
</script>

<template>
  <div class="basket-inner">
    <main class="basket-wrap">
      <BasketForm v-if="storeBasketForm.stage === 2" />
      <ProductList v-else />
    </main>
    <aside class="basket-aside">
      <div class="js-basketAside-sticky" v-if="storeProductList.productList.count > 0">
        <BasketTotal />
        <BasketAlertList />
      </div>
    </aside>
  </div>
</template>
