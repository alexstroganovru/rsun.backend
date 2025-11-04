<script setup lang="ts">
import type {CurrencyEnum} from "@/shared/ui/currency/currency.types.ts";

import Currency from "@/shared/ui/currency/Currency.vue";

const { price, currency } = defineProps<{ price: number, currency: CurrencyEnum }>()
</script>

<template>
  <b class="default">{{ price }} <Currency :currency="currency"/></b>
</template>
