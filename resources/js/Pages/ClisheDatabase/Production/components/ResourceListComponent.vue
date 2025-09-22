<template>
  <div class="flex gap-4 p-4 bg-white rounded-lg text-sm w-full">
    <div class="w-full">
      <div class="flex items-center justify-between mb-2">
        <span class="text-m font-bold">Ресурсы (все ОКВиД макро-заказа)</span>
        <div class="flex items-center gap-2">
          <Button size="small" label="Добавить текущий ОКВиД" icon="pi pi-plus" @click="addForCurrentOkvid" />
        </div>
      </div>

      <template v-if="flattenedPlates.length === 0">
        <div class="text-gray-500">Нет пластин с количеством &gt; 0</div>
      </template>
      <DataTable v-else size="small" :value="flattenedPlates" class="w-full text-sm" dataKey="rowKey" v-model:expandedRows="expandedRows">
        <Column expander style="width: 3rem" headerClass="bg-violet-50" />
        <Column field="okvid_number" header="ОКВиД" headerClass="bg-violet-50" style="width: 12%" />
        <Column field="sequence_number" header="№ пластины" headerClass="bg-violet-50" style="width: 8%" />
        <Column field="color" header="Краска" headerClass="bg-violet-50" />
        <Column field="quantity" header="Кол-во" headerClass="bg-violet-50" style="width: 10%" />
        <Column header="Действия" headerClass="bg-violet-50" style="width: 14%">
          <template #body="{ data }">
            <div class="flex items-center gap-2">
              <Button size="small" icon="pi pi-plus" text @click="addResourceRow(data)" />
            </div>
          </template>
        </Column>
        <template #expansion="{ data: plate }">
          <div class="px-6 py-2 bg-violet-50/20 rounded">
            <DataTable size="small" :value="plate.resource_clishes || []" class="w-full text-xs">
              <template #header>
                <div class="flex items-center gap-2 py-1">
                  <span class="font-medium">Ресурсы пластины № {{ plate.sequence_number }}</span>
                </div>
              </template>
              <Column field="sequence_number" header="№" headerClass="bg-violet-50" style="width: 6%" />
              <Column field="order_number" header="Партия" headerClass="bg-violet-50" style="width: 16%">
                <template #body="{ data: res }">
                  <InputText size="small" class="w-full" v-model="res.order_number" @change="updateResource(res)" />
                </template>
              </Column>
              <Column field="edition" header="Тираж" headerClass="bg-violet-50" style="width: 12%">
                <template #body="{ data: res }">
                  <InputText size="small" class="w-full" v-model.number="res.edition" @change="updateResource(res)" />
                </template>
              </Column>
              <Column field="edition_date" header="Дата тиража" headerClass="bg-violet-50" style="width: 16%">
                <template #body="{ data: res }">
                  <DatePicker size="small" class="w-full" v-model="res.edition_date" dateFormat="dd.mm.yy" fluid iconDisplay="input" @change="updateResource(res)"/>
                </template>
              </Column>
              <Column header="Действия" headerClass="bg-violet-50" style="width: 10%">
                <template #body="{ data: res }">
                  <div class="flex items-center gap-2 justify-end">
                    <Button icon="pi pi-trash" severity="danger" text @click="deleteResource(res)" />
                  </div>
                </template>
              </Column>
            </DataTable>
          </div>
        </template>
      </DataTable>
    </div>
  </div>
</template>

<script setup>
import { computed, toRefs } from 'vue';
import { Column, DataTable, InputText, Button, DatePicker } from "@danaflex/ui/components";
import { router } from '@inertiajs/vue3';
import { route as routeZiggy } from "ziggy-js";
import { Ziggy } from "@/ziggy.js";
import { useToast } from "primevue/usetoast";

const props = defineProps({
  clisheOrder: { type: Object, required: false, default: null },
  clisheOrders: { type: Array, required: false, default: () => [] },
});

const { clisheOrder, clisheOrders } = toRefs(props);
const toast = useToast();

const flattenedPlates = computed(() => {
  const list = (clisheOrders.value && clisheOrders.value.length ? clisheOrders.value : (clisheOrder.value ? [clisheOrder.value] : []));
  return list.flatMap(order => (order.plates || [])
    .filter(p => (p.quantity || 0) > 0)
    .map(p => ({
      ...p,
      okvid_number: order.okvid_number,
      rowKey: `${order.id}-${p.id}`,
    }))
  );
});

const addForCurrentOkvid = async () => {
  try {
    const url = routeZiggy('resourceClishes.createForCurrentOkvid', {}, undefined, Ziggy);
    await router.post(url, { clisheOrder: clisheOrder.value }, { preserveScroll: true, preserveState: true });
    toast.add({ severity: 'success', summary: 'Добавлены строки по всем пластинам', life: 3000 });
  } catch (e) {
    toast.add({ severity: 'error', summary: 'Ошибка при добавлении', life: 3000 });
  }
};

const addResourceRow = async (plate) => {
  try {
    const url = routeZiggy('resourceClishes.create', {}, undefined, Ziggy);
    await router.post(url, { plate_id: plate.id }, { preserveScroll: true, preserveState: true });
    toast.add({ severity: 'success', summary: 'Строка ресурса добавлена', life: 3000 });
  } catch (e) {
    toast.add({ severity: 'error', summary: 'Ошибка при добавлении ресурса', life: 3000 });
  }
};

const updateResource = async (res) => {
  try {
    const url = routeZiggy('resourceClishes.update', {}, undefined, Ziggy);
    await router.post(url, res, { preserveScroll: true, preserveState: true });
    toast.add({ severity: 'success', summary: 'Строка обновлена', life: 2500 });
  } catch (e) {
    toast.add({ severity: 'error', summary: 'Ошибка при обновлении', life: 3000 });
  }
};

const deleteResource = async (res) => {
  try {
    const url = routeZiggy('resourceClishes.destroy', {}, undefined, Ziggy);
    await router.post(url, { id: res.id }, { preserveScroll: true, preserveState: true });
    toast.add({ severity: 'success', summary: 'Строка удалена', life: 2500 });
  } catch (e) {
    toast.add({ severity: 'error', summary: 'Ошибка при удалении', life: 3000 });
  }
};
</script>
