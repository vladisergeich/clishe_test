<template>
    <div class="grid gap-2">
      <div class="grid grid-cols-2 gap-4 p-4 bg-white rounded-lg text-sm">
        <div class="col-span-1">
          <label class="block mb-2">ОКВиД</label>
          <InputNumber
            size="small"
            v-if="macroOrder"
            v-model="selectedMacroOrderId "
            @update:modelValue="showMacroOrder"
            class="w-full"
            showButtons
            :useGrouping="false"
            buttonLayout="horizontal"
          >
            <template #decrementbuttonicon>
              <span class="pi pi-chevron-left" />
            </template>
            <template #incrementbuttonicon>
              <span class="pi pi-chevron-right" />
            </template>
          </InputNumber>
        </div>
    
        <div class="col-span-1 flex items-end">
          <Button size="small" label="Посмотреть историю" class="w-full" severity="secondary" @click="showStory = true" raised />
        </div>
    
        <Dialog v-model:visible="showStory" class="w-[90%]" header="История Оквид" :modal="true">
          <DataTable size="small" :value="clisheOrders" class="w-full text-sm">
            <Column header="№ Оквид">
              <template #body="{ data }">
                  {{ formatOptionLabel(data) }}
              </template>
            </Column>
            <Column field="order.order_number" header="Партия"></Column>
            <Column field="clishe_request_date" header="Дата заявки"></Column>
            <Column field="condition.name" header="Состояние"></Column>
            <Column field="status.name" header="Статус"></Column>
            <Column field="profile.code" header="Стандарт печати"></Column>
            <Column field="layout_template.name" header="Шаблон верстки"></Column>
            <Column field="note" header="Название"></Column>
            <Column field="order.designer_name" header="Дизайнер"></Column>
            <Column field="designer.name" header="Верстка"></Column>
            <Column field="vendor.name" header="Поставщик"></Column>
            <Column field="shaft_format.name" header="Вал"></Column>
            <Column header="Лин."></Column>
          </DataTable>
        </Dialog>
      </div>
      <div class="grid w-full p-4 bg-white rounded-lg text-sm">
        <div class="grid w-full">
          <label class="block mb-2">Клиент</label>
          <InputText size="small" :value="macroOrder?.customer?.name" class="w-full" disabled />
        </div>
      </div>
    </div>
  </template>
  
<script setup>
import { storeToRefs } from 'pinia';
import { computed, toRefs, ref, watch } from 'vue';
import { InputNumber, InputText, Button,Dialog, DataTable, Column } from "@danaflex/ui/components";
import { router } from '@inertiajs/vue3';
import { useToast } from "primevue/usetoast";
  
const props = defineProps({
    macroOrder: Object,
    clisheOrders: Array,
});

const { macroOrder } = toRefs(props);
const toast = useToast();

const selectedMacroOrderId = ref(macroOrder.value?.id || null);

const showStory = ref(false);

const formatOptionLabel = (clisheOrder) => {
    const paddedSequence = String(clisheOrder.sequence_number).padStart(2, '0');
    return `${clisheOrder.macro_order_id}-${paddedSequence}`;
};

const showMacroOrder = async () => {
  try {
    router.get(`/macro-orders/${selectedMacroOrderId.value}`, {}, {
      preserveScroll: true,
      preserveState: true,

      onError: (errors) => {
        isError.value = true;

        const msg = "Макро заказ не найден";

        toast.add({ severity: 'error', summary: msg, life: 3000 });
      }
    });
  } catch (error) {
    console.error(error);
    toast.add({ severity: 'error', summary: 'Неизвестная ошибка', life: 3000 });
  }
};


watch(
  () => macroOrder.value?.id,
  (newId) => {
    selectedMacroOrderId.value = newId;
  }
);

watch(
  () => page.props.flash?.error,
  (msg) => {
    if (msg) {
      toast.add({ severity: 'error', summary: msg, life: 3000 });
    }
  },
  { immediate: true }
);
</script>
  