import type {CurrencyEnum} from "@/shared/ui/currency/currency.types.ts";


export interface OrderResponse {
  id: string,
  type: string,
  productList: OrderProductListResponse,
  couponList: OrderCouponListResponse,
  discountList: OrderDiscountListResponse,
  invoiceList: OrderInvoiceListResponse,
  amounts: OrderAmountsResponse,
}

export interface OrderProductListResponse { data: Array<OrderProductResponse>, count: number }
export interface OrderProductResponse { id: string, type: string, attributes: OrderProductAttributesResponse }
export interface OrderProductAttributesResponse {
  title: string
  annotation: string
  quantity: number
  price: number
  currency: CurrencyEnum
  amount: number
  isBlank: boolean
}

export interface OrderCouponListResponse { data: Array<OrderCouponResponse>, count: number }
export interface OrderCouponResponse { id: string, type: string, attributes: OrderCouponAttributesResponse }
export interface OrderCouponAttributesResponse { title: string, appliedValue: number }

export interface OrderDiscountListResponse { data: Array<OrderDiscountResponse>, count: number }
export interface OrderDiscountResponse { id: string, type: string, attributes: OrderDiscountAttributesResponse }
export interface OrderDiscountAttributesResponse { title: string, appliedValue: number }

export interface OrderInvoiceListResponse { data: Array<OrderInvoiceResponse>, count: number }
export interface OrderInvoiceResponse {
  id: string,
  type: string,
  attributes: OrderInvoiceAttributesResponse,
  relationships: OrderInvoiceRelationshipsResponse,
}
export interface OrderInvoiceAttributesResponse {
  type: InvoiceTypeEnum
  title?: string
  description?: string
  amount: number
}
export interface OrderInvoiceRelationshipsResponse { itemList?: OrderInvoiceItemListResponse }

export interface OrderInvoiceItemListResponse { data: Array<OrderInvoiceItemResponse>, count: number }
export interface OrderInvoiceItemResponse { id: string, type: string, attributes: OrderInvoiceItemAttributesResponse }
export interface OrderInvoiceItemAttributesResponse {
  title?: string
  annotation?: string

  price: number
  discount: number
  quantity: number

  amount: number
}

export interface OrderAmountsResponse {
  total: number,
  products: number,
  discounts: number,
  coupons: number,
  currency: CurrencyEnum,
}

export enum InvoiceTypeEnum { CASH = 0 }
