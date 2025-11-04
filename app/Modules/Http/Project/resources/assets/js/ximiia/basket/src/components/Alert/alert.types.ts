export interface BasketAlertListResponse { data: Array<BasketAlertResponse>, count: number }
export interface BasketAlertResponse {
    type: BasketAlertTypeEnum,
    message: string,
    locked?: boolean
    autoclose?: number
}

export enum BasketAlertTypeEnum { SUCCESS = 0, WARNING = 1, ERROR = 2 }
