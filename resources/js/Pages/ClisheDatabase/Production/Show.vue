<template>
    <div class="col-span-full grid gap-2">
        <div class="flex justify-end gap-4">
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
                <ClisheOrderParametersComponent 
                    :clisheOrder="clisheOrder" 
                    :clisheOrders="clisheOrders"
                />
            </div>
            <div class="col-span-8 gap-4">
                <MontageListComponent 
                    :clisheOrder="clisheOrder" 
                />
                <ResourceListComponent 
                    :clisheOrder="clisheOrder" 
                    :clisheOrders="clisheOrders"
                />
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted, toRefs, defineProps } from "vue";
import MacroOrderInfo from './components/MacroOrderInfo.vue';
import { Drawer, Button,Tabs,TabPanels,TabPanel,TabList,Tab } from "@danaflex/ui/components";
import ClisheOrderParametersComponent from './components/ClisheOrderParametersComponent.vue';
import MontageListComponent from './components/MontageListComponent.vue';
import ResourceListComponent from './components/ResourceListComponent.vue';
import SearchOrder from './components/SearchOrder.vue';
import { route as routeZiggy } from "ziggy-js";
import { Ziggy } from "@/ziggy.js";
import axios from 'axios';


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


const results = ref([])
const search = ref('')
const mode = ref('batch')

const { clisheOrder } = toRefs(props); 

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

});
</script>
