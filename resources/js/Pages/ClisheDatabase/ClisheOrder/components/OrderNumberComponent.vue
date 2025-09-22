<template>
  <div class="grid gap-3">
    <div class="flex gap-4 text-sm">
      <div class="w-[25%]">
        <label>Партия</label>
        <InputGroup>
          <InputText 
            size="small" 
            v-model="orderNumber" 
            :class="{ 'border-red-500': isError }" 
            placeholder="Введите партию" 
          />
          <Button 
            size="small" 
            icon="pi pi-chevron-right" 
            @click="saveOrder" 
          />
        </InputGroup>
      </div>
      <div class="flex gap-4 w-[75%]">
        <div class="w-[50%]">
          <label>Статус</label>
          <Select 
              size="small" 
              class="w-full" 
              v-model="clisheOrder.status_id" 
              :options="statuses"
              optionLabel="name"
              optionValue="id"
              placeholder="Выберите значение"
              @change="updateValue"
              :class="{ 'border border-red-500': !clisheOrder.status_id }"
            />
        </div>
        <div class="w-[50%]">
          <label>Состояние</label>
          <Select 
              size="small" 
              class="w-full" 
              v-model="clisheOrder.condition_id" 
              :options="conditions"
              optionLabel="name"
              optionValue="id"
              placeholder="Выберите значение"
              @change="updateValue"
            />
        </div>
      </div>
    </div>
    <div class="flex gap-4 text-sm">
      <div class="w-[40%]">
        <label class="block mb-2">Профиль</label>
        <Select 
          size="small" 
          class="w-full" 
          v-model="clisheOrder.profile_id" 
          :options="profiles"
          optionLabel="code"
          optionValue="id"
          placeholder="Выберите значение"
          @change="updateValue"
          :disabled="!clisheOrder.experiment"
          filter
          />
      </div>
      <div class="w-[60%]">
        <label class="block mb-2">Описание</label>
        <InputText size="small"  class="w-full" :value="clisheOrder?.note" @change="updateValue"/>
      </div>
    </div>
  </div>
</template>

<script setup>
import { InputText, Select, Button, InputGroup } from "@danaflex/ui/components";
import { toRefs, ref, computed, watch } from 'vue';
import { useToast } from "primevue/usetoast";
import { route as routeZiggy } from "ziggy-js";
import { Ziggy } from "@/ziggy.js";
import axios from 'axios';
import { router } from '@inertiajs/vue3';

const props = defineProps({
    clisheOrder: Object,
    conditions: Array,
    statuses: Array,
    profiles: Array,
});

const toast = useToast();
const { clisheOrder } = toRefs(props); 
const { conditions } = toRefs(props);

const orderNumber = ref(clisheOrder.value?.order?.order_number ?? "");
const isError = ref(false); 

const emit = defineEmits(["update:clisheOrder"]);

const updateValue = (newValue, key) => {
  emit("update:clisheOrder");
};

watch(() => clisheOrder.value?.order?.order_number, (newVal) => {
  orderNumber.value = newVal;
});


const saveOrder = async () => {
  try {
    const url = routeZiggy('order.saveOrder', {}, undefined, Ziggy);

    router.post(url, { clisheOrder: clisheOrder.value, orderNumber: orderNumber.value }, {
      preserveScroll: true,
      preserveState: true,

      onSuccess: () => { 
        isError.value = false;
        toast.add({ severity: 'success', summary: 'Партия загружена', life: 3000 });
      },

      onError: (errors) => {
        isError.value = true;

        const msg =
          errors?.orderNumber || errors?.error || 'Ошибка при загрузке заказа';

        toast.add({ severity: 'error', summary: msg, life: 3000 });
      }
    });
  } catch (error) {
    console.error(error);
    toast.add({ severity: 'error', summary: 'Неизвестная ошибка', life: 3000 });
  }
};


</script>