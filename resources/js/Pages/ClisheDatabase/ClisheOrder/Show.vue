<template>
    <div class="col-span-full grid gap-2">
        <div class="flex justify-end gap-4">
            <Button size="small" label="Площадь" severity="secondary" raised @click="showArea = true"/>
            <Button label="Создать ОКВиД" size="small" @click="addMacroOrder = true"/>
            <Dialog v-model:visible="showArea" class="w-[400px]" header="Площадь" :modal="true">

                <div class="flex gap-2">
                    <DatePicker size="small" class="w-full" v-model="areaRange" selectionMode="range" dateFormat="dd.mm.yy" showIcon fluid iconDisplay="input"/>
                    <Button size="small" icon="pi pi-sync" severity="info" @click="getAreaVendors()"/>
                </div>
                <Tabs value="0">
                    <TabList>
                        <Tab value="0">По поставщикам</Tab>
                        <Tab value="1">По тех. процессам</Tab>
                    </TabList>
                    <TabPanels>
                        <TabPanel value="0">
                            <DataTable size="small" :value="areaByVendors" class="w-full mt-2">
                                <Column field="vendor" header="Поставщик" />
                                <Column field="area" header="S. теор, кв.см" />
                            </DataTable>
                        </TabPanel>
                        <TabPanel value="1">
                            
                        </TabPanel>
                    </TabPanels>
                </Tabs>
            </Dialog>
            <Dialog v-model:visible="addMacroOrder" class="w-[400px]" header="Создать макрозаказ" :modal="true">
                <Select size="small" v-model="customerId" :options="customers" filter optionLabel="name" optionValue="id" placeholder="Выберите клиента" class="w-full">
                    
                </Select>
                <template #footer>
                <Button label="Отмена" icon="pi pi-times" text @click="addMacroOrder = false" />
                <Button label="Создать" icon="pi pi-check" @click="createMacroOrder" />
                </template>
            </Dialog>
            <Button icon="pi pi-search" @click="searchDrawer = true" severity="contrast" size="small"/>
        </div>
        <Drawer v-model:visible="searchDrawer" header="Поиск" position="right" class="w-[80%]">
            <Tabs value="0">
                <TabList>
                    <Tab value="0">По партии</Tab>
                    <Tab value="1">По ГП</Tab>
                </TabList>
                <TabPanels>
                    <TabPanel value="0">
                        <SearchOrder 
                        mode="batch" 
                        :search="search" 
                        :results="results" 
                        @update:search="handleSearch"
                        />
                    </TabPanel>
                    <TabPanel value="1">
                        <SearchOrder 
                            mode="product" 
                            :search="search" 
                            :results="results" 
                            @update:search="handleSearch"
                            />
                    </TabPanel>
                </TabPanels>
            </Tabs>
        </Drawer>
        <div class="grid grid-cols-12 gap-5">
            <div class="col-span-4 gap-4">
                <MacroOrderInfo v-if="macroOrder" :macroOrder="macroOrder" :clisheOrders="clisheOrders"/>
                <template class="bg-white grid p-4 gap-3">
                    <TopBarComponent 
                        :clisheOrder="clisheOrder" 
                        :clisheOrders="clisheOrders"
                        @update:clisheOrder="handleChange"
                    />
                    <OrderNumberComponent 
                    :clisheOrder="clisheOrder" 
                    :conditions="conditions" 
                    :statuses="statuses"
                    :profiles="profiles"
                    @update:clisheOrder="handleChange"/>
                    <ParametersComponent 
                    :clisheOrder="clisheOrder" 
                    :designers="designers" 
                    :vendors="vendors" 
                    :formats="formats" 
                    :layoutTemplates="layoutTemplates" 
                    @update:clisheOrder="handleChange"/>
                </template>
            </div>
            <div class="col-span-8 gap-4">
                <ItemListComponent 
                :clisheOrder="clisheOrder"
                :statuses="statuses"
                :experimentItems="experimentItems"
                />
                <ClisheListComponent 
                style="margin-top: 20px;" 
                :clisheOrder="clisheOrder" 
                :liniatures="liniatures" 
                :corners="corners" 
                :dots="dots" 
                :reasons="reasons"
                :notes="notes"
                />
                <UploadParamComponent 
                style="margin-top: 20px;" 
                :clisheOrder="clisheOrder"
                :designers="designers" 
                @update:clisheOrder="handleChange"/>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted, toRefs, defineProps,computed } from "vue";
