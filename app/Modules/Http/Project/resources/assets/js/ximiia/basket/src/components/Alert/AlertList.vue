<script setup lang="ts">
import {useAlertListStore} from '@/stores/alertListStore.tsx';

import AlertCard from "@/components/Alert/AlertCard.vue";


const store = useAlertListStore();
store.fetch();
</script>

<template>
  <div class="basket-alerts">
    <AlertCard v-for="(alert, index) in store.alertList.data" :key="index" :index="index" :alert="alert" />
  </div>
</template>
