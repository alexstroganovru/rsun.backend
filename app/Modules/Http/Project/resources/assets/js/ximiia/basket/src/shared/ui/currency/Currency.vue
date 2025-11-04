<script lang="ts">
import {CurrencyEnum} from "./currency.types.ts";

export default {
  props: {
    currency: Number as () => CurrencyEnum
  },
  methods: {
    printCurrency() {
      switch (this.currency) {
        case CurrencyEnum.RUB:
          return ' <i class="icon icon-ruble">руб</i>';
        case CurrencyEnum.USD:
          return ' <i class="icon icon-usd">$</i>';
        case CurrencyEnum.EUR:
          return ' <i class="icon icon-eur">€</i>';
        default:
          return 'NaN';
      }
    }
  }
}
</script>

<template>
  <span v-html="printCurrency()"></span>
</template>
