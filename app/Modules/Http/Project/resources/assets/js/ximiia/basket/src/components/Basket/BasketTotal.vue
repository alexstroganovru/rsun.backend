<script setup lang="ts">
import {useBasketStore} from "@/stores/basketStore.tsx"
import {useBasketFormStore} from "@/stores/basketFormStore.tsx";

import Currency from "@/shared/ui/currency/Currency.vue"
import TextLoader from "@/shared/ui/textLoader/TextLoader.vue"


const storeBasket = useBasketStore()
const storeBasketForm = useBasketFormStore()
</script>

<template>
  <div :class="['basket-total', /*{isDisabled: storeAlertList.alertList.count > 0}*/]">
    <div class="basket-total-inner">
      <div class="basket-total-wrap">
        <div class="basket-total-title">Общая стоимость</div>
        <div class="basket-total-text">
          <dl class="basket-total-amount">
            <dt>
              Товары
              <span class="js-basket-total-weight"></span>
            </dt>
            <dd>
              <template v-if="storeBasket.isLoading === false">
                <span>{{ storeBasket.basket?.amounts.products }}</span>
                <Currency v-if="storeBasket.basket?.amounts.currency !== undefined" :currency="storeBasket.basket.amounts.currency" />
              </template>
              <TextLoader :className="'loader'" v-else />
            </dd>
            <template v-if="storeBasket.basket?.amounts.discounts !== undefined && storeBasket.basket.amounts.discounts > 0">
              <dt>Скидка</dt>
              <dd>
                <template v-if="storeBasket.isLoading === false">
                  <span>{{ storeBasket.basket?.amounts.discounts }}</span>
                  <Currency v-if="storeBasket.basket?.amounts.currency !== undefined" :currency="storeBasket.basket.amounts.currency" />
                </template>
                <span class="loader" v-else></span>
              </dd>
            </template>
          </dl>
          <dl class="basket-total-delivery">
            <dt>Доставка</dt>
            <dd>
              <template v-if="storeBasket.isLoading === false">
                <a class="js-delivery-amount-specify" href="javascript:void(0)">уточнять у менеджера</a>
              </template>
              <TextLoader :className="'loader'" :style="'width: 110px; margin-bottom: -5px;'" v-else />
            </dd>
          </dl>
          <dl class="basket-total-total">
            <dt>Итого:</dt>
            <dd>
              <template v-if="storeBasket.isLoading === false">
                <span>{{ storeBasket.basket?.amounts.total }}</span>
                <Currency v-if="storeBasket.basket?.amounts.currency !== undefined" :currency="storeBasket.basket.amounts.currency" />
              </template>
              <TextLoader :className="'loader'" v-else />
            </dd>
          </dl>
        </div>
        <template v-if="storeBasketForm.stage === 2">
          <a class="js-basket-send" href="javascript:void(0)" @click="storeBasketForm.submit">Подтвердить заказ</a>
          <div class="basket-total-agree">
            Нажимая кнопку, я принимаю <a href="#">Пользовательское соглашение</a>
            и условия покупки товаров на сайте, ознакомлен с
            <a href="#">Политикой конфиденциальности</a>, даю согласие
            на обработку персональных данных, использование
            простой электронной подписи и получение информации
            о новинках и акциях и соглашаетесь на получение
            новинок и акций.
          </div>
        </template>
        <template v-else>
          <a class="js-confirm-order" href="javascript:void(0)" @click="storeBasketForm.changeStage(2)">Перейти к оформлению заказа</a>
        </template>
      </div>
    </div>
  </div>
</template>

<style lang="scss" scoped>
.loader { width: 80px; height: 17px; }
</style>
