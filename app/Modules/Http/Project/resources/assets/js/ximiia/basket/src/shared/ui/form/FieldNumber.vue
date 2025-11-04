<script setup lang="ts">
import type {FieldNumberProps} from "@/shared/ui/form/form.types.ts";
import FieldInput from "@/shared/ui/form/FieldInput.vue";

defineEmits(['update:modelValue']);

const props = defineProps<FieldNumberProps>()

const classNames = ['field-number', props.className, {withoutButtons: !props?.witButtons}]
</script>

<template>
  <FieldInput
    v-bind="props"
    :type="'number'"
    :className="classNames"
    :modelValue="modelValue"
    @update:modelValue="$emit('update:modelValue', Number($event))"
  />
</template>
