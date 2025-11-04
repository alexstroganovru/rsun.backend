<script setup lang="ts">
import {computed, ref, watchEffect} from "vue";

import {useBasketStore} from "@/stores/basketStore.tsx";
import {useProductListStore} from "@/stores/productListStore.tsx";

import type {BasketProductResponse} from "@/components/Basket/basket.types.ts";
import type {BasketExtendedProductResponse} from "./product.types.ts";

import ProductCardImages from "./ui/ProductCardImages.vue";
import ProductCardCategory from "./ui/ProductCardCategory.vue";
import ProductCardTitle from "./ui/ProductCardTitle.vue";
import ProductCardRemove from "./ui/ProductCardRemove.vue";
import SubProductCard from "./ui/SubProductCard.vue";
import ProductCardTotal from "./ui/ProductCardTotal.vue";


const {product} = defineProps<{ product: BasketExtendedProductResponse }>();

const storeBasket = useBasketStore()
const storeProductList = useProductListStore()


const productList: BasketExtendedProductResponse[] = [product];
product.relationships.children.data.forEach((child: BasketExtendedProductResponse) => productList.push(child));
const basketProductList = ref<BasketProductResponse[]>([]);
const totalAmount = ref<number>(0)

watchEffect(() => {
  totalAmount.value = 0
  basketProductList.value = []

  productList.forEach((product) => {
    const findProduct = storeBasket.getProduct(product.id);
    if (!findProduct) return

    basketProductList.value.push(findProduct)

    totalAmount.value += findProduct.attributes.amount
  })
});


function removeAll() {
  const productIdList: string[] = []

  productList.forEach((product) => {
    const findProduct = storeBasket.getProduct(product.id);
    if (!findProduct) return

    productIdList.push(findProduct.id)
  })

  if(productIdList.length === 0) return

  storeProductList.deleteProductList(productIdList)
}


const classNames = computed(() => [
  'productBasket',
  {isLoading: storeBasket.isLoading},
  {isActive: basketProductList.value.length > 0},
  {isDisabled: basketProductList.value.length === 0},
])
</script>

<template>
  <article :class="classNames">
    <div class="productBasket-inner">
      <div class="productBasket-wrap">
        <div class="productBasket-base">
          <div class="productBasket-header">
            <ProductCardImages :images="[]" />
            <div class="productBasket-content">
              <ProductCardCategory title="Туалетная бумага" />
              <ProductCardTitle :title="product.attributes.title" />
            </div>
            <div class="productBasket-form">
              <ProductCardRemove :remove="removeAll" />
            </div>
          </div>
          <div class="productBasket-variants">
            <SubProductCard v-for="subProduct in productList" :key="subProduct.id" :product="subProduct" />
          </div>
        </div>
        <ProductCardTotal :totalAmount="totalAmount" :currency="product.attributes.currency"/>
      </div>
    </div>
  </article>
</template>
