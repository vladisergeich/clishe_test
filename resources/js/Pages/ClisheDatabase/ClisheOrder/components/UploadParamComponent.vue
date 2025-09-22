<template>
<div class="p-4 bg-white rounded-lg text-sm">
  <!-- Основной контейнер с 2 колонками -->
  <div class="grid grid-cols-2 gap-2">
    
    <!-- Первая колонка -->
    <div class="col-span-1 gap-2 flex flex-col">
      <!-- 1 строка (разделена пополам) -->
      <div class="grid grid-cols-2 gap-2">
        <!-- 1.1 -->
        <div class="flex items-center gap-2">
          <span class="w-full">Кол-во красок</span>
          <InputText class="w-full" size="small" v-model="clisheOrder.colors_quantity" @change="updateValue" :class="{ 'border border-red-500': !clisheOrder.colors_quantity }"/>
        </div>
        <!-- 1.2 -->
        <div class="flex items-center gap-2">
          <span class="w-full">Кол-во клише</span>
          <InputText class="w-full" size="small" v-model="clisheOrder.clishe_quantity" @change="updateValue" :class="{ 'border border-red-500': !clisheOrder.clishe_quantity }"/>
        </div>
      </div>
      
      <div class="grid grid-cols-2 gap-2">
        <div class="flex items-center gap-2">
          <span class="w-full">Ширина пластины</span>
          <InputText class="w-full" size="small" disabled v-model="clisheOrder.plate_width"/>
        </div>
        <div class="flex items-center gap-2">
          <span class="w-full">S. теор, кв.см</span>
          <InputText class="w-full" size="small" disabled :value="clisheOrder?.plate_width*(clisheOrder.shaft_format?.raport+4)*clisheOrder?.clishe_quantity/100"/>
        </div>
      </div>
      
      <div class="grid grid-cols-1 gap-2">
        <div class="flex items-center gap-2">
          <span class="w-[20%]">Повтор с</span>
          <InputText class="w-[80%]" size="small" :value="formatOptionLabel(clisheOrder.repeat_clishe_order)"/>
        </div>
      </div>
      
      <div class="grid grid-cols-2 gap-2">
        <div class="flex flex-col items-center gap-2">
          <span class="w-full">Дата прихода</span>
          <InputText 
            v-model="clisheOrder.arrival_date" 
            dateFormat="dd.mm.yy"
            type="date" 
            size="small" 
            placeholder="Дата готовности"
            @date-select="updateValue"
            showIcon
            class="w-full" 
            iconDisplay="input"
            :class="{ 'border border-red-500': !clisheOrder.arrival_date }"
            />
        </div>
        <div class="flex flex-col items-center gap-2">
          <span class="w-full">Время прихода</span>
          <Select 
            size="small" 
            v-model="clisheOrder.arrival_time"
            class="w-full" 
            :options="arrival_times"
            :class="{ 'border border-red-500': !clisheOrder.arrival_time }"
            @change="updateValue"
            />
        </div>
      </div>
      
      <div class="grid grid-cols-2 gap-2">
        <div class="flex flex-col items-center gap-2">
          <span class="w-full">Дата заявки</span>
          <DatePicker size="small" class="w-full" v-model="clisheOrder.clishe_request_date" dateFormat="dd.mm.yy"   disabled showIcon fluid iconDisplay="input"/>
        </div>
        <div class="flex flex-col items-center gap-2">
          <span class="w-full">Заявку оформил</span>
          <Select 
            size="small" 
            class="w-full" 
            v-model="clisheOrder.clishe_request_user_id" 
            :options="designers"
            optionLabel="name"
            optionValue="id"
            placeholder="Выберите значение"
            @change="updateValue"
            :class="{ 'border border-red-500': !clisheOrder.clishe_request_user_id }"
            />
        </div>
      </div>
    </div>
    
    <div class="col-span-1 gap-2 flex flex-col">
      <div class="grid grid-cols-1 gap-2">
        <div class="flex items-center gap-2">
          <InputText class="w-full" size="small" :value="pdfName" disabled placeholder="Наименование PDF (добавится автоматически)"/>
          <Button 
            label="Обновить парам. растра" 
            size="small"
            class="w-full"
            primary
            @click="sendPlatesInfo()"
          />
        </div>
      </div>
      
      <div class="flex items-center gap-2">
        <Textarea class="w-full" size="small" placeholder="Комментарий из Navision" rows="3" :value="clisheOrder?.order?.comment || ''" disabled />
      </div>
      
      <div class="flex items-center gap-2">
        <Textarea class="w-full" size="small" placeholder="Комментарий клишеделам" rows="3" v-model="clisheOrder.comments.clishe_comment" @change="updateValue"/>
      </div>
      
      <div class="grid grid-cols-2 gap-2">
        <!-- D.1 -->
        <div class="flex items-center gap-2">
          <Textarea class="w-full" size="small" placeholder="Обратная связь из предыдущий верстки" rows="3" :value="clisheOrder.comments.feedback_previous_order" disabled />
        </div>
        <!-- D.2 -->
        <div class="flex items-center gap-2">
          <Textarea class="w-full" size="small" placeholder="Обратная связь" rows="3" v-model="clisheOrder.comments.feedback" @change="updateValue"/>
        </div>
      </div>
      <div class="flex items-center justify-end">
          <Button 
              label="Отправить заявку" 
              size="small"
              @click="sendPdf()"
            />
        </div>
    </div>
  </div>
