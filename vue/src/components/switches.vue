<template>
  <!-- لوحة السويتشات (صلاحيات) -->
  <section class="mt-6 bg-white rounded-2xl shadow p-6">
        <div class="flex justify-between">
          <h2 class="font-medium mb-4 ">صلاحيات الوصول</h2>
          <div class="buttons">
         <button class="px-6 py-1 mx-1  text-black hover:bg-blue-500  hover:text-white border-1 border-blue-500  rounded-xl" @click="turnall">تفعيل الكل</button>
         <button class="px-6 py-1 mx-1  text-black hover:bg-red-500  hover:text-white border-1 border-red-500  rounded-xl" @click="offall">الغاء الكل</button>
          </div>
        </div>
        <div v-if="localSwitches" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
          <div v-for="(switche , key ) in localSwitches" :key="key"  class="p-3 ">
              <div v-if="!(key == 'id' || key == 'user_id' || key == 'created_at' || key == 'updated_at')" class="flex items-center justify-between mb-3">
                <div class="content-center">
                  <h3 class="text-lg  font-medium">{{ key }}</h3>
                </div>
                <label class="flex items-center cursor-pointer">
                  <div class="relative">
                    <input type="checkbox" name="key" class="sr-only peer"   :checked="getSwitchValue(key)" 
                    @change="setSwitchValue(key, $event.target.checked)"   />
                    <div class="w-11 h-6 rounded-full toggle-bg bg-gray-200 peer-checked:bg-sky-500"></div>
                    <div class="absolute top-0.5 right-0.5 w-5 h-5 bg-white rounded-full shadow toggle-dot peer-checked:-translate-x-5 transform"></div>
                  </div>
                </label>
              </div>
            </div>
       <!-- {{ localSwitches }} -->
        </div>
      </section>
</template>

<script setup>

import { computed, onMounted, reactive, ref, watch } from "vue";
import store from "../store";

const emit = defineEmits(['updateswitches']);

let localSwitches = reactive({});

const storeSwitches  = computed(()=> store.state.currentcustomer.switches	);


//  watch(
//   store.state.switchesvalue,
//   (newVal) => {
//     Object.keys(localSwitches.value).forEach(key => {
//         if (newVal[key] !== undefined) {
//           localSwitches.value[key] = newVal[key];
//         }
//       });
//     }
// );
 watch(
  storeSwitches,
  (newValue) => {
    Object.assign(localSwitches, newValue);
  },
);
function getSwitchValue(key) {
  return localSwitches[key] || false;
}

function setSwitchValue(key, value) {
  localSwitches[key] = value;
  emit('updateswitches' , localSwitches)
}



function turnall(){

  Object.keys(localSwitches).forEach(key => {
    localSwitches[key] = true
  }
);
emit('updateswitches' , localSwitches)

}

function offall(){

Object.keys(localSwitches).forEach(key => {
  localSwitches[key] = false
}
);
emit('updateswitches' , localSwitches)

}


// function offall() {
//   console.log('Current products value:', switches.value.products); // Use .value here
  
//   const allFalse = {};
//   Object.keys(switcheuser.value).forEach(key => {
//     allFalse[key] = false;
//   });
//   switchvalue = allTrue

//   store.dispatch('updateSwitches', allFalse);
// }



</script>

<style>

