<template>
  <div class="flex gap-4 p-4 bg-white rounded-lg text-sm">
    <DataTable size="small" :value="clisheOrder?.items" class="w-full text-sm">
      <template #header>
          <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
              <span class="text-m font-bold">Ручьи заказа</span>
              <Button icon="pi pi-plus cursor-pointer" v-if="clisheOrder.experiment" @click="showItemsModal = true"/>
          </div>
      </template>
      <Column field="item.code" header="Код ГП" headerClass="bg-violet-50" ></Column>
      <Column field="item.brand" header="Бренд" headerClass="bg-violet-50"></Column>
      <Column field="item.description" header="Название" headerClass="bg-violet-50"></Column>
      <Column field="streams_quantity" header="Кол-во" headerClass="bg-violet-50">
        <template #body="{ data }">
          <InputText
            size="small"
            type="number"
            class="w-full"
            v-model="data.streams_quantity"
            @change="updateOrderItem(data)"
          />
        </template>
      </Column>
      <Column field="width" header="Ширина" headerClass="bg-violet-50"></Column>
      <Column header="Статус" headerClass="bg-violet-50">
        <template #body="{ data }">
          <Select 
                size="small" 
                class="w-full" 
                v-model="data.status_id" 
                :options="statuses"
                optionLabel="name"
                optionValue="id"
                placeholder="Выберите значение"
                @change="updateOrderItem(data)"
                :class="{ 'border border-red-500': !data.status_id }"
              />
        </template>
      </Column>
      <Column field="note" header="Примеч." headerClass="bg-violet-50">
          <template #body="{ data }">
            <InputText
              size="small"
              class="w-full"
              v-model="data.note"
              @change="updateOrderItem(data)"
            />
          </template>
      </Column>
      <Column style="width: 5%" header="" headerClass="bg-violet-50">
          <template #body="slotProps">
              <i class="pi pi-trash" style="cursor: pointer;" @click="deleteItem(slotProps.data)"></i>
          </template>
      </Column>
    </DataTable>
    <Dialog v-model:visible="showItemsModal" class="w-[400px]" header="Добавить товар" :modal="true">
        <Select size="small" v-model="itemId" :options="experimentItems" filter optionLabel="code" optionValue="id" placeholder="Выберите товар" class="w-full">
            
        </Select>
        <template #footer>
        <Button label="Отмена" icon="pi pi-times" text @click="showItemsModal = false" />
        <Button label="Добавить" icon="pi pi-check" @click="addItem($event)" />
        </template>
    </Dialog>
  </div>
</template>

<script setup>
import { ref, toRefs } from 'vue';
import { Column, DataTable,InputText,Select,Button, Dialog} from "@danaflex/ui/components";
import { router } from '@inertiajs/vue3';
import { route as routeZiggy } from "ziggy-js";
import { Ziggy } from "@/ziggy.js";
import { useToast } from "primevue/usetoast";


const props = defineProps({
  clisheOrder: Object, 
  statuses: Array,
  experimentItems: Array,
});

const { clisheOrder, statuses } = toRefs(props); 

const toast = useToast();

const showItemsModal = ref(false);
const itemId = ref(null);

const addItem = async () => {
    try {
      const url = routeZiggy('orderItem.create', {}, undefined, Ziggy);

      await router.post(url, {itemId: itemId.value, clisheOrder: clisheOrder.value }, {
        preserveScroll: true,
        preserveState: true,
      });

      showItemsModal.value = false;

      toast.add({ severity: 'success', summary: 'Ручей обновлен', life: 3000 });

    } catch (error) {
      toast.add({ severity: 'error', summary: 'Ошибка при обновлении ручья', life: 3000 });
    }
};

const updateOrderItem = async (item) => {
  try {
    const url = routeZiggy('orderItem.update', {}, undefined, Ziggy);

    await router.post(url, item, {
      preserveScroll: true,
      preserveState: true,
    });

    toast.add({ severity: 'success', summary: 'Ручей обновлен', life: 3000 });

  } catch (error) {
    toast.add({ severity: 'error', summary: 'Ошибка при обновлении ручья', life: 3000 });
  }
};

const deleteItem = async (item) => {
    try {
        const url = routeZiggy('orderItem.destroy', {}, undefined, Ziggy);

        await router.post(url, {item: item, clisheOrder: clisheOrder.value}, {
          preserveScroll: true,
          preserveState: true,
        });

        toast.add({ severity: 'success', summary: 'Товар удален', life: 3000 });

    } catch (error) {
        toast.add({ severity: 'error', summary: 'Ошибка при удалении ручья', life: 3000 });
    }
};

</script>

  