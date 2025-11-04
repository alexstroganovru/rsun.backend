<script setup lang="ts">
import {computed} from "vue";

import type {FieldInputProps} from "@/shared/ui/form/form.types.ts";

const {
  type = "text",

  className,
  style,
  isFullSize = false,

  label,
  icon,
  description,

  error,

  isError = false,
  isRequired = false,
  isDisabled = false,

  placeholder,
  pattern,

  modelValue,
} = defineProps<FieldInputProps>()


const emit = defineEmits(['update:modelValue']);

function updateValue(event: Event) {
  emit('update:modelValue', (event.target as HTMLInputElement).value);
}


const computedId = computed(() => `input-text-${Math.random().toString(36).substring(2, 10)}`);
const classNames = computed(() => [
  'field-input',
  className,
  {isError: isError || !!error},
  {isRequired: isRequired},
  {isDisabled: isDisabled},
  {isFullSize: isFullSize},
])
</script>

<template>
  <div :class="classNames" :style="style">
    <label class="field-input-label" :for="computedId" v-if="label">
      <b>{{ label }}</b>
      <i class="icon icon-field-isRequired" v-if="isRequired">*</i>
    </label>
    <div class="field-input-wrap">
      <div class="field-input-icon" v-if="icon" v-html="icon"></div>
      <input @input="updateValue"
        :type="type || 'text'"
        :id="computedId"
        :value="modelValue"
        :required="isRequired"
        :disabled="isDisabled"
        :placeholder="placeholder"
        :pattern="pattern"
      />
    </div>
    <div class="field-input-description" v-if="description">{{ description }}</div>
    <div class="field-input-error" v-if="error">{{ error }}</div>
  </div>
</template>