</style>





   <!-- <div class="flex flex-col justify-center border border-blue-500/50  rounded-xl "> 

            <div class="p-3 ">
              <div class="flex items-center justify-between mb-3">
                <div class="content-center">
                  <h3 class="text-lg  font-medium">المشتريات</h3>
                </div>
                <label class="flex items-center cursor-pointer">
                  <div class="relative">
                    <input type="checkbox" name="buies" class="sr-only peer"   v-model="switcheuser.selles"  />
                    <div class="w-11 h-6 rounded-full toggle-bg bg-gray-200 peer-checked:bg-sky-500"></div>
                    <div class="absolute top-0.5 right-0.5 w-5 h-5 bg-white rounded-full shadow toggle-dot peer-checked:-translate-x-5 transform"></div>
                  </div>
                </label>
              </div>
            </div>
            <div class="p-3 ">
              <div class="flex items-center justify-between mb-3">
                <div class="content-center">
                  <h3 class="text-lg  font-medium">العملاء</h3>
                </div>
                <label class="flex items-center cursor-pointer">
                  <div class="relative">
                    <input type="checkbox" name="clients" class="sr-only peer"  v-model="switcheuser.clients"/>
                    <div class="w-11 h-6 rounded-full toggle-bg bg-gray-200 peer-checked:bg-sky-500"></div>
                    <div class="absolute top-0.5 right-0.5 w-5 h-5 bg-white rounded-full shadow toggle-dot peer-checked:-translate-x-5 transform"></div>
                  </div>
                </label>
              </div>
            </div>
            <div class="p-3 ">
              <div class="flex items-center justify-between mb-3">
                <div class="content-center">
                  <h3 class="text-lg  font-medium">الموردين</h3>
                </div>
                <label class="flex items-center cursor-pointer">
                  <div class="relative">
                    <input type="checkbox" name="suppliers" class="sr-only peer"  v-model="switcheuser.suppliers" />
                    <div class="w-11 h-6 rounded-full toggle-bg bg-gray-200 peer-checked:bg-sky-500"></div>
                    <div class="absolute top-0.5 right-0.5 w-5 h-5 bg-white rounded-full shadow toggle-dot peer-checked:-translate-x-5 transform"></div>
                  </div>
                </label>
              </div>
            </div>
            
          </div>
          <div class="flex flex-col justify-center border border-blue-500/50  rounded-xl ">
            <div class="p-3 ">
              <div class="flex items-center justify-between mb-3">
                <div class="content-center">
                  <h3 class="text-lg  font-medium">انشاء فاتوره مبيعات</h3>
                </div>
                <label class="flex items-center cursor-pointer">
                  <div class="relative">
                    <input type="checkbox" name="invoice" class="sr-only peer"  :checked="switcheuser.invoice"   v-model="switcheuser.invoice"  />
                    <div class="w-11 h-6 rounded-full toggle-bg bg-gray-200 peer-checked:bg-sky-500"></div>
                    <div class="absolute top-0.5 right-0.5 w-5 h-5 bg-white rounded-full shadow toggle-dot peer-checked:-translate-x-5 transform"></div>
                  </div>
                </label>
              </div>
            </div>
            <div class="p-3 ">
              <div class="flex items-center justify-between mb-3">
                <div class="content-center">
                  <h3 class="text-lg  font-medium">الاشعارات</h3>
                </div>
                <label class="flex items-center cursor-pointer">
                  <div class="relative">
                    <input type="checkbox" name="notification" class="sr-only peer"  v-model="switcheuser.notification" />
                    <div class="w-11 h-6 rounded-full toggle-bg bg-gray-200 peer-checked:bg-sky-500"></div>
                    <div class="absolute top-0.5 right-0.5 w-5 h-5 bg-white rounded-full shadow toggle-dot peer-checked:-translate-x-5 transform"></div>
                  </div>
                </label>
              </div>
            </div>
            <div class="p-3 ">
              <div class="flex items-center justify-between mb-3">
                <div class="content-center">
                  <h3 class="text-lg  font-medium">ملاحظات زيل الفاتوره</h3>
                </div>
                <label class="flex items-center cursor-pointer">
                  <div class="relative">
                    <input type="checkbox" name="note" class="sr-only peer"  v-model="switcheuser.note" />
                    <div class="w-11 h-6 rounded-full toggle-bg bg-gray-200 peer-checked:bg-sky-500"></div>
                    <div class="absolute top-0.5 right-0.5 w-5 h-5 bg-white rounded-full shadow toggle-dot peer-checked:-translate-x-5 transform"></div>
                  </div>
                </label>
              </div>
            </div>
            <div class="p-3 ">
              <div class="flex items-center justify-between mb-3">
                <div class="content-center">
                  <h3 class="text-lg  font-medium">قارئ الاسعار</h3>
                </div>
                <label class="flex items-center cursor-pointer">
                  <div class="relative">
                    <input type="checkbox" name="priceReader" class="sr-only peer"  v-model="switcheuser.priceReader" />
                    <div class="w-11 h-6 rounded-full toggle-bg bg-gray-200 peer-checked:bg-sky-500"></div>
                    <div class="absolute top-0.5 right-0.5 w-5 h-5 bg-white rounded-full shadow toggle-dot peer-checked:-translate-x-5 transform"></div>
                  </div>
                </label>
              </div>
            </div>
            
          </div>
          <div class="flex flex-col justify-center border border-blue-500/50  rounded-xl ">
            <div class="p-3 ">
              <div class="flex items-center justify-between mb-3">
                <div class="content-center">
                  <h3 class="text-lg  font-medium">اصدار التطبيق</h3>
                </div>
                <label class="flex items-center cursor-pointer">
                  <div class="relative">
                    <input type="checkbox" name="applicationIssue" class="sr-only peer"  v-model="switcheuser.applicationIssue" />
                    <div class="w-11 h-6 rounded-full toggle-bg bg-gray-200 peer-checked:bg-sky-500"></div>
                    <div class="absolute top-0.5 right-0.5 w-5 h-5 bg-white rounded-full shadow toggle-dot peer-checked:-translate-x-5 transform"></div>
                  </div>
                </label>
              </div>
            </div>
            <div class="p-3 ">
              <div class="flex items-center justify-between mb-3">
                <div class="content-center">
                  <h3 class="text-lg  font-medium">ايقونات سوشيال ميديا</h3>
                </div>
                <label class="flex items-center cursor-pointer">
                  <div class="relative">
                    <input type="checkbox" name="socialMediaIcons" class="sr-only peer"  v-model="switcheuser.socialMediaIcons" />
                    <div class="w-11 h-6 rounded-full toggle-bg bg-gray-200 peer-checked:bg-sky-500"></div>
                    <div class="absolute top-0.5 right-0.5 w-5 h-5 bg-white rounded-full shadow toggle-dot peer-checked:-translate-x-5 transform"></div>
                  </div>
                </label>
              </div>
            </div>
            <div class="p-3 ">
              <div class="flex items-center justify-between mb-3">
                <div class="content-center">
                  <h3 class="text-lg  font-medium">البيانات و النسخ الاحتبياطي </h3>
                </div>
                <label class="flex items-center cursor-pointer">
                  <div class="relative">
                    <input type="checkbox" name="dataBackup" class="sr-only peer"  v-model="switcheuser.dataBackup" />
                    <div class="w-11 h-6 rounded-full toggle-bg bg-gray-200 peer-checked:bg-sky-500"></div>
                    <div class="absolute top-0.5 right-0.5 w-5 h-5 bg-white rounded-full shadow toggle-dot peer-checked:-translate-x-5 transform"></div>
                  </div>
                </label>
              </div>
            </div>
            <div class="p-3 ">
              <div class="flex items-center justify-between mb-3">
                <div class="content-center">
                  <h3 class="text-lg  font-medium">نسخ الاحتبياطي في جهازك</h3>
                </div>
                <label class="flex items-center cursor-pointer">
                  <div class="relative">
                    <input type="checkbox" name="backupInYourDevice" class="sr-only peer"  v-model="switcheuser.backupInYourDevice" />
                    <div class="w-11 h-6 rounded-full toggle-bg bg-gray-200 peer-checked:bg-sky-500"></div>
                    <div class="absolute top-0.5 right-0.5 w-5 h-5 bg-white rounded-full shadow toggle-dot peer-checked:-translate-x-5 transform"></div>
                  </div>
                </label>
              </div>
            </div> 
            
          </div> -->