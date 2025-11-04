<script setup lang="ts">
import {computed} from "vue";

import type {FieldCheckboxProps} from "@/shared/ui/form/form.types.ts";

const {
  className,
  style,

  label,

  error,

  isError = false,
  isDisabled = false,

  modelValue = false,
} = defineProps<FieldCheckboxProps>()


const emit = defineEmits(['update:modelValue']);

const toggleValue = () => {
  if (!isDisabled) emit('update:modelValue', !modelValue);
};


const computedId = computed(() => `input-checkbox-${Math.random().toString(36).substring(2, 10)}`);
const classNames = computed(() => ['field-checkbox', className, {isError: isError || !!error}, {isDisabled: isDisabled}])
</script>

<template>
  <div :class="classNames" :style="style">
    <div class="field-checkbox-wrap">
      <input @change="toggleValue"
        :id="computedId"
        type="checkbox"
        :disabled="isDisabled"
        :checked="modelValue"
      />
      <label :for="computedId">
        <span class="field-checkbox-icon">
          <i class="icon icon-checkbox-unCheck"></i>
          <i class="icon icon-checkbox-check"></i>
          <i class="icon icon-checkbox-hover"></i>
        </span>
        {{ label }}
      </label>
    </div>
    <div class="field-checkbox-error" v-if="error">{{ error }}</div>
  </div>
</template>
