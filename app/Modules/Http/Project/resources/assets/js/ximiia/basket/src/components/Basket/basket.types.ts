import {z} from "zod";

import type {CurrencyEnum} from "@/shared/ui/currency/currency.types.ts";


export interface BasketResponse {
  id: string,
  type: string,
  productList: BasketProductListResponse,
  couponList: BasketCouponListResponse,
  discountList: BasketDiscountListResponse,
  amounts: BasketAmountsResponse,
}

export interface BasketProductListResponse { data: Array<BasketProductResponse>, count: number }
export interface BasketProductResponse {
  id: string,
  type: string,
  attributes: BasketProductAttributesResponse,
}
export interface BasketProductAttributesResponse {
  title: string
  annotation: string
  quantity: number
  price: number
  currency: CurrencyEnum
  amount: number
  isBlank: boolean
}

export interface BasketCouponListResponse { data: Array<BasketCouponResponse>, count: number }
export interface BasketCouponResponse {
  id: string,
  type: string,
  attributes: BasketCouponAttributesResponse,
}
export interface BasketCouponAttributesResponse { title: string, appliedValue: number }

export interface BasketDiscountListResponse { data: Array<BasketDiscountResponse>, count: number}
export interface BasketDiscountResponse {
  id: string,
  type: string,
  attributes: BasketDiscountAttributesResponse,
}
export interface BasketDiscountAttributesResponse { title: string, appliedValue: number }

export interface BasketAmountsResponse {
  total: number,
  products: number,
  discounts: number,
  coupons: number,
  currency: CurrencyEnum,
}


export enum BasketFormTypeEnum { PHYSICAL = 0, JURIDICAL = 1 }

export const BasketFormValidationSchema = z.object({
  type: z.nativeEnum(BasketFormTypeEnum),

  contact:  z.object({
    name: z.string()
      .min(3, 'ФИО должно быть более 3-х символов')
      .optional(),
    email: z.string()
      .email( 'Не верный формат e-mail адреса')
      .optional(),
    phone: z.string({ message: 'Поле телефон обязателен для заполнения' })
      .regex(/^\+7 \(\d{3}\) \d{3}-\d{2}-\d{2}$/, 'Не верный формат телефона'),

    selfEmployed: z.boolean().optional(),
  }),
  company: z.object({
    inn: z.number()
      .int()
      .positive()
      .min(1000000000, 'Не верный формат ИНН')
      .max(99999999999, 'Не верный формат ИНН')
      .optional(),
    ogrn: z.number()
      .int()
      .positive()
      .min(1000000000000, 'Не верный формат ОГРН')
      .max(999999999999999, 'Не верный формат ОГРН')
      .optional(),
    address: z.string().optional(),
  }).optional(),
  invoice: z.object({
    type: z.null().optional(),
  }),
})
  .refine(
    (data) => {
      if (data.type === BasketFormTypeEnum.JURIDICAL) {
        return !!data?.company?.inn
      }
      return true
    },
    { message: 'ИНН обязательный если вы выбрали юрлицо/ип', path: ['company.inn'] }
  );

export interface BasketFormFields {
  type: BasketFormTypeEnum

  searchCompany?: string

  contact: BasketContactFormFields
  company: BasketCompanyFormFields

  invoice: BasketInvoiceFormFields
}

export interface BasketContactFormFields {
  name?: string
  phone?: string
  email?: string

  selfEmployed?: boolean
}
export interface BasketCompanyFormFields {
  inn?: number
  ogrn?: number
  address?: string
}
export interface BasketInvoiceFormFields {
  type: null
}
