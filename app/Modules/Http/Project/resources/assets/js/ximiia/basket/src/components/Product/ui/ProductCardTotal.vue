<script setup lang="ts">
import {useBasketStore} from "@/stores/basketStore.tsx";

import type {CurrencyEnum} from "@/shared/ui/currency/currency.types.ts";

import Currency from "@/shared/ui/currency/Currency.vue";
import TextLoader from "@/shared/ui/textLoader/TextLoader.vue";


const { totalAmount, currency } = defineProps<{ totalAmount: number, currency: CurrencyEnum }>()

const store = useBasketStore()
</script>

<template>
  <div class="productBasket-total">
    <small>Общая сумма</small>
    <span v-if="store.isLoading === false">
        <b>{{ totalAmount }}</b> <Currency :currency="currency"/>
    </span>
    <TextLoader :className="'loader'" v-else />
  </div>
</template>

<style lang="scss" scoped>.loader { width: 100%; }</style>
