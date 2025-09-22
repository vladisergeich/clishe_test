<template>
    <div class="flex justify-between text-sm">
      <div class="flex gap-1.5">
        <Button icon="pi pi-angle-double-left" size="small" outlined severity="secondary" @click="navigateOrder('first')"/>
        <Button icon="pi pi-chevron-left" size="small" outlined severity="secondary" @click="navigateOrder('prev')"/>
        <Select size="small" class="w-full" showButtons buttonLayout="horizontal" @click.native.right.prevent="copyValue"
          @dblclick="copyValue"  :options="clisheOrders" :optionLabel="formatOptionLabel" :optionValue="'id'" v-model="clisheOrder.id" @change="changeOrder($event.value)">

        </Select>
        <Button icon="pi pi-chevron-right" size="small" outlined severity="secondary" @click="navigateOrder('next')"/>
        <Button icon="pi pi-angle-double-right" size="small" outlined severity="secondary" @click="navigateOrder('last')"/>
      </div>
      <div class="flex gap-4">
        <div class="flex items-center gap-2">
          <Checkbox 
            size="small" 
            v-if="clisheOrder.parameters"
            v-model="clisheOrder.experiment"
            @change="updateValue"
            :inputId="'experiment'" 
            binary class="mr-2" 
          />
          <label for="experiment">Эксперимент</label>
        </div>
        <Button label="Повтор" severity="primary" size="small" @click="createClisheOrder('repeat')" />
        <Button label="+" severity="primary" size="small" @click="createClisheOrder('new')" />
      </div>
    </div>
</template>
  
<script setup>
import { router } from '@inertiajs/vue3';
import { Select, Button, Checkbox } from "@danaflex/ui/components";
import { computed, toRefs } from 'vue';
import { route as routeZiggy } from "ziggy-js";
import { Ziggy } from "@/ziggy.js"
import { useToast } from "primevue/usetoast";

const props = defineProps({
    clisheOrders: Array,
    clisheOrder: Object,
});

const toast = useToast();
const { clisheOrder } = toRefs(props); 

const emit = defineEmits(["update:clisheOrder"]);

const updateValue = (newValue, key) => {
  emit("update:clisheOrder");
};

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

const createClisheOrder = async (type) => {
  try {
    const url = routeZiggy('clisheOrder.create', {}, undefined, Ziggy);

    await router.post(url, { clisheOrder: clisheOrder.value, type: type }, {
      preserveScroll: true,
      preserveState: true,
    });

    toast.add({ severity: 'success', summary: 'Дубль создан', life: 3000 });

  } catch (error) {
    toast.add({ severity: 'error', summary: 'Ошибка при создании дубля', life: 3000 });
  }
};

const formatOptionLabel = (clisheOrder) => {
    const paddedSequence = String(clisheOrder.sequence_number).padStart(2, '0');
    return `${clisheOrder.macro_order_id}-${paddedSequence}`;
};

const copyValue = (event) => {
    if (!clisheOrder.value.id) return;
    
    const paddedSequence = String(clisheOrder.value.sequence_number).padStart(2, '0');
    const valueToCopy = `${clisheOrder.value.macro_order_id}-${paddedSequence}`;
    
    // Современный API (работает на HTTPS/localhost)
    if (navigator.clipboard) {
      navigator.clipboard.writeText(valueToCopy)
        .then(() => toast.add({ severity: 'success', summary: 'Скопировано', life: 3000 }));
    } 
    // Fallback для старых браузеров
    else {
      const textarea = document.createElement('textarea');
      textarea.value = valueToCopy;
      document.body.appendChild(textarea);
      textarea.select();
      document.execCommand('copy');
      document.body.removeChild(textarea);
      toast.add({ severity: 'success', summary: 'Скопировано', life: 3000 });
    }
}

</script>

<style>
.p-dropdown {
  user-select: text;
}

.p-dropdown-label {
  cursor: text;
}
</style>