<script setup lang="ts">
import {computed} from "vue";

import {useAlertListStore} from '@/stores/alertListStore.tsx';

import {type BasketAlertResponse, BasketAlertTypeEnum} from "./alert.types.ts";


const {alert, index} = defineProps<{ alert: BasketAlertResponse, index: number }>();


const store = useAlertListStore();


function classByType(type: BasketAlertTypeEnum) {
  return {
    isError: type === BasketAlertTypeEnum.ERROR,
    isSuccess: type === BasketAlertTypeEnum.SUCCESS,
    isWarning: type === BasketAlertTypeEnum.WARNING,
  }
}
function iconClassByType(type: BasketAlertTypeEnum) {
  return {
    'icon-basket-alert-success': type === BasketAlertTypeEnum.SUCCESS,
    'icon-basket-alert-warning': type === BasketAlertTypeEnum.WARNING,
    'icon-basket-alert-error': type === BasketAlertTypeEnum.ERROR,
  }
}

const classNames = computed(() => ['basketAlert', classByType(alert.type), {isLocked: (alert.locked === true)}])
</script>

<template>
  <article :class="classNames">
    <div class="basketAlert-inner">
      <div class="basketAlert-icon"><i :class="['icon', iconClassByType(alert.type)]"></i></div>
      <div class="basketAlert-wrap" v-html="alert.message"></div>
      <div class="basketAlert-close">
        <a class="js-basket-alert-close" href="javascript:void(0)" @click="store.close(index)">
          <i class="icon icon-basket-alert-close"></i>
          <i class="_left"></i>
          <i class="_right"></i>
        </a>
      </div>
    </div>
  </article>
</template>
