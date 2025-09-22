<template>
    <div class="w-full text-sm">
      <DataTable :value="clisheOrder.layout_streams" size="small">
        <template #header>
            <div class="flex justify-between items-center w-full">
                <span class="text-l font-bold">Конструктор монтажа</span>
                <Button icon="pi pi-plus" size="small" @click="addStreams()" severity="secondary"/>
            </div>
        </template>
        <Column field="stream_number" header="№ р." class="w-2/12 bg-violet-100"></Column>
        <Column field="item_id" header="ГП" class="w-8/12 bg-violet-100">
            <template #body="slotProps">
                <Select
                v-model="slotProps.data.item_id"
                size="small"
                class="w-full"
                :options="clisheOrder?.items"
                optionLabel="item.code"
                optionValue="item.id"
                placeholder="Выберите значение"
                @change="updateStream(slotProps.data)"
            />
            </template>
        </Column>
        <Column header="R" class="w-2/12 bg-violet-100" style="width: 5%">
          <template #body="slotProps">
            <Checkbox 
              size="small" 
              binary
              v-model="slotProps.data.revers"
              @change="updateStream(slotProps.data)"
            />
          </template>
        </Column>
        <Column class="w-2/12 bg-violet-100">
            <template #body="slotProps">
                <i class="pi pi-trash" style="cursor: pointer;" @click="deleteStream(slotProps.data)"></i>
            </template>
        </Column>
        <template #footer>
            <div class="flex justify-between items-center w-full">
                <DatePicker size="small" showIcon fluid iconDisplay="input" disabled v-model="clisheOrder.layout_date"/>
                <Button label="Верстать" size="small" severity="contrast" @click="sendStreamInfo" />
            </div>
        </template>
      </DataTable>
    </div>
  </template>
  
<script setup>
import { ref, toRefs } from 'vue';
import { DataTable, Button, Column,Dialog,InputNumber,Select,DatePicker, Checkbox } from "@danaflex/ui/components";
import get from "lodash/get";
import { route as routeZiggy } from "ziggy-js";
import { Ziggy } from "@/ziggy.js"
import { router } from '@inertiajs/vue3';
import { useToast } from "primevue/usetoast";

const props = defineProps({
    clisheOrder: Object, 
});

const toast = useToast();

const { clisheOrder } = toRefs(props); 

const validateItems = () => {
  const invalidRows = clisheOrder.value?.items.filter(
    item => !item.status_id
  );

  if (invalidRows.length > 0) {
    toast.add({
      severity: 'error',
      summary: 'Ошибка',
      detail: 'В одном или нескольких ГП не выбран статус',
      life: 4000
    });
    return false;
  }

  return true;
};

const sendStreamInfo = async () => {
    const missingFields = []

    if (!clisheOrder.value.vendor_id) missingFields.push('Поставщик')
    if (!clisheOrder.value.layout_template_id) missingFields.push('Шаблон верстки')
    if (!clisheOrder.value.designer_id) missingFields.push('Дизайнер верстки')
    if (!clisheOrder.value.format_shaft_id) missingFields.push('Форматный вал')
    if (!clisheOrder.value.status_id) missingFields.push('Статус')
    if (!clisheOrder.value.streams_on_plate) missingFields.push('Кол-во ручьев')
    if (!clisheOrder.value.status_id) missingFields.push('Статус заказа')
    if (clisheOrder.value.layout_streams.some(stream => !stream.item_id)) missingFields.push('ручьи заявки')
    if (clisheOrder.value.status.name == 'Изменение макета или текста' && clisheOrder.value.comments.designer_comment == null) missingFields.push('Комментарий дизайнера')

    if (missingFields.length) {
        missingFields.forEach(field => {
            toast.add({ severity: 'error', summary: `Не заполнен ${field}`, life: 3000 })
        })
        return
    }

    if (!validateItems()) return;

    try {
        const url = routeZiggy('clisheOrder.sendStreamInfo', {}, undefined, Ziggy)

        await router.post(url, clisheOrder.value, {
            preserveScroll: true,
            preserveState: true,
        })

        toast.add({ severity: 'success', summary: 'Информация отправлена', life: 3000 })

    } catch (error) {
        toast.add({ severity: 'error', summary: 'Ошибка при отправке информации', life: 3000 })
    }
}


const addStreams = async () => {
  try {
    const url = routeZiggy('layoutConstructor.create', {}, undefined, Ziggy);

    await router.post(url, { qty: 1, clisheOrder: clisheOrder.value }, {
      preserveScroll: true,
      preserveState: true,
    });

    toast.add({ severity: 'success', summary: 'Ручьи добавлены', life: 3000 });

  } catch (error) {
    toast.add({ severity: 'error', summary: 'Ошибка при добавлении ручьев', life: 3000 });
  }
};
  
  
const deleteStream = async (stream) => {
    try {
        const url = routeZiggy('layoutConstructor.destroy', {}, undefined, Ziggy);

        await router.post(url, stream, {
        preserveScroll: true,
        preserveState: true,
        });

        toast.add({ severity: 'success', summary: 'Ручей удален', life: 3000 });

    } catch (error) {
        toast.add({ severity: 'error', summary: 'Ошибка при удалении ручья', life: 3000 });
    }
};

const updateStream = async (stream) => {
  try {
    const url = routeZiggy('layoutConstructor.update', {}, undefined, Ziggy);

    await router.post(url, stream, {
      preserveScroll: true,
      preserveState: true,
    });

    toast.add({ severity: 'success', summary: 'Ручей обновлен', life: 3000 });

  } catch (error) {
    toast.add({ severity: 'error', summary: 'Ошибка при обновлении ручья', life: 3000 });
  }
};
</script>

<style scoped>
.p-datatable-footer {
    background-color: #f3e8ff !important;
}

.p-datatable-header {
  background-color: #f3e8ff !important;
}
</style>
  