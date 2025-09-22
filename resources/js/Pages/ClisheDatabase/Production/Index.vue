<template>
    <div class="col-span-full">

        <h1 class="text-2xl font-bold mb-4">База заявок клише</h1>

        <div class="p-5 bg-white rounded-lg text-sm">
            <DataTable
                v-model:filters="filters"
                :value="macroOrders"
                :paginator="true"
                :rows="10"
                stripedRows
            >
            
                <template #header>
                    <div class="flex justify-between items-center">
                        <IconField>
                            <InputIcon>
                                <i class="pi pi-search" />
                            </InputIcon>
                            <InputText v-model="filters['global'].value" placeholder="Найти" />
                        </IconField>
                    </div>
                </template>

                <Column field="id" header="№ ОКВиД"></Column>
                <Column field="create_date" header="Дата создания"></Column>
                <Column field="customer.name" header="Клиент"></Column>
                <Column header="Действия" :exportable="false">
                    <template #body="slotProps">
                        <Button @click="showMacroOrder(slotProps.data)" link>
                            Открыть
                        </Button>
                    </template>
                </Column>
            </DataTable>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import { FilterMatchMode } from '@primevue/core/api';
import { DataTable, InputText, Button, Column, IconField, InputIcon} from "@danaflex/ui/components";

const props = defineProps({
    macroOrders: Array,
    customers: Array,
});

const filters = ref({
    global: { value: null, matchMode: FilterMatchMode.CONTAINS },
});

const showMacroOrder = async (macroOrder) => {
    router.visit(`macro-orders/${macroOrder.id}`);
};

</script>
