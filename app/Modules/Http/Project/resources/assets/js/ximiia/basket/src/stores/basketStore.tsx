import axios from 'axios'
import {defineStore} from 'pinia'

import {useBasketFormStore} from "@/stores/basketFormStore.tsx";
import {useProductListStore} from "@/stores/productListStore.tsx"
import {useAlertListStore} from "@/stores/alertListStore.tsx"

import type {BasketResponse} from "@/components/Basket/basket.types.ts"
import {CurrencyEnum} from "@/shared/ui/currency/currency.types.ts"


interface BasketStore {
  isLoading: boolean
  basket: BasketResponse
}

export const useBasketStore = defineStore('basket', {
  state: () => ({
    isLoading: false,
    basket: {
      id: 'new',
      type: 'basket',
      productList: {data: [], count: 0},
      couponList: {data: [], count: 0},
      discountList: {data: [], count: 0},
      amounts: {
        total: 0,
        products: 0,
        discounts: 0,
        coupons: 0,
        currency: CurrencyEnum.RUB,
      }
    }
  } as BasketStore),
  actions: {
    async fetch() {
      try {
        this._loading()

        const { data: basket } = await axios.get('/basket/api/data')
        this._setBasket(basket)

        this._loaded()
      } catch (error) {
        console.error('Ошибка загрузки корзины:', error)
      }
    },
    async clear() {
      try {
        this._loading()

        await axios.delete('/basket/clear')

        useBasketFormStore().clear()
        useProductListStore().clear()
        useAlertListStore().clear()

        this._setBasket({
          id: 'new',
          type: 'basket',
          productList: {data: [], count: 0},
          couponList: {data: [], count: 0},
          discountList: {data: [], count: 0},
          amounts: {
            total: 0,
            products: 0,
            discounts: 0,
            coupons: 0,
            currency: CurrencyEnum.RUB,
          }
        })

        this._loaded()
      } catch (error) {
        console.error('Ошибка очистки корзины:', error)
      }
    },


    getProduct(id: string) {
      return this.basket.productList.data.find(product => product.id === id)
    },
    getCoupon(id: string) {
      return this.basket.couponList.data.find(coupon => coupon.id === id)
    },
    getDiscount(id: string) {
      return this.basket.discountList.data.find(discount => discount.id === id)
    },


    _setBasket(basket: BasketResponse) {
        this.basket = basket

        if (basket.productList.count === 0)
            useProductListStore().clear()
    },

    _loading () { this.isLoading = true },
    _loaded () { this.isLoading = false }
  },
})