import MacroOrderInfo from './components/MacroOrderInfo.vue';
import { Drawer, Button,Tabs,TabPanels,TabPanel,TabList,Tab,DatePicker,DataTable,Column } from "@danaflex/ui/components";
import { useClisheStore } from '@/stores/clisheStore';
import TopBarComponent from './components/TopBarComponent.vue';
import OrderNumberComponent from './components/OrderNumberComponent.vue';
import ItemListComponent from './components/ItemListComponent.vue';
import ClisheListComponent from './components/ClisheListComponent.vue';
import ParametersComponent from './components/ParametersComponent.vue';
import UploadParamComponent from './components/UploadParamComponent.vue';
import {Dialog, Select } from "@danaflex/ui/components";
import SearchOrder from './components/SearchOrder.vue';
import { route as routeZiggy } from "ziggy-js";
import { Ziggy } from "@/ziggy.js";
import { router } from '@inertiajs/vue3';
import { usePage } from '@inertiajs/vue3';

const clisheStore = useClisheStore();

const searchDrawer = ref(false);

const props = defineProps({
    macroOrder: Object,
    customers: Array,
    clisheOrders: Array,
    clisheOrder: Object,
    conditions: Array,
    designers: Array,
    vendors: Array,
    layoutTemplates: Array,
    statuses: Array,
    formats: Array,
    liniatures: Array,
    corners: Array,
    dots: Array,
    reasons: Array,
    notes: Array,
    experimentItems: Array,
    profiles: Array,
});

const addMacroOrder = ref(false);
const showArea = ref(false);
const areaDate = ref(null);
const customerId = ref(null);


const page = usePage();
const results = ref([])
const search = ref('')
const mode = ref('batch')

const { clisheOrder } = toRefs(props); 

const createMacroOrder = () => {
    router.post('/macro-orders/create', {customerId: customerId.value }, {
        preserveScroll: true,  
        preserveState: true,   
    });

    addMacroOrder.value = false;
};

const areaRange = ref(null)
const areaByVendors = ref([])

const getAreaVendors = async () => {
    if (!areaRange.value || areaRange.value.length < 2) return
    const [start, end] = areaRange.value
    const toIso = (d) => typeof d === 'string' ? d : (d?.toISOString?.() || '')
    const startDate = toIso(start).slice(0,10)
    const endDate = toIso(end).slice(0,10)

    try {
        const { data } = await axios.get(routeZiggy('clisheOrder.areaByVendors', {}, undefined, Ziggy), {
            params: { start_date: startDate, end_date: endDate }
        })
        areaByVendors.value = data.data || []
    } catch(e) {
        areaByVendors.value = []
    }
}

const handleChange = () => {
    router.post('/clishe-order/update', clisheOrder.value, {
        preserveScroll: true,  // Оставить прокрутку на месте
        preserveState: true,   // Не перезагружать всю страницу
    });
};


// изначально можно подтянуть пусто или из props, если нужно
const handleSearch = async (newSearch, newMode) => {
  search.value = newSearch ?? ''
  mode.value = newMode ?? 'batch'

  if ((search.value || '').length < 3) {
    results.value = []
    return
  }

  try {
    const { data } = await axios.get(routeZiggy('clisheOrder.search', {}, undefined, Ziggy), {
      params: { search: search.value, mode: mode.value }
    })
    results.value = data.data || []
  } catch (e) {
    results.value = []
  }
}

onMounted(() => {
    //clisheStore.getDirectory();
});
</script>
