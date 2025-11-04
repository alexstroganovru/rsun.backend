<script setup lang="ts">
import {computed, ref, watchEffect} from "vue";

import {useBasketStore} from "@/stores/basketStore.tsx";
import {useProductListStore} from "@/stores/productListStore.tsx";

import type {BasketExtendedProductResponse} from "../product.types.ts";

import SubProductCardTitle from "./SubProductCardTitle.vue";
import SubProductCardAnnotation from "./SubProductCardAnnotation.vue";
import ProductCardBasePrice from "./ProductCardBasePrice.vue";
import ProductCardForm from "./ProductCardForm.vue";
import SubProductCardRemove from "./SubProductCardRemove.vue";


const {product} = defineProps<{ product: BasketExtendedProductResponse }>();

const storeBasket = useBasketStore()
const storeProductList = useProductListStore()


const basketProduct = computed(() => storeBasket.getProduct(product.id))

const quantity = ref(basketProduct.value?.attributes.quantity || 0)
const lastQuantity = ref(basketProduct.value?.attributes.quantity || 0);
const totalAmount = ref(basketProduct.value?.attributes.amount || 0)
watchEffect(() => {
  quantity.value = basketProduct.value?.attributes.quantity || 0;
  totalAmount.value = basketProduct.value?.attributes.amount || 0;
});


let productTimer = 0;

function increment(productId: string) {
  quantity.value += product.attributes.minimal

  clearTimeout(productTimer);
  productTimer = setTimeout(() => {
    storeProductList.updateProductQuantity(productId, quantity.value)
        .catch(() => quantity.value = lastQuantity.value)
  }, 500);
}
function decrement(productId: string) {
  if (quantity.value === 0) return

  quantity.value -= product.attributes.minimal
  quantity.value = quantity.value < 0 ? 0 : quantity.value

  clearTimeout(productTimer);
  productTimer = setTimeout(() => {
    storeProductList.updateProductQuantity(productId, quantity.value)
        .catch(() => quantity.value = lastQuantity.value)
  }, 500);
}
function remove(productId: string) {
  if (quantity.value === 0) return

  storeProductList.deleteProduct(productId)
}


const classNames = computed(() => [
  'subProductBasket',
  {isLoading: storeBasket.isLoading},
  {isActive: quantity.value > 0 && product.attributes.minimal <= product.attributes.inStock},
  {isDisabled: quantity.value === 0 || product.attributes.minimal > product.attributes.inStock}
])
</script>

<template>
  <article :class="classNames">
    <div class="subProductBasket-inner">
      <i class="icon icon-product-variant"></i>
      <div class="subProductBasket-wrap">
        <div class="subProductBasket-content">
          <SubProductCardTitle :title="product.attributes.title"/>
          <SubProductCardAnnotation
            :article="product.attributes.article"
            :minimal="product.attributes.minimal"
            :unit="product.attributes.unit"
          />
        </div>
        <div class="subProductBasket-price">
          <ProductCardBasePrice :price="product.attributes.price" :currency="product.attributes.currency" />
        </div>
        <div class="subProductBasket-form">
          <ProductCardForm
            :minimal="product.attributes.minimal"
            :inStock="product.attributes.inStock"
            :quantity="quantity"
            :unit="product.attributes.unit"
            :decrement="() => decrement(product.id)"
            :increment="() => increment(product.id)"
          />
          <SubProductCardRemove
            v-if="product.attributes.minimal <= product.attributes.inStock"
            :remove="() => remove(product.id)"
          />
        </div>
      </div>
    </div>
  </article>
</template>
