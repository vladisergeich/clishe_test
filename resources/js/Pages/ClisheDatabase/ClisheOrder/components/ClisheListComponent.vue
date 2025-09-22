<template>
    <div class="p-4 bg-white rounded-lg text-sm">
      <DataTable size="small" :value="clisheOrder.plates" class="w-full text-sm">
        <template #header>
            <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                <span class="text-m font-bold">Характеристики клише</span>
            </div>
        </template>
        <Column field="sequence_number" header="№" style="width: 5%"></Column>
        <Column field="quantity" style="width: 10%">
          <template #header>
            <div class="flex items-center justify-between gap-2">
              <span class="font-bold">Кол-во</span>
              <i class="pi pi-plus cursor-pointer" severity="secondary" size="small" @click="addAllQty()"></i>
            </div>
          </template>
          <template #body="{ data }">
            <InputText
              type="number"
              size="small"
              class="w-full"
              v-if="data.status_id != 1"
              v-model="data.quantity"
              @change="updateClisheOrderPlate(data)"
            />
            <span v-else>{{ data.quantity }}</span>
          </template>
        </Column>
        <Column field="color" header="Краска" style="width: 15%"></Column>
        <Column field="liniature" style="width: 10%">
          <template #header>
            <div class="grid gap-2">
              <span class="font-bold">Линиатура</span>
              <Select 
                size="small" 
                @change="addAllLiniature(data)"
                v-model="allLiniature" 
                :options="liniatures"
                showClear
                optionLabel="name"
                optionValue="id"
              />
            </div>
          </template>
          <template #body="{ data }">
            <Select 
              size="small" 
              @change="updateClisheOrderPlate(data)"
              v-model="data.lineature_id" 
              :options="liniatures"
              showClear
              optionLabel="name"
              optionValue="id"
            />
          </template>
        </Column>
        <Column field="corner" header="Угол" style="width: 10%">
          <template #body="{ data }">
            <Select 
              size="small" 
              @change="updateClisheOrderPlate(data)"
              v-model="data.corner_id" 
              :options="corners"
              showClear
              optionLabel="name"
              optionValue="id"
            />
          </template>
        </Column>
        <Column field="dot" style="width: 10%">
          <template #header>
            <div class="grid gap-2">
              <span class="font-bold">Точка</span>
              <Select 
                size="small" 
                @change="addAllDot(data)"
                v-model="allDot" 
                :options="dots"
                showClear
                optionLabel="name"
                optionValue="id"
              />
            </div>
          </template>
          <template #body="{ data }">
            <Select 
              size="small" 
              @change="updateClisheOrderPlate(data)"
              v-model="data.dot_id"
              showClear  
              :options="dots"
              optionLabel="name"
              optionValue="id"
            />
          </template>
        </Column>
        <Column field="note" header="Примеч." style="width: 30%">
          <template #body="{ data }">
            <Select 
              size="small" 
              @change="updateClisheOrderPlate(data)"
              v-model="data.note"
              showClear 
              editable 
              :options="notes"
              optionLabel="name"
              optionValue="name"
            />
          </template>
        </Column>
        <Column field="super_p" header="Super P+" style="width: 10%">
          <template #body="{ data }">
            <Checkbox 
              size="small" 
              binary  
              v-model="data.super_p"
              @change="updateClisheOrderPlate(data)"
            />
          </template>
        </Column>
        <Column field="quantum" header="Quantum 2%" style="width: 10%">
          <template #body="{ data }">
            <Checkbox 
              size="small" 
              binary 
              v-model="data.quantum"
              @change="updateClisheOrderPlate(data)"
            />
          </template>
        </Column>
        <Column field="reason_id" header="Причина заказа" style="width: 30%">
          <template #body="{ data }">
            <Select 
              size="small" 
              @change="onReasonChange(data)"
              v-model="data.reason_id" 
              :options="reasons"
              showClear
              optionLabel="name"
              optionValue="id"
            />
          </template>
        </Column>
      </DataTable>
    </div>
  </template>
  
<script setup>
import { InputNumber, Button, Column, DataTable, Tabs, TabList, Tab, TabPanel, Dialog, InputText, Checkbox, Popover,Select } from "@danaflex/ui/components";
import { ref, toRefs } from 'vue';
import { router } from '@inertiajs/vue3';
import axios from 'axios';
import { route as routeZiggy } from "ziggy-js";
import { Ziggy } from "@/ziggy.js";
import { useToast } from "primevue/usetoast";


const props = defineProps({
  clisheOrder: Object, 
  liniatures: Array,
  corners: Array,
  dots: Array,
  reasons: Array,
  notes: Array,
});

const { clisheOrder } = toRefs(props); 

const toast = useToast();
const allLiniature = ref(null);
const allDot = ref(null);

const addAllQty = async () => {
  if (!clisheOrder.value?.plates?.length) return

  for (const plate of clisheOrder.value.plates) {
    // если quantity пустое или null – ставим 0 и +1
    plate.quantity = (plate.quantity ?? 0) + 1

    // вызываем обновление
    updateClisheOrderPlate(plate)
  }

  toast.add({
    severity: 'success',
    summary: 'Успех',
    detail: 'Количество увеличено для всех строк',
    life: 3000
  })
}

const addAllLiniature = async () => {
  if (!clisheOrder.value?.plates?.length) return

  for (const plate of clisheOrder.value.plates) {
    // если quantity пустое или null – ставим 0 и +1
    plate.lineature_id = allLiniature.value;

    // вызываем обновление
    updateClisheOrderPlate(plate)
  }

  toast.add({
    severity: 'success',
    summary: 'Успех',
    detail: 'Количество увеличено для всех строк',
    life: 3000
  })
}

const addAllDot = async () => {
  if (!clisheOrder.value?.plates?.length) return

  for (const plate of clisheOrder.value.plates) {
    // если quantity пустое или null – ставим 0 и +1
    plate.dot_id = allDot.value;

    // вызываем обновление
    updateClisheOrderPlate(plate)
  }

  toast.add({
    severity: 'success',
    summary: 'Успех',
    detail: 'Количество увеличено для всех строк',
    life: 3000
  })
}

const onReasonChange = (row) => {
  // если причину очистили (showClear ставит null), то чистим и количество
  if (row.reason_id == null || row.reason_id === undefined) {
    row.quantity = 0; // можно поставить 0, если так удобнее бэку
  }
  updateClisheOrderPlate(row)
}

const updateClisheOrderPlate = async (section) => {
  try {
    const url = routeZiggy('clisheOrderPlates.update', {}, undefined, Ziggy);

    await router.post(url, section, {
      preserveScroll: true,
      preserveState: true,
    });

    toast.add({ severity: 'success', summary: 'Секция обновлена', life: 3000 });

  } catch (error) {
    toast.add({ severity: 'error', summary: 'Ошибка при обновлении секции', life: 3000 });
  }
};

</script>
  