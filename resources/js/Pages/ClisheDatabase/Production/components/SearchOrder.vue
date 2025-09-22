<template>
    <div>
        <InputGroup>
            <InputText 
            size="small" 
            v-model="localSearch" 
            placeholder="Введите значение" 
            />
            <Button 
            size="small" 
            icon="pi pi-search" 
            @click="searchOrder" 
            />
        </InputGroup>
        <DataTable :value="results" v-if="results.length > 0">
           <Column header="ОКВиД" style="min-width: 10em">
                <template #body="slotProps">
                    <Button @click="visitOrder(slotProps.data)" link>
                        {{ slotProps.data.okvid_number }}
                    </Button>
                </template>
            </Column>
            <Column field="order.order_number" header="Заказ"></Column>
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
    </div>
  </template>
  
  <script setup>
  import { ref, watch } from 'vue';
  import { DataTable, InputText, Column,InputGroup,Button } from "@danaflex/ui/components";
  import { router } from '@inertiajs/vue3';
  
  const props = defineProps({
    mode: String,
    search: String,
    results: Array,
  });
  
  const emit = defineEmits(['update:search']);
  
  const localSearch = ref(props.search);
  
  const searchOrder = () => {
    emit('update:search', localSearch.value, props.mode);
  };


  const CLISHE_BASE = import.meta.env.VITE_CLISHE_BASE_URL ?? 'https://clishe.danaflex.ru';

  const visitOrder = (order, { newTab = false } = {}) => {
      const url = `${CLISHE_BASE}/macro-orders/${order.macro_order_id}/clishe-orders/${order.id}`;

      if (newTab) {
        window.open(url, '_blank', 'noopener,noreferrer'); // в новой вкладке
      } else {
        window.location.assign(url); // обычный GET-переход в этой вкладке
      }
  };


  </script>