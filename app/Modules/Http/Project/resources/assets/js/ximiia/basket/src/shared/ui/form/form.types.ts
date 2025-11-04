import type {InputTypeHTMLAttribute} from "vue";

export interface FieldInputProps {
  type?: Extract<
    InputTypeHTMLAttribute,
    'color' | 'date' | 'datetime-local' | 'email' | 'hidden' | 'month' | 'number' | 'password' | 'search' |'tel' | 'text' | 'time' | 'url' | 'week'
  >

  className?: string|string[],
  style?: CSSStyleValue
  isFullSize?: boolean

  label?: string
  icon?: string
  description?: string

  error?: string

  isError?: boolean
  isRequired?: boolean
  isDisabled?: boolean

  placeholder?: string
  pattern?: string

  modelValue?: string | number
}

export interface FieldNumberProps extends Omit<FieldInputProps, "type"> { witButtons?: boolean }

export interface FieldCheckboxProps {
  className?: string,
  style?: CSSStyleValue

  label: string

  error?: string

  isError?: boolean
  isDisabled?: boolean

  modelValue?: boolean
}

export interface FieldRadioProps {
  className?: string,
  style?: CSSStyleValue

  label: string
  value: string | number

  isDisabled?: boolean

  modelValue?: string | number
}


interface FieldRadioOption {
  label?: string,
  value: string | number
  isDisabled?: boolean
}

export interface FieldRadioListProps {
  options: FieldRadioOption[]

  className?: string,
  style?: CSSStyleValue

  label?: string
  description?: string

  error?: string

  isError?: boolean
  isRequired?: boolean
  isDisabled?: boolean

  modelValue?: string | number
}
