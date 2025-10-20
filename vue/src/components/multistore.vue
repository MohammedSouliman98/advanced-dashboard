<template>
  <div>
    <div class="max-w-6xl mx-auto my-5">
      <div class="flex justify-between mb-2 items-center">
        <h1 class="font-bold">متاجر متعدده</h1>
        <div class="flex items-center">
          <input
            type="text"
            name="search"
            class="w-100 h-auto p-2 border border-blue-500/50 rounded-xl"
            placeholder="ابحث هنا"
            id=""
          />
          <input
            type="number"
            name="search"
            class="w-15 h-auto p-2 border border-blue-500/50 rounded-xl"
            placeholder=""
            id=""
          />
        </div>
      </div>
      <div class="overflow-hidden rounded-lg">
        <table class="min-w-full table-auto text-center">
          <thead>
            <tr class="bg-blue-600 text-white text-center">
              <th class="px-4 py-3">Check</th>
              <th class="px-4 py-3">اسم المتجر</th>
              <th class="px-4 py-3">تاريخ الانشاء</th>
              <th class="px-4 py-3">الحالة</th>
              <th class="px-4 py-3">حذف</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(store , index) in multistore" :key="index" class="bg-blue-50 hover:bg-blue-100 transition-colors">
              <td class="px-4 py-3 border-b border-gray-200">
                <input
                  type="checkbox"
                  class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                />
              </td>
              <td class="px-4 py-3 border-b border-gray-200 font-medium">
                {{ store.name }}
              </td>
              <td class="px-4 py-3 border-b border-gray-200">{{ store.created_at }}</td>
              <td class="px-4 py-3 border-b border-gray-200">
                <label class="flex items-center justify-center cursor-pointer">
                  <div class="relative">
                    <input type="checkbox" name="buies" class="sr-only peer" :checked="store.is_active" v-model="store.is_active" />
                    <div
                      class="w-11 h-6 rounded-full toggle-bg bg-gray-200 peer-checked:bg-sky-500"
                    ></div>
                    <div
                      class="absolute top-0.5 right-0.5 w-5 h-5 bg-white rounded-full shadow toggle-dot peer-checked:-translate-x-5 transform"
                    ></div>
                  </div>
                </label>
              </td>
              <td class="px-4 py-3 border-b flex justify-center  border-gray-200">
                <svg  @click="deletestore(store.id)"
                  xmlns="http://www.w3.org/2000/svg"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke-width="1.5"
                  stroke="currentColor"
                  class="size-6 hover:text-red-500/50"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"
                  />
                </svg>
              </td>
            </tr>
            
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>

<script setup>

import { computed } from 'vue';
import store from '../store';

const multistore = computed(()=>store.state.currentcustomer.multistore);


function deletestore(id){
  store.dispatch('deletemultistore', id);
}

</script>

<style>
</style>