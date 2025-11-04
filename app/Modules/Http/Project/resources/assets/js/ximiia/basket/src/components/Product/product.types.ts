export interface BasketExtendedProductListResponse { data: Array<BasketExtendedProductResponse>, count: number }

export interface BasketExtendedProductResponse {
  id: string
  attributes: BasketExtendedProductAttributesResponse,
  relationships: BasketExtendedProductRelationshipsResponse
  links: BasketExtendedProductLinksResponse
}

export interface BasketExtendedProductAttributesResponse {
  article?: string
  title: string
  variant?: string
  annotation?: string
  minimal: number
  unit?: string
  price: number
  currency: number
  inStock: number
}

export interface BasketExtendedProductRelationshipsResponse { children: BasketExtendedProductListResponse }

export interface BasketExtendedProductLinksResponse { self: string }
