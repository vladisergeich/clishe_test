<template>
  <div class="bg-white p-4 rounded-lg space-y-4">
    <!-- Навигация и описание -->
    <div class="grid grid-cols-12 gap-4 items-end">
      <div class="col-span-8 flex gap-1.5">
        <Button icon="pi pi-angle-double-left" size="small" outlined severity="secondary" @click="navigateOrder('first')"/>
        <Button icon="pi pi-chevron-left" size="small" outlined severity="secondary" @click="navigateOrder('prev')"/>
        <Select size="small" class="w-full" showButtons buttonLayout="horizontal"
          :options="clisheOrders" :optionLabel="formatOptionLabel" :optionValue="'id'" :modelValue="clisheOrder?.id" @update:modelValue="changeOrder($event)">
        </Select>
        <Button icon="pi pi-chevron-right" size="small" outlined severity="secondary" @click="navigateOrder('next')"/>
        <Button icon="pi pi-angle-double-right" size="small" outlined severity="secondary" @click="navigateOrder('last')"/>
      </div>
      <div class="col-span-4">
        <label class="block text-sm font-medium mb-1">Описание</label>
        <InputText size="small" class="w-full" :value="clisheOrder?.note || ''" disabled placeholder="Описание заказа"/>
      </div>
    </div>
    <!-- Основная информация -->
    <div class="grid grid-cols-3 gap-4">
      <div>
        <label class="block text-sm font-medium mb-1">Партия</label>
        <InputText 
          size="small" 
          class="w-full"
          :value="clisheOrder?.order?.order_number || ''"
          disabled
          placeholder="Номер партии"
        />
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">Статус</label>
        <InputText 
          size="small" 
          class="w-full"
          :value="clisheOrder?.status?.name || ''"
          disabled
          placeholder="Статус заказа"
        />
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">Состояние</label>
        <InputText 
          size="small" 
          class="w-full"
          :value="clisheOrder?.condition?.name || ''"
          disabled
          placeholder="Состояние заказа"
        />
      </div>
    </div>
    <!-- Дополнительная информация -->
    <div class="grid grid-cols-4 gap-4">
      <div>
        <label class="block text-sm font-medium mb-1">Поставщик</label>
        <InputText 
          size="small" 
          class="w-full"
          :value="clisheOrder?.vendor?.name || ''"
          disabled
          placeholder="Название поставщика"
        />
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">Форматный вал</label>
        <InputText 
          size="small" 
          class="w-full"
          :value="clisheOrder?.shaft_format?.name || ''"
          disabled
          placeholder="Тип вала"
        />
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">Кол-во красок</label>
        <InputText 
          size="small" 
          class="w-full"
          :value="clisheOrder?.colors_quantity || ''"
          disabled
          placeholder="Количество"
        />
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">Кол-во клише</label>
        <InputText 
          size="small" 
          class="w-full"
          :value="clisheOrder?.clishe_quantity || ''"
          disabled
          placeholder="Количество"
        />
      </div>
    </div>
    <!-- Даты -->
    <div class="grid grid-cols-2 gap-4">
      <div>
        <label class="block text-sm font-medium mb-1">Дата прихода</label>
        <InputText 
          size="small"
          class="w-full"
          :value="clisheOrder?.arrival_date || ''" 
          dateFormat="dd.mm.yy"
          type="date" 
          disabled
          placeholder="Дата"
        />
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">Время прихода</label>
        <InputText 
          size="small" 
          class="w-full"
          :value="clisheOrder?.arrival_time || ''"
          disabled
          placeholder="Время"
        />
      </div>
    </div>
    <!-- Комментарии -->
    <div class="grid grid-cols-1 gap-4">
      <div>
        <label class="block text-sm font-medium mb-1">Комментарий клишеделам</label>
        <Textarea 
          class="w-full" 
          size="small" 
          rows="3" 
          :value="clisheOrder?.comments?.clishe_comment || ''" 
          disabled
          placeholder="Комментарий для клишеделов"
        />
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">Обратная связь</label>
        <Textarea 
          class="w-full" 
          size="small" 
          rows="3" 
          :value="clisheOrder?.comments?.feedback || ''" 
          disabled
          placeholder="Обратная связь от производства"
        />
      </div>
    </div>
    <!-- Таблицы -->
    <div class="space-y-4">
      <div>
        <DataTable size="small" :value="clisheOrder?.items || []" class="w-full">
          <template #header>
              <div class="flex items-center gap-2 py-2">
                  <span class="text-lg font-semibold">Ручьи заказа</span>
              </div>
          </template>
          <Column field="item.code" header="Код ГП" headerClass="bg-violet-50" class="text-sm"></Column>
          <Column field="item.brand" header="Бренд" headerClass="bg-violet-50" class="text-sm"></Column>
          <Column field="item.description" header="Название" headerClass="bg-violet-50" class="text-sm"></Column>
          <Column field="streams_quantity" header="Кол-во" headerClass="bg-violet-50" class="text-sm"></Column>
        </DataTable>
      </div>
      
      <div>
        <DataTable size="small" :value="clisheOrder?.plates || []" class="w-full">
          <template #header>
              <div class="flex items-center gap-2 py-2">
                  <span class="text-lg font-semibold">Характеристики клише</span>
              </div>
          </template>
          <Column field="sequence_number" header="№" style="width: 5%" class="text-sm"></Column>
          <Column field="quantity" header="Кол-во" style="width: 10%" class="text-sm"></Column>
          <Column field="color" header="Краска" class="text-sm"></Column>
          <Column field="note" header="Примеч." class="text-sm"></Column>
          <Column field="reason_id" header="Причина заказа" class="text-sm"></Column>
        </DataTable>
      </div>
    </div>
  </div>
</template>
  
<script setup>
import { router } from '@inertiajs/vue3';
import { InputText, Button, DataTable, Column, Select, Textarea } from "@danaflex/ui/components";
import { computed, toRefs } from 'vue';
import { useToast } from "primevue/usetoast";

const props = defineProps({
    clisheOrders: Array,
    clisheOrder: Object,
});

const toast = useToast();
const { clisheOrder } = toRefs(props); 

const changeOrder = (id) => {
  router.visit(`${id}`, {
    preserveScroll: true,
    preserveState: true,
    onError: (errors) => {
      // Laravel вернёт 404, но Inertia пробросит это сюда
      toast.add({
        severity: 'warn',
        summary: 'Ошибка',
        detail: `Заказ с id=${id} не найден`,
        life: 3000
      });
    }
  });
};

const currentIndex = computed(() => {
  return props.clisheOrders.findIndex(o => o.id === clisheOrder.value.id);
});


const navigateOrder = (action) => {
  let targetIndex = currentIndex.value;

  if (action === 'first') {
    targetIndex = 0;
  } 
  else if (action === 'last') {
    targetIndex = props.clisheOrders.length - 1;
  } 
  else if (action === 'prev' && targetIndex > 0) {
    targetIndex -= 1;
  } 
  else if (action === 'next' && targetIndex < props.clisheOrders.length - 1) {
    targetIndex += 1;
  }

  if (targetIndex !== -1) {
    changeOrder(props.clisheOrders[targetIndex].id);
  }
};

const formatOptionLabel = (clisheOrder) => {
    const paddedSequence = String(clisheOrder.sequence_number).padStart(2, '0');
    return `${clisheOrder.macro_order_id}-${paddedSequence}`;
};

</script>

<style>
.p-dropdown {
  user-select: text;
}

.p-dropdown-label {
  cursor: text;
}
</style>