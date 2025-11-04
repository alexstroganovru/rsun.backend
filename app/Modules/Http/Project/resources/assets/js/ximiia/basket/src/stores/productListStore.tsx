import axios from 'axios'
import {defineStore} from 'pinia'

import {useBasketStore} from "@/stores/basketStore.tsx";

import type {BasketExtendedProductListResponse} from "@/components/Product/product.types.ts"
import {useAlertListStore} from "@/stores/alertListStore.tsx";
import type {BasketAlertResponse} from "@/components/Alert/alert.types.ts";
import {BasketAlertTypeEnum} from "@/components/Alert/alert.types.ts";


interface ProductListStore {
  isLoading: boolean
  productList: BasketExtendedProductListResponse
}

export const useProductListStore = defineStore('basket-productList', {
  state: () => ({
    isLoading: false,
    productList: {
      data: [],
      count: 0,
    }
  } as ProductListStore),
  actions: {
    async fetch() {
      try {
        this._loading()

        const { data: productList } = await axios.get('/basket/api/product-list')
        this._setProductList(productList)

        this._loaded()
      } catch (error) {
        console.error('Ошибка загрузки товаров в корзине:', error)
      }
    },
    clear() { this._setProductList({ data: [], count: 0 }) },


    async updateProductQuantity(productId: string, quantity: number) {
      try {
        await axios.post('/basket/product/add', { productId, quantity });
        await this._refetch()
      } catch (error) { this._catch(error) }
    },

    async deleteProduct(productId: string) {
      try {
        await axios.delete('/basket/product/delete', { data: { productId } });
        await this._refetch()
      } catch (error) { this._catch(error) }
    },
    async deleteProductList(productIdList: string[]) {
      try {
        await axios.delete('/basket/product/delete-list', { data: { productIdList } });
        await this._refetch()
      } catch (error) { this._catch(error) }
    },


    _setProductList(productList: BasketExtendedProductListResponse) { this.productList = productList },

    _loading () { this.isLoading = true },
    _loaded () { this.isLoading = false },


    async _refetch(){
        await useBasketStore().fetch()
        useAlertListStore().fetch()
    },
    _catch(error: any) {
      useAlertListStore().addNew({
        type: error?.status === 400 ? BasketAlertTypeEnum.WARNING : BasketAlertTypeEnum.ERROR,
        message: error?.response?.data?.message || 'Internal Server Error',
        autoclose: 3000
      } as BasketAlertResponse)

      throw error
    }
  },
});
