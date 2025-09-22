<template>
  <div class="flex gap-4 p-4 bg-white rounded-lg text-sm">
    <DataTable size="small" :value="montages" class="w-full text-sm">
      <template #header>
        <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
          <span class="text-m font-bold">Монтаж/Демонтаж</span>
          <Button icon="pi pi-plus" class="cursor-pointer" @click="addRow" />
        </div>
      </template>

      <!-- order_number -->
      <Column field="order_number" header="Партия" headerClass="bg-violet-50">
        <template #body="{ data }">
          <InputText size="small" class="w-full" v-model="data.order_number" @change="updateMontage(data)" />
        </template>
      </Column>

      <!-- montage_date -->
      <Column field="montage_date" header="Дата монтажа" headerClass="bg-violet-50">
        <template #body="{ data }">
          <DatePicker size="small" class="w-full" v-model="data.montage_date" dateFormat="dd.mm.yy" fluid iconDisplay="input" @change="updateMontage(data)"/>
        </template>
      </Column>

      <!-- montage_shift -->
      <Column field="montage_shift" header="Смена (монтаж)" headerClass="bg-violet-50" style="width: 5%">
        <template #body="{ data }">
          <InputText size="small" class="w-full" v-model="data.montage_shift" @change="updateMontage(data)" />
        </template>
      </Column>

      <!-- montage_user -->
      <Column field="montage_user" header="Монтировал" headerClass="bg-violet-50">
        <template #body="{ data }">
          <InputText size="small" class="w-full" v-model="data.montage_user" @change="updateMontage(data)" />
        </template>
      </Column>

      <!-- montage_note -->
      <Column field="montage_note" header="Примеч. (монтаж)" headerClass="bg-violet-50">
        <template #body="{ data }">
          <InputText size="small" class="w-full" v-model="data.montage_note" @change="updateMontage(data)" />
        </template>
      </Column>

      <!-- dismantling_date -->
      <Column field="dismantling_date" header="Дата демонтажа" headerClass="bg-violet-50">
        <template #body="{ data }">
          <DatePicker size="small" class="w-full" v-model="data.dismantling_date" dateFormat="dd.mm.yy" fluid iconDisplay="input" @change="updateMontage(data)"/>
        </template>
      </Column>

      <!-- dismantling_shift -->
      <Column field="dismantling_shift" header="Смена (демонтаж)" headerClass="bg-violet-50" style="width: 5%">
        <template #body="{ data }">
          <InputText size="small" class="w-full" v-model="data.dismantling_shift" @change="updateMontage(data)" />
        </template>
      </Column>

      <!-- dismantling_user -->
      <Column field="dismantling_user" header="Демонтировал" headerClass="bg-violet-50">
        <template #body="{ data }">
          <InputText size="small" class="w-full" v-model="data.dismantling_user" @change="updateMontage(data)" />
        </template>
      </Column>

      <!-- dismantling_note -->
      <Column field="dismantling_note" header="Примеч. (демонтаж)" headerClass="bg-violet-50">
        <template #body="{ data }">
          <InputText size="small" class="w-full" v-model="data.dismantling_note" @change="updateMontage(data)" />
        </template>
      </Column>

      <!-- place -->
      <Column field="place" header="Ячейка / Место" headerClass="bg-violet-50">
        <template #body="{ data }">
          <InputText size="small" class="w-full" v-model="data.place" @change="updateMontage(data)" />
        </template>
      </Column>

      <!-- comment -->
      <Column field="comment" header="Коммент." headerClass="bg-violet-50">
        <template #body="{ data }">
          <InputText size="small" class="w-full" v-model="data.comment" @change="updateMontage(data)" />
        </template>
      </Column>

      <!-- actions -->
      <Column header="Действия" headerClass="bg-violet-50" style="width: 80px">
        <template #body="{ data }">
          <div class="flex items-center gap-2 justify-end">
            <Button icon="pi pi-trash" severity="danger" text @click="deleteMontage(data)" />
          </div>
        </template>
      </Column>
    </DataTable>
  </div>
</template>

<script setup>
import { ref, toRefs, watch, nextTick } from 'vue';
import { Column, DataTable, InputText, Button, DatePicker } from "@danaflex/ui/components";
import { router } from '@inertiajs/vue3';
import { route as routeZiggy } from "ziggy-js";
import { Ziggy } from "@/ziggy.js";
import { useToast } from "primevue/usetoast";

const props = defineProps({
  clisheOrder: { type: Object, required: true }, // ожидаем clisheOrder.montages
});

const { clisheOrder } = toRefs(props);
const toast = useToast();

// Локальная копия, чтобы мгновенно видеть добавления/удаления
const montages = ref([...(clisheOrder.value?.montages ?? [])]);

// Если props обновятся извне — синхронизируем
watch(
  () => clisheOrder.value?.montages,
  (list) => { montages.value = [...(list ?? [])]; },
  { deep: true }
);

const addRow = async () => {
  try {
    const url = routeZiggy('clisheMontages.create', {}, undefined, Ziggy);

    await router.post(url, {clisheOrder: clisheOrder.value }, {
      preserveScroll: true,
      preserveState: true,
    });

    toast.add({ severity: 'success', summary: 'Строка добавлена', life: 3000 });

  } catch (error) {
    toast.add({ severity: 'error', summary: 'Ошибка при добавлении строки', life: 3000 });
  }
};

const updateMontage = async (row) => {
  try {
    const url = routeZiggy('clisheMontages.update', {}, undefined, Ziggy);

    await router.post(url, row, {
      preserveScroll: true,
      preserveState: true,
    });

    toast.add({ severity: 'success', summary: 'Строка обновлена', life: 3000 });

  } catch (error) {
    toast.add({ severity: 'error', summary: 'Ошибка при обновлении строки', life: 3000 });
  }
};

const deleteMontage = async (row) => {
    try {
        const url = routeZiggy('clisheMontages.destroy', {}, undefined, Ziggy);

        await router.post(url, {montage: row, clisheOrder: clisheOrder.value}, {
          preserveScroll: true,
          preserveState: true,
        });

        toast.add({ severity: 'success', summary: 'Монтаж удален', life: 3000 });

    } catch (error) {
        toast.add({ severity: 'error', summary: 'Ошибка при удалении монтажа', life: 3000 });
    }
};

</script>