</div>
</template>
  
<script setup>
import { computed, toRefs } from 'vue';
import { Textarea, InputText, Button, Select, Checkbox, DatePicker,Calendar, Card } from "@danaflex/ui/components";
import { route as routeZiggy } from "ziggy-js";
import { Ziggy } from "@/ziggy.js"
import { router } from '@inertiajs/vue3';
import { useToast } from "primevue/usetoast";

const props = defineProps({
  clisheOrder: Object, 
  designers: Array,
});


const toast = useToast();

const { clisheOrder } = toRefs(props); 
const { designers } = toRefs(props); 

const arrival_times = ['9:00','12:00','17:00','21:00'];

const emit = defineEmits(["update:clisheOrder"]);

const updateValue = (newValue, key) => {
  emit("update:clisheOrder");
};


// Вычисляемая строка, где * заменяем на номер
const pdfName = computed(() => {
  return String(clisheOrder.value.layout_template?.document_name).replaceAll("*", clisheOrder.value.okvid_number ?? "")
})

const formatOptionLabel = (clisheOrder) => {
    if (clisheOrder) {
      const paddedSequence = String(clisheOrder.sequence_number).padStart(2, '0');
      return `${clisheOrder.macro_order_id}-${paddedSequence}`;
    } else {
      return ''
    }
};

const validateBeforeSubmit = () => {
  const missingFields = []
  
  const invalidRows = clisheOrder.value.plates.filter(
    plate => (plate.quantity > 0 && !plate.reason_id) || (plate.quantity == null)
  );

  if (invalidRows.length > 0) {
    toast.add({
      severity: 'error',
      summary: 'Ошибка',
      detail: 'Не указана причина вывода заказываемых форм или количество',
      life: 4000
    });
    return false;
  }

  if (!clisheOrder.value.arrival_date) missingFields.push('поле "Дата прихода"')
  if (!clisheOrder.value.clishe_request_user_id) missingFields.push('поле "Заявку оформил"')
  if (!clisheOrder.value.arrival_time) missingFields.push('поле "Время прихода"')
  if (!clisheOrder.value.colors_quantity) missingFields.push('поле "Кол-во красок"')
  if (!clisheOrder.value.clishe_quantity) missingFields.push('поле "Кол-во клише"')
  

  if (missingFields.length) {
      missingFields.forEach(field => {
          toast.add({ severity: 'error', summary: `Не заполнено ${field}`, life: 3000 })
      })
      return
  }


  return true;
};

const sendPlatesInfo = async () => {
    try {
        const url = routeZiggy('clisheOrder.sendPlatesInfo', {}, undefined, Ziggy);

        await router.post(url, clisheOrder.value , {
            preserveScroll: true,
            preserveState: true,
        });

        toast.add({ severity: 'success', summary: 'Информация отправлена', life: 3000 });

    } catch (error) {
        toast.add({ severity: 'error', summary: 'Ошибка при отправки информации', life: 3000 });
    }
};

const sendPdf = async () => {

    if (!validateBeforeSubmit()) return;

    try {
        const url = routeZiggy('clisheOrder.sendPdf', {}, undefined, Ziggy);

        await router.post(url, clisheOrder.value , {
            preserveScroll: true,
            preserveState: true,
        });

        toast.add({ severity: 'success', summary: 'Заявка отправлена', life: 3000 });

    } catch (error) {
        toast.add({ severity: 'error', summary: 'Ошибка при отправки заявки', life: 3000 });
    }
};

</script>
  