<script setup lang="ts">
import {computed, ref, watchEffect} from "vue"

import {useBasketStore} from "@/stores/basketStore.tsx"
import {useProductListStore} from "@/stores/productListStore.tsx";

import type {BasketExtendedProductResponse} from "./product.types.ts"

import ProductCardImages from "./ui/ProductCardImages.vue";
import ProductCardCategory from "./ui/ProductCardCategory.vue";
import ProductCardTitle from "./ui/ProductCardTitle.vue";
import ProductCardAnnotation from "./ui/ProductCardAnnotation.vue";
import ProductCardBasePrice from "./ui/ProductCardBasePrice.vue";
import ProductCardForm from "./ui/ProductCardForm.vue";
import ProductCardRemove from "./ui/ProductCardRemove.vue";
import ProductCardTotal from "./ui/ProductCardTotal.vue";


const {product} = defineProps<{ product: BasketExtendedProductResponse }>()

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

function increment() {
  quantity.value += product.attributes.minimal

  clearTimeout(productTimer);
  productTimer = setTimeout(() => {
    storeProductList.updateProductQuantity(product.id, quantity.value)
        .catch(() => quantity.value = lastQuantity.value)
  }, 500);

}
function decrement() {
  if (quantity.value === 0) return

  quantity.value -= product.attributes.minimal
  quantity.value = quantity.value < 0 ? 0 : quantity.value

  clearTimeout(productTimer);
  productTimer = setTimeout(() => {
    storeProductList.updateProductQuantity(product.id, quantity.value)
        .catch(() => quantity.value = lastQuantity.value)
  }, 500);
}
function remove() {
  if (quantity.value === 0) return

  storeProductList.deleteProduct(product.id)
}


const classNames = computed(() => [
  'productBasket',
  {isLoading: storeBasket.isLoading},
  {isActive: quantity.value > 0 && product.attributes.minimal <= product.attributes.inStock},
  {isDisabled: quantity.value === 0 || product.attributes.minimal > product.attributes.inStock}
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
              <ProductCardAnnotation
                :article="product.attributes.article"
                :minimal="product.attributes.minimal"
                :unit="product.attributes.unit"
              />
            </div>
            <div class="productBasket-price">
              <ProductCardBasePrice :price="product.attributes.price" :currency="product.attributes.currency"/>
            </div>
            <div class="productBasket-form">
              <ProductCardForm
                :minimal="product.attributes.minimal"
                :inStock="product.attributes.inStock"
                :quantity="quantity"
                :unit="product.attributes.unit"
                :decrement="decrement"
                :increment="increment"
              />
              <ProductCardRemove :remove="remove" />
            </div>
          </div>
        </div>
        <ProductCardTotal :totalAmount="totalAmount" :currency="product.attributes.currency"/>
      </div>
    </div>
  </article>
</template>
