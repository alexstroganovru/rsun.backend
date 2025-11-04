import axios, {type AxiosResponse} from "axios";
import {defineStore} from 'pinia'
import {z} from "zod";

import {useBasketStore} from "@/stores/basketStore.tsx";
import {useProductListStore} from "@/stores/productListStore.tsx";
import {useAlertListStore} from "@/stores/alertListStore.tsx"

import useValidation from "@/shared/ui/form/useValidation.ts";

import {
    type BasketCompanyFormFields,
    type BasketContactFormFields,
    type BasketFormFields,
    BasketFormTypeEnum,
    BasketFormValidationSchema,
    type BasketInvoiceFormFields
} from "@/components/Basket/basket.types.ts"
import {type BasketAlertResponse, BasketAlertTypeEnum} from "@/components/Alert/alert.types.ts";
import type {OrderResponse} from "@/components/Order/order.types.ts";


interface BasketFormStore {
  isLoading: boolean
  stage: number
  fields: BasketFormFields
  errors: Record<string, z.ZodIssue[]> | null
}

export const useBasketFormStore = defineStore('basket-form', {
  state: () => ({
    isLoading: false,
    stage: 1,
    fields: {
      type: BasketFormTypeEnum.JURIDICAL,

      searchCompany: undefined,

      contact: {
        name: undefined,
        phone: undefined,
        email: undefined,

        selfEmployed: false,
      },
      company: {
        inn: undefined,
        ogrn: undefined,
        address: undefined,
      },
      invoice: {
        type: null,
      },
    },
    errors: null
  } as BasketFormStore),
  actions: {
    async submit() {
      const storeAlertList = useAlertListStore()
      const { validate, errors, isValid } =
        useValidation(BasketFormValidationSchema, this.fields, { mode: 'lazy' })

      this.errors = null
      storeAlertList.fetch()

      await validate()

      if (!(isValid.value && storeAlertList.alertList.count === 0)) {
        this.errors = errors.value || null
        this._setAlertList()

        return
      }

      try {
        const { data: order }: AxiosResponse<OrderResponse> =
          await axios.post('/basket/create-order', this._generateRequest())

        window.location.href = `/order/${order.id}`
      } catch (error) {
        storeAlertList.addNew({
          type: BasketAlertTypeEnum.ERROR,
          message: error?.response?.data?.message || 'Internal Server Error'
        } as BasketAlertResponse)
      }
    },
    clear() {
      this.stage = 1
      this.fields = {
        type: BasketFormTypeEnum.JURIDICAL,

        contact: {
          name: undefined,
          phone: undefined,
          email: undefined,

          selfEmployed: false,
        } as BasketContactFormFields,
        company: {
          inn: undefined,
          ogrn: undefined,
          address: undefined,
        } as BasketCompanyFormFields,
        invoice: {
          type: null,
        } as BasketInvoiceFormFields,
      }
      this.errors = null
    },

    changeStage(stage: number) {
      const storeBasket = useBasketStore()
      const storeProductList = useProductListStore()
      const storeAlertList = useAlertListStore()

      storeAlertList.fetch()

      if(stage === 1) {
        storeBasket.fetch()
        storeProductList.fetch()
      }
      if (stage === 2 && storeAlertList.alertList.count > 0) {
        return
      }

      this.stage = stage
    },

    changeType(type: BasketFormTypeEnum) {
      if(type === this.fields.type) return

      this.fields.type = type
    },

    getFieldError(fieldPath: string) { return this.errors?.[fieldPath]?.[0].message },


    _generateRequest() {
      let requestContact = {
        phone: this.fields.contact.phone,
        name: this.fields.contact.name || null,
        email: this.fields.contact.email || null,
      }

      let requestInvoice = {
        type: this.fields.invoice.type || null
      }


      if(this.fields.type === BasketFormTypeEnum.JURIDICAL) {
        return {
          type: this.fields.type,
          contact: requestContact,
          company: {
            inn: this.fields.company.inn,
            ogrn: this.fields.company?.ogrn || null,
            address: this.fields.company?.address || null,
          },
          invoice: requestInvoice
        }
      }

      return {
        type: this.fields.type,
        contact: { ...requestContact, selfEmployed: this.fields.contact.selfEmployed || false },
        invoice: requestInvoice
      }
    },

    _setAlertList() {
      const storeAlertList = useAlertListStore()

      if(this.errors === null) {
        return
      }

      Object.values(this.errors).forEach((errorGroup) => {
        errorGroup.forEach((error) => storeAlertList.addNew({
          type: BasketAlertTypeEnum.ERROR,
          message: error.message
        } as BasketAlertResponse))
      })
    },

    _loading () { this.isLoading = true },
    _loaded () { this.isLoading = false}
  },
})
