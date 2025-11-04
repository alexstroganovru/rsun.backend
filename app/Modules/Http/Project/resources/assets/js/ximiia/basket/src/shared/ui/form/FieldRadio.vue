<script setup lang="ts">
import {computed} from "vue";

import type {FieldRadioProps} from "@/shared/ui/form/form.types.ts";

const {
  className,
  style,

  label,
  value,

  isDisabled = false,

  modelValue,
} = defineProps<FieldRadioProps>()


const emit = defineEmits(['update:modelValue']);

const updateValue = () => {
  if (!isDisabled) emit('update:modelValue', value)
};


const computedId = computed(() => `input-radio-${Math.random().toString(36).substring(2, 10)}`);
const classNames = computed(() => ['field-radio', className, {isDisabled: isDisabled}])
</script>

<template>
  <div :class="classNames" :style="style">
    <div class="field-radio-wrap">
      <input @change="updateValue"
        type="radio"
        :id="computedId"
        :disabled="isDisabled"
        :checked="modelValue === value"
      />
      <label :for="computedId">
        <span class="field-radio-icon">
          <i class="icon icon-radio-unCheck"></i>
          <i class="icon icon-radio-check"></i>
          <i class="icon icon-radio-hover"></i>
        </span>
        {{ label }}
      </label>
    </div>
  </div>
</template>
