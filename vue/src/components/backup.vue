<template>
  <div>
    <div class="max-w-6xl mx-auto my-5">
      <div class="flex justify-between mb-2 items-center">
        <h1 class="font-bold">البيانات و النسخ الاحتياطي</h1>
        <div class="flex items-center">
          <input
            type="number"
            name="search"
            class="w-15 h-auto p-2 mx-2 border border-blue-500/50 rounded-xl"
            placeholder=""
            id=""
          />
          <button
            class="h-auto p-2 border border-red-500/50 hover:bg-red-500 hover:text-white rounded-xl"
          >
            حذف
          </button>
        </div>
      </div>
      <div class="overflow-hidden rounded-lg">
        <table class="min-w-full table-auto text-center">
          <thead>
            <tr class="bg-blue-600 text-white text-center">
              <th class="px-4 py-3">Check</th>
              <th class="px-4 py-3">اسم البيانات</th>
              <th class="px-4 py-3">تاريخ الانشاء</th>
              <th class="px-4 py-3">السعه</th>
              <th class="px-4 py-3">نوع المنصه</th>
              <th class="px-4 py-3">تنزيل</th>
              <th class="px-4 py-3">حذف</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(data , key , index) in backupdata" :key="index" class="bg-blue-50 hover:bg-blue-100 transition-colors">
              <td class="px-4 py-3 border-b border-gray-200">
                <input
                  type="checkbox"
                  class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                />
              </td>
              <td class="px-4 py-3 border-b border-gray-200 font-medium">
                {{ data.dataname }}
              </td>
              <td class="px-4 py-3 border-b border-gray-200">{{ data.created_at }}</td>
              <td class="px-4 py-3 border-b border-gray-200">{{data.storage}}GB</td>
              <td class="px-4 py-3 border-b border-gray-200">{{ data.typeofstation }}</td>

              <td
                class="px-4 py-3 border-b  border-gray-200"
              >
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke-width="1.5"
                  stroke="currentColor"
                  class="size-6 mx-auto hover:text-green-500/50"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3"
                  />
                </svg>
              </td>
              <td
                class="px-4 py-3 border-b flex justify-center border-gray-200"
              >
                <svg
                @click="deletebackupdata(data.id)"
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

const backupdata = computed(()=>store.state.currentcustomer.backup);


function deletebackupdata(id){
  store.dispatch('deletebackupdata', id);
}

</script>

<style>
</style>