import {defineStore} from 'pinia'

import type {BasketAlertListResponse, BasketAlertResponse} from "@/components/Alert/alert.types.ts"


interface AlertListStore {
  isLoading: boolean
  alertList: BasketAlertListResponse
  autocloseTimers: number[]
}

export const useAlertListStore = defineStore('basket-alertList', {
  state: () => ({
    isLoading: false,
    alertList: {
      data: [],
      count: 0,
    },
    autocloseTimers: []
  } as AlertListStore),
  actions: {
    fetch() {
      this.clear()

      /*
      const basketStore = useBasketStore()

      this.clear()

      if(basketStore.basket.amounts.total < 15000){
        this.addNew({
          type: AlertTypeEnum.ERROR,
          message: 'Минимальная сумма заказ <br/> <b>от 15 000 руб</b>',
          locked: true
        })  // TODO: remove this line if fetching alerts from server
      }
      */
    },
    clear() { this._setAlertList({ data: [], count: 0 }) },


    addNew(alert: BasketAlertResponse) {
      this.alertList.data.push(alert)
      this.alertList.count++

      if (alert.autoclose) {
        const timerId = setTimeout(() => {
          this.close(this.alertList.data.indexOf(alert));
        }, alert.autoclose);

        this.autocloseTimers.push(timerId);
      }
    },
    close(index: number) {
      if(
        this.alertList.data[index] === undefined ||
        this.alertList.data[index].locked === true
      ) {
        return
      }

      this.alertList.data.splice(index, 1)
      this.alertList.count--

      clearTimeout(this.autocloseTimers[index]);
      this.autocloseTimers.splice(index, 1)
    },


    _setAlertList(alertList: BasketAlertListResponse) { this.alertList = alertList }
  },
})
