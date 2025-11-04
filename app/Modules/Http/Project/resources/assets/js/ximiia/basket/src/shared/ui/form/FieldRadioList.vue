<script setup lang="ts">
import {computed} from "vue";

import FieldRadio from "@/shared/ui/form/FieldRadio.vue";
import type {FieldRadioListProps} from "@/shared/ui/form/form.types.ts";


const {
  options,

  className,
  style,

  label,
  description,

  error,

  isError = false,
  isRequired = false,
  isDisabled = false,

  modelValue,
} = defineProps<FieldRadioListProps>()


const emit = defineEmits(['update:modelValue']);


const classNames = computed(() => [
  'field-radio-list',
  className,
  {isError: isError || !!error},
  {isRequired: isRequired},
  {isDisabled: isDisabled},
])
</script>

<template>
  <div :class="classNames" :style="style">
    <div class="field-radio-list-inner">
      <div class="field-radio-list-label" v-if="label">{{ label }}</div>
      <div class="field-radio-list-wrap">
        <FieldRadio v-for="(option, index) in options"
          :key="index"
          :label="option.label || option.value"
          :value="option.value"
          :isDisabled="isDisabled || option.isDisabled"

          :modelValue="modelValue"
          @update:modelValue="emit('update:modelValue', $event)"
        />
      </div>
      <div class="field-radio-list-description" v-if="description">{{ description }}</div>
      <div class="field-radio-list-error" v-if="error">{{ error }}</div>
    </div>
  </div>
</template>
