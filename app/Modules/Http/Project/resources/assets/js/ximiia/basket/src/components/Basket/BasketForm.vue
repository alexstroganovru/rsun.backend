<script setup lang="ts">
import {useBasketFormStore} from "@/stores/basketFormStore.tsx"

import {BasketFormTypeEnum} from "@/components/Basket/basket.types.ts"

import BasketTitle from "./ui/BasketTitle.vue"

import FormGroup from "@/shared/ui/form/FormGroup.vue"
import FieldInput from "@/shared/ui/form/FieldInput.vue"
import FieldCheckbox from "@/shared/ui/form/FieldCheckbox.vue"
import FieldNumber from "@/shared/ui/form/FieldNumber.vue";


const store = useBasketFormStore()
</script>

<template>
  <BasketTitle>
    Оформление заказа
    <a href="javascript:void(0)" @click="store.changeStage(1)">к списку товаров</a>
  </BasketTitle>
  <section class="basket-form">
    <div class="basket-form-inner">
      <div class="basket-form-tab">
        <nav class="basket-form-tab-nav">
          <ul class="basket-form-tab-menu">
            <li :class="[{isActive: store.fields.type === BasketFormTypeEnum.PHYSICAL}]">
              <a href="javascript:void(0)" @click="store.changeType(BasketFormTypeEnum.PHYSICAL)">Физлицо</a>
              <i class="_left"></i><i class="_right"></i>
            </li>
            <li :class="[{isActive: store.fields.type === BasketFormTypeEnum.JURIDICAL}]">
              <a href="javascript:void(0)" @click="store.changeType(BasketFormTypeEnum.JURIDICAL)">Юрлицо/ИП</a>
              <i class="_left"></i><i class="_right"></i>
            </li>
          </ul>
        </nav>
        <section class="basket-form-tab-content">
          <form method="POST" class="basket-form-wrap isActive">
            <FormGroup>
              <FieldInput v-model="store.fields.contact.name"
                label="ФИО:"
                placeholder="Укажите как в паспорте"
                :isError="!!store.getFieldError('contact.name')"
              />
              <FieldInput v-model="store.fields.contact.phone"
                type="tel"
                label="Телефон:"
                icon='<i class="icon icon-field-phone"></i>'
                placeholder="+7 (___) ___-__-__"
                pattern="\+7 \(\d{3}\) \d{3}-\d{2}-\d{2}"
                :isError="!!store.getFieldError('contact.phone')"
                :isRequired="true"
              />
              <FieldInput v-model="store.fields.contact.email"
                type="email"
                label="E-mail:"
                icon='<i class="icon icon-field-email"></i>'
                description="На e-mail придет информация о заказе"
                :isError="!!store.getFieldError('contact.email')"
              />
            </FormGroup>
            <template v-if="store.fields.type === BasketFormTypeEnum.PHYSICAL">
              <FieldCheckbox v-model="store.fields.contact.selfEmployed"
                label="Я зарегистрирован как самозанятое лицо"
                :isError="!!store.getFieldError('contact.selfEmployed')"
              />
            </template>
            <template v-else-if="store.fields.type === BasketFormTypeEnum.JURIDICAL">
              <div class="basket-form-subtitle">Данные организации</div>
              <FieldInput v-model="store.fields.searchCompany"
                label="Наименование организации или ИНН:"
                :isFullSize="true"
                v-if="false"
              />
              <FormGroup :style="'width: 66.3334%'">
                <FieldNumber v-model="store.fields.company.inn"
                  label="ИНН:"
                  :isError="!!store.getFieldError('company.inn')"
                  :isRequired="true"
                />
                <FieldNumber v-model="store.fields.company.ogrn"
                  label="ОГРН:"
                  :isError="!!store.getFieldError('company.ogrn')"
                />
              </FormGroup>
              <FieldInput v-model="store.fields.company.address"
                label="Юридический адрес:"
                :isError="!!store.getFieldError('company.address')"
                :isFullSize="true"
              />
            </template>
          </form>
        </section>
      </div>
    </div>
  </section>
</template>
