<template>
    <div class="grid col-span-full mt-5">
        <h1 class="text-m font-medium">Параметры</h1>
        <div class="grid grid-cols-2 mt-3 gap-4">
            <div class="col-span-1 gap-2 grid">
                <div class="grid w-full">
                    <label class="text-sm">Поставщик</label>
                    <Select 
                        size="small" 
                        class="w-full mt-2" 
                        v-model="clisheOrder.vendor_id" 
                        :options="vendors"
                        optionLabel="name"
                        optionValue="id"
                        placeholder="Выберите значение"
                        @change="updateValue"
                        :class="{ 'border border-red-500': !clisheOrder.vendor_id }"
                        />
                </div>
                <div class="flex items-center">
                    <Checkbox 
                        size="small" 
                        binary 
                        class="mr-2" 
                        v-model="clisheOrder.parameters.fa"
                        @change="updateValue" 
                    />
                    <label class="mr-2 text-sm">FA</label>
                    <Checkbox 
                        size="small" 
                        binary 
                        class="mr-2" 
                        v-model="clisheOrder.parameters.conti"
                        @change="updateValue"
                    />
                    <label class="mr-2 text-sm">Conti</label>
                </div>
            </div>
            <div class="col-span-1 gap-2 grid">
                <div class="grid w-full">
                    <label class="text-sm">Форматный вал</label>
                    <Select 
                        size="small" 
                        class="w-full mt-2" 
                        v-model="clisheOrder.format_shaft_id" 
                        :options="formats"
                        optionLabel="name"
                        optionValue="id"
                        placeholder="Выберите значение"
                        @change="updateValue"
                        :disabled="!clisheOrder.experiment"
                        filter
                        />
                </div>
                <div class="flex items-center">
                    <span class="text-sm">Дист. {{ clisheOrder.shaft_format?.distortion }} /Лин. /Пол-р: </span>
                </div>
            </div>
        </div>
        <div class="grid grid-cols-3 mt-3 gap-4">
            <div class="col-span-1 gap-2 grid">
                <div class="grid w-full">
                    <label class="text-sm">Верстка</label>
                    <Select 
                    size="small" 
                    class="w-full" 
                    v-model="clisheOrder.designer_id" 
                    :options="designers"
                    optionLabel="name"
                    optionValue="id"
                    placeholder="Выберите значение"
                    @change="updateValue"
                    :class="{ 'border border-red-500': !clisheOrder.designer_id }"
                    />
                </div>
            </div>
            <div class="col-span-1 gap-2 grid">
                <div class="grid w-full">
                    <label class="text-sm">Препресс</label>
                    <InputText type="text" class="w-full mt-2" size="small" :modelValue="clisheOrder?.order?.designer_name" disabled/>
                </div>
            </div>
            <div class="col-span-1 gap-2 grid">
                <div class="grid w-full">
                    <label class="text-sm">ОСЗ</label>
                    <InputText class="w-full mt-2" size="small" :modelValue="clisheOrder?.order?.support_manager_name" disabled/>
                </div>
            </div>
        </div>
        <div class="grid grid-cols-6 mt-3 gap-4">
            <div class="col-span-4 gap-2 grid">
                <div class="grid w-full">
                    <label class="text-sm">Шаблон верстки</label>
                    <Select 
                        size="small" 
                        class="w-full mt-2"
                        @change="updateValue"
                        v-model="clisheOrder.layout_template_id" 
                        :options="layoutTemplates"
                        optionLabel="name"
                        optionValue="id"
                        placeholder="Выберите значение"
                        :class="{ 'border border-red-500': !clisheOrder.layout_template_id }"
                    />
                </div>
            </div>
            <div class="col-span-2 gap-2 grid">
                <div class="grid w-full">
                    <label class="text-sm">Ручьев на пластине</label>
                    <InputNumber class="w-full mt-2" size="small" v-model="clisheOrder.streams_on_plate" autocomplete="off" @input="updateValue" fluid inputId="horizontal-buttons" showButtons buttonLayout="horizontal" :class="{ 'border border-red-500': !clisheOrder.streams_on_plate }">
                        <template #incrementbuttonicon>
                            <span class="pi pi-plus" />
                        </template>
                        <template #decrementbuttonicon>
                            <span class="pi pi-minus" />
                        </template>
                    </InputNumber>
                </div>
            </div>
        </div>
        <div class="grid grid-cols-4 mt-3 gap-4">
            <div class="col-span-2 gap-2">
                <div class="grid grid-cols-5 gap-2">
                    <div class="col-span-3 gap-2">
                        <div class="flex w-full gap-2 items-center">
                            <svg v-tooltip.top="'Размеры для разрезания широкоформатных форм (1и 2)'"  width="40" height="40" class="w-[50%]" viewBox="0 0 25 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <g clip-path="url(#clip0_18_14851)">
                                <path d="M10 2.75V23.75" stroke="#334155" stroke-dasharray="4 4"/>
                                <path d="M-0.666016 19V15.5V15H3.33398V12L8.83398 17L3.33398 22V19H-0.666016Z" fill="#334155"/>
                                <path d="M2 9.75V9.1105H3.62222V4.69044H2.33333V4.19201C2.65926 4.14185 2.94074 4.08229 3.17778 4.01332C3.42222 3.93809 3.64074 3.85031 3.83333 3.75H4.53333V9.1105H6V9.75H2Z" fill="#334155"/>
                                <path d="M15.0385 9.75V9.29769C15.6538 8.70692 16.1763 8.19 16.6058 7.74692C17.0353 7.29769 17.3622 6.89461 17.5865 6.53769C17.8109 6.17462 17.9231 5.83615 17.9231 5.52231C17.9231 5.18385 17.8269 4.90692 17.6346 4.69154C17.4423 4.47615 17.1506 4.36846 16.7596 4.36846C16.5032 4.36846 16.266 4.43923 16.0481 4.58077C15.8301 4.71615 15.6314 4.88231 15.4519 5.07923L15 4.64538C15.2564 4.37462 15.5288 4.15923 15.8173 3.99923C16.1122 3.83308 16.4583 3.75 16.8558 3.75C17.4263 3.75 17.875 3.91 18.2019 4.23C18.5288 4.54385 18.6923 4.96231 18.6923 5.48538C18.6923 5.85462 18.5833 6.23 18.3654 6.61154C18.1538 6.98692 17.859 7.38385 17.4808 7.80231C17.109 8.21461 16.6795 8.66385 16.1923 9.15C16.359 9.13769 16.5321 9.12538 16.7115 9.11308C16.891 9.10077 17.0609 9.09461 17.2212 9.09461H19V9.75H15.0385Z" fill="#334155"/>
                                <path d="M23 2.75V23.75" stroke="#334155" stroke-dasharray="4 4"/>
                                <path d="M13 19.25V15.25V14.75H17.5V11.75L22 17.25L17 22.75V19.25H13Z" fill="#334155"/>
                                </g>
                                <defs>
                                <clipPath id="clip0_18_14851">
                                <rect width="40" height="40" fill="white" transform="translate(0 0.75)"/>
                                </clipPath>
                                </defs>
                            </svg>
                            <InputText size="small" class="w-full" v-model="clisheOrder.cuts.first" @change="updateValue" fluid/>
                            <InputText size="small" class="w-full" v-model="clisheOrder.cuts.second" @change="updateValue" fluid/>
                        </div>
                        <div class="flex w-full gap-2 items-center mt-2">
                            <svg v-tooltip.top="'Отступы для обрезания пустых полей у широкоформатки справа и слева'" class="w-[50%]" width="40" height="40" viewBox="0 0 25 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g clip-path="url(#clip0_18_14864)">
                            <path d="M9.5 2.25V23.25" stroke="#334155" stroke-dasharray="4 4"/>
                            <path d="M-1 18.25V14.75V14.25H3V11.25L8.5 16.25L3 21.25V18.25H-1Z" fill="#334155"/>
                            <path d="M2 9.25V8.6105H3.62222V4.19044H2.33333V3.69201C2.65926 3.64185 2.94074 3.58229 3.17778 3.51332C3.42222 3.43809 3.64074 3.35031 3.83333 3.25H4.53333V8.6105H6V9.25H2Z" fill="#334155"/>
                            <path d="M15 2.25V23.25" stroke="#334155" stroke-dasharray="4 4"/>
                            <path d="M24.666 18V14V13.5H20.166V10.5L15.666 16L20.666 21.5V18H24.666Z" fill="#334155"/>
                            <path d="M19.0385 9.25V8.79769C19.6538 8.20692 20.1763 7.69 20.6058 7.24692C21.0353 6.79769 21.3622 6.39461 21.5865 6.03769C21.8109 5.67462 21.9231 5.33615 21.9231 5.02231C21.9231 4.68385 21.8269 4.40692 21.6346 4.19154C21.4423 3.97615 21.1506 3.86846 20.7596 3.86846C20.5032 3.86846 20.266 3.93923 20.0481 4.08077C19.8301 4.21615 19.6314 4.38231 19.4519 4.57923L19 4.14538C19.2564 3.87462 19.5288 3.65923 19.8173 3.49923C20.1122 3.33308 20.4583 3.25 20.8558 3.25C21.4263 3.25 21.875 3.41 22.2019 3.73C22.5288 4.04385 22.6923 4.46231 22.6923 4.98538C22.6923 5.35462 22.5833 5.73 22.3654 6.11154C22.1538 6.48692 21.859 6.88385 21.4808 7.30231C21.109 7.71461 20.6795 8.16385 20.1923 8.65C20.359 8.63769 20.5321 8.62538 20.7115 8.61308C20.891 8.60077 21.0609 8.59461 21.2212 8.59461H23V9.25H19.0385Z" fill="#334155"/>
                            </g>
                            <defs>
                            <clipPath id="clip0_18_14864">
                            <rect width="40" height="40" fill="white" transform="translate(0 0.25)"/>
                            </clipPath>
                            </defs>
                            </svg>
                            <InputText size="small" class="w-full" v-model="clisheOrder.distance_cut.first" @change="updateValue" fluid/>
                            <InputText size="small" class="w-full" v-model="clisheOrder.distance_cut.second" @change="updateValue" fluid/>
                        </div>
                        <div class="flex w-full gap-2 items-center mt-2">
                            <svg v-tooltip.top="'Смещение для “бесшевной” верстки'" class="w-[50%]" width="40" height="40" viewBox="0 0 25 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M8 10.75V17.75H15V10.75H18L11.5 3.75L5 10.75H8Z" fill="#334155"/>
                            <rect x="1" y="19.75" width="21" height="2" fill="#334155"/>
                            </svg>
                            <InputText size="small" class="w-full" v-model="clisheOrder.layout_offsets.first" @change="updateValue" fluid/>
                            <InputText size="small" class="w-full" v-model="clisheOrder.layout_offsets.second" @change="updateValue" fluid/>
                        </div>
                    </div>
                    <div class="col-span-2 gap-2">
                        <div class="flex w-full gap-2 items-center justify-between">
                            <Button
                                @click="toggleParam('trimbox')"
                                variant="outlined"
                                size="small"
                                class="w-full"
                                v-tooltip.top="'Обрез по тримбоксу'"
                            >
                                <template #icon>
                                    <svg v-if="!clisheOrder.parameters.trimbox" width="20" height="20" viewBox="0 0 15 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <rect y="7.67383" width="15" height="7.82609" fill="#64748B"/>
                                        <path d="M0.625 7.67391V0.5H14.375V7.67391" stroke="#64748B" stroke-width="0.5"/>
                                        <path d="M0 7.67383L15 7.67383" stroke="#334155"/>
                                    </svg>
                                    <svg v-else width="20" height="20" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <g clip-path="url(#clip0_230_12515)">
                                        <rect y="7.67391" width="16" height="7.82609" fill="#64748B"/>
                                        <path d="M0.666656 7.67391V0.5H15.3333V7.67391" stroke="#64748B" stroke-width="0.5" stroke-dasharray="2 2"/>
                                        <path d="M0 7.67391L16 7.67391" stroke="#334155"/>
                                        <path d="M3 1L13 9.57143" stroke="#EF4444" stroke-width="1.4"/>
                                        <path d="M13 1L3 9.57143" stroke="#EF4444" stroke-width="1.4"/>
                                        </g>
                                        <defs>
                                        <clipPath id="clip0_230_12515">
                                        <rect width="15.75" height="15.75" fill="white"/>
                                        </clipPath>
                                        </defs>
                                    </svg>

                                </template>
                            </Button>
                            <Button
                                @click="toggleParam('reversal')"
                                variant="outlined"
                                size="small"
                                class="w-full"
                                v-tooltip.top="'Разворот на 180°'"
                            >
                                <template #icon>
                                    <svg v-if="clisheOrder.parameters.reversal" width="20" height="20" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M3.63341 1L5.30394 5.42507L10.7425 5.42507L12.4037 1H14L8.69142 15H7.27146L2 1H3.63341ZM5.77726 6.86512L7.36427 11.2616C7.40139 11.376 7.46326 11.5636 7.54988 11.8243C7.63032 12.0849 7.71384 12.3551 7.80046 12.6349C7.88708 12.9146 7.95824 13.1403 8.01392 13.312C8.07579 13.0513 8.14385 12.7906 8.2181 12.53C8.28616 12.2757 8.35422 12.0372 8.42227 11.8147C8.49033 11.5985 8.54911 11.4142 8.59861 11.2616L10.2135 6.86512L5.77726 6.86512Z" fill="#64748B"/>
                                    </svg>
                                    <svg v-else width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M12.3666 15L10.6961 10.5749H5.25754L3.59629 15H2L7.30858 1H8.72854L14 15H12.3666ZM10.2227 9.13488L8.63573 4.73842C8.59861 4.62398 8.53674 4.43642 8.45012 4.17575C8.36968 3.91508 8.28616 3.64487 8.19954 3.36512C8.11292 3.08538 8.04176 2.85967 7.98608 2.68801C7.92421 2.94868 7.85615 3.20936 7.7819 3.47003C7.71384 3.72434 7.64578 3.96276 7.57773 4.18529C7.50967 4.40145 7.45089 4.58583 7.40139 4.73842L5.78654 9.13488H10.2227Z" fill="#64748B"/>
                                    </svg>
                                </template>
                            </Button>
                        </div>
                        <div class="flex w-full gap-2 items-center justify-between mt-2">
                            <Button
                                @click="toggleParam('without_cutting_marks')"
                                variant="outlined"
                                size="small"
                                class="w-full"
                                v-tooltip.top="'Без меток реза (для обычных ручьев)'"
                            >
                                <template #icon>
                                    <svg v-if="clisheOrder.parameters.without_cutting_marks" width="20" height="20" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <rect x="0.625" y="0.25" width="16" height="16" fill="#CBD5E1"/>
                                        <rect x="7.625" y="0.25" width="2" height="10" fill="#0F172A"/>
                                    </svg>
                                    <svg v-else width="20" height="20" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <rect x="0.625" y="0.25" width="16" height="16" fill="#CBD5E1"/>
                                        <rect x="7.625" y="0.25" width="2" height="10" fill="#0F172A"/>
                                        <path d="M1.625 1.25L15.625 11.25" stroke="#EF4444" stroke-width="1.7"/>
                                        <path d="M15.625 1.25L1.625 11.25" stroke="#EF4444" stroke-width="1.7"/>
                                    </svg>
                                </template>
                            </Button>
                            <Button
                                @click="toggleParam('wide_rails')"
                                variant="outlined"
                                size="small"
                                class="w-full"
                                v-tooltip.top="'Широкие рельсы'"
                            >
                                <template #icon>
                                    <svg v-if="!clisheOrder.parameters.wide_rails" width="20" height="20" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <rect x="1" width="1.16667" height="15" fill="#64748B"/>
                                        <rect x="13.833" width="1.16667" height="15" fill="#64748B"/>
                                        <rect x="2.16699" width="11.6667" height="15" fill="#BFDBFE"/>
                                    </svg>
                                    <svg v-else width="20" height="20" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <rect width="5" height="15" fill="#64748B"/>
                                        <rect x="10" width="5" height="15" fill="#64748B"/>
                                        <rect x="5" width="5" height="15" fill="#BFDBFE"/>
                                    </svg>
                                </template>
                            </Button>
                        </div>
                        <div class="flex flex-col w-full gap-2 mt-2">
                            <div class="flex justify-start">
                                <Checkbox 
                                    size="small" 
                                    binary 
                                    class="mr-1" 
                                    v-model="clisheOrder.layout_offsets.pdf"
                                    @change="updateValue"
                                />
                                <label class="mr-2 text-sm">+ оригинал</label>
                            </div>
                            <div class="flex justify-start">
                                <Checkbox 
                                    size="small" 
                                    binary 
                                    class="mr-2" 
                                    v-model="clisheOrder.parameters.glue_len"
                                    @change="updateValue"
                                />
                                <label class="mr-2 text-sm" >Клеить LEN</label>
                            </div>
                            <div class="flex justify-start" v-tooltip.top="'Дополнительная фотометка CS'">
                                <Checkbox 
                                    size="small" 
                                    binary 
                                    class="mr-2" 
                                    v-model="clisheOrder.parameters.cs"
                                    @change="updateValue"
                                />
                                <label class="mr-2 text-sm" >CS</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="gap-2 grid">
                    <Textarea size="small"  placeholder="Внутренний комментарий" rows="2" class="w-full" v-model="clisheOrder.comments.internal_comment" @change="updateValue"/>
                    <Select 
                        size="small" 
                        @change="updateValue(data)"
                        placeholder="Комментарий дизайнера "
                        v-model="clisheOrder.comments.designer_comment" 
                        :options="comments"
                        showClear
                        editable
                    />
                </div>
            </div>
            <div class="col-span-2 gap-2">
                <div class="w-full">
                    <LayoutConstructorComponent 
                            :clisheOrder="clisheOrder" 
                        />
                </div>
            </div>
        </div>
    </div>
  </template>
  
<script setup>
import { InputText, Select, Button, Textarea, Checkbox, InputNumber } from "@danaflex/ui/components";
import { toRefs, ref, computed, watch } from 'vue';
import { useToast } from "primevue/usetoast";
import { route as routeZiggy } from "ziggy-js";
import { Ziggy } from "@/ziggy.js";
import axios from 'axios';
import { router } from '@inertiajs/vue3';
import LayoutConstructorComponent from './LayoutConstructorComponent.vue';

const props = defineProps({
    clisheOrder: Object,
    designers: Array,
    vendors: Array,
    formats: Array,
    layoutTemplates: Array,
});

const toast = useToast();
const { clisheOrder } = toRefs(props); 
const { designers } = toRefs(props); 

const comments = ref([
  'Текст изменился',
  'Изменение текста, подвигались элементы',
  'Изменение текста и логотипа',
  'Подвигались элементы',
]);

const toggleParam = (key) => {
    if (clisheOrder.value?.parameters?.hasOwnProperty(key)) {
        clisheOrder.value.parameters[key] = !clisheOrder.value.parameters[key]
        updateValue()
    }
}

const emit = defineEmits(["update:clisheOrder"]);

const updateValue = (newValue, key) => {
    emit("update:clisheOrder");
};


</script>