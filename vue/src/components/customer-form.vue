<template>
  <div>
    <div class="lg:flex justify-between items-center mb-3">
      <span class="font-bold">{{ model.name }}</span>
      <div class="grid gap-2 grid-cols-2 md:grid-cols-4  lg:grid-cols-5">
        <button @click="deletecustomer" class="px-6 py-1  text-white bg-red-500 rounded-xl">
          حذف
        </button>
        <button
          @click="emptymodel"
          class="px-6 py-1 mx-1 text-black hover:bg-blue-500 hover:text-white border-1 border-blue-500 rounded-xl"
        >
          الغاء
        </button>
        <button 
        @click="savecustomerinfo"
        class="px-6 py-1 mx-1 text-white bg-blue-500 rounded-xl">
          حفظ
        </button>
        <button
        @click="saveAndGo"
          class="px-6 py-1 mx-1 text-black hover:bg-blue-500 hover:text-white border-1 border-blue-500 rounded-xl"
        >
          حفظ و اضافه اخر
        </button>
        <div class="flex justify-center items-center">
          <label class="flex items-center cursor-pointer">
            <div class="relative">
              <input type="checkbox" id="toggle" class="sr-only peer" checked />
              <div
                class="w-11 h-6 rounded-full toggle-bg bg-gray-200 peer-checked:bg-sky-500"
              ></div>
              <div
                class="absolute top-0.5 right-0.5 w-5 h-5 bg-white rounded-full shadow toggle-dot peer-checked:-translate-x-5 transform"
              ></div>
            </div>
          </label>
          <label for="toggle" class="cursor-pointer">active</label>
        </div>
      </div>
    </div>
    <!-- الفورم -->
    <section  class="bg-white border-blue-500/50 border rounded-xl shadow p-6">
      <div class="border w-fit mx-auto p-8 border-blue-500 mb-5 rounded-2xl">
          <img
            v-if="model.image"
            :src="model.image"
            class="mx-auto size-30  rounded-full object-cover mb-5  "
          />
        <label for="image"
          >اسحب الصوره هنا او انقر
          <label for="image" class="text-blue-500 font-bold cursor-pointer"
            >للتصفح</label
          ></label>
        <input type="file" @input="onfilechange" name="image" class="hidden" id="image" />
      </div>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <!-- حقل الاسم -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1"
            >اسم العميل</label
          >
          
          <input
            type="text"
            placeholder="محمد سعد"
            v-model="model.name"
            class="w-full border border-gray-200 rounded-xl px-4 py-2 focus:ring-2 focus:ring-sky-300 outline-none"
          />
        </div>

        <!-- حقل رقم الهاتف -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1"
            >رقم الهاتف</label
          >
          <div class="flex">
            <select
            v-model="model.phoneCode"
              class="border rounded-r-xl border-gray-200 px-3 py-2 bg-gray-50"
            >
              <option value="+966">+966</option>
              <option value="+20">+20</option>
            </select>
            <input
              type="tel"
              placeholder="5X XXX XXXX"
            v-model="model.phoneNumber"
              class="w-full border border-gray-200 rounded-l-xl px-4 py-2 focus:ring-2 focus:ring-sky-300 outline-none"
            />
          </div>
        </div>
        <!-- كلمه السر -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1"
            >كلمه السر
          </label>
          <div class="relative">
            <input
              type="email"
              placeholder="كلمه السر "
              v-model="model.password"
              class="w-full border border-gray-200 rounded-xl px-4 py-2 focus:ring-2 focus:ring-sky-300 outline-none"
            />
            <div class="icon flex gap-1 absolute top-2 left-2">
              <svg
                xmlns="http://www.w3.org/2000/svg"
                fill="none"
                viewBox="0 0 24 24"
                stroke-width="1.5"
                stroke="currentColor"
                class="size-6 hover:text-blue-500 cursor-pointer"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"
                />
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"
                />
              </svg>
              <svg
                xmlns="http://www.w3.org/2000/svg"
                fill="none"
                viewBox="0 0 24 24"
                stroke-width="1.5"
                stroke="currentColor"
                class="size-6 hover:text-blue-500 cursor-pointer"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88"
                />
              </svg>
            </div>
          </div>
        </div>
        <!-- البريد الإلكتروني -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1"
            >البريد الإلكتروني</label
          >
          <input
            type="email"
            v-model="model.email"
            placeholder="email@example.com"
            class="w-full border border-gray-200 rounded-xl px-4 py-2 focus:ring-2 focus:ring-sky-300 outline-none"
          />
        </div>

        <!-- الجنس -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1"
            >الجنس</label
          >
          <div class="flex">
            <select
            v-model="model.gender"
              class="rounded-xl border w-full border-gray-200 px-3 py-2"
            >
              <option value="ذكر">ذكر</option>
              <option value="انثى">انثى</option>
            </select>
          </div>
        </div>
        <!-- نوع العمل -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1"
            >نوع العمل
          </label>
          <div class="flex">
            <select
            
            v-model="model.typeOfWork"
              class="rounded-xl border w-full border-gray-200 px-3 py-2 "
            >
              <option value="صيدليه">صيدليه</option>
              <option value="مستودع">مستودع</option>
              <option value="مستودع">مستودع</option>
              <option value="مستودع">مستودع</option>
            </select>
          </div>
        </div>
        <!-- الدولة -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1"
            >الدولة</label
          >
          <select
          v-model="model.country"
            class="w-full border border-gray-200 rounded-xl px-4 py-2 focus:ring-2 focus:ring-sky-300 outline-none"
          >
            <option value="المملكة العربية السعودية">المملكة العربية السعودية</option>
            <option value="مصر">مصر</option>
            <option value="الإمارات">الإمارات</option>
          </select>
        </div>
        <!-- المحافظه -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1"
            >المحافظه
          </label>
          <select
          v-model="model.govenorty"
            class="w-full border border-gray-200 rounded-xl px-4 py-2 focus:ring-2 focus:ring-sky-300 outline-none"
          >
            <option>دمشق</option>
            <option>طرطوس</option>
            <option>الازقيه</option>
          </select>
        </div>

        <!-- الباقه  -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1"
            >الباقه
          </label>
          <select
          v-model="model.tuft"
            class="w-full border border-gray-200 rounded-xl px-4 py-2 focus:ring-2 focus:ring-sky-300 outline-none"
          >
            <option>الباقه الاولي</option>
            <option>الباقه الثانيه</option>
            <option>الباقه الثالثه</option>
          </select>
        </div>

        <!-- العنوان -->
        <div class="">
          <label class="block text-sm font-medium text-gray-700 mb-1"
            >العنوان</label
          >
          <input
          v-model="model.localtion"
            class="w-full border border-gray-200 rounded-xl px-4 py-2 focus:ring-2 focus:ring-sky-300 outline-none"
            placeholder=" العنوان"
          />
        </div>
        <!-- تاريخ  الاشتراك -->
        <div class="">
          <label class="block text-sm font-medium text-gray-700 mb-1"
            >تاريخ الاشتراك
          </label>
          <input
          v-model="model.subscribed_at"
            type="date"
            class="w-full border border-gray-200 rounded-xl px-4 py-2 focus:ring-2 focus:ring-sky-300 outline-none"
            placeholder=" تاريخ  الاشتراك "
          />
        </div>
        <!-- تاريخ  لانتهاء -->
        <div class="">
          <label class="block text-sm font-medium text-gray-700 mb-1"
            >تاريخ لانتهاء
          </label>
          <input
          v-model="model.expired_at"
            type="date"
            class="w-full border border-gray-200 rounded-xl px-4 py-2 focus:ring-2 focus:ring-sky-300 outline-none"
            placeholder=" تاريخ  لانتهاء  "
          />
        </div>

        <!-- نوع المنصه  -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1"
            >نوع المنصه
          </label>
          <select
          v-model="model.typeOfStation"
            class="w-full border border-gray-200 rounded-xl px-4 py-2 focus:ring-2 focus:ring-sky-300 outline-none"
          >
            <option>موبايل</option>
            <option>لابتوب</option>
          </select>
        </div>

        <!-- عدد الاجهزه -->
        <div class="">
          <label class="block text-sm font-medium text-gray-700 mb-1"
            >عدد الاجهزه</label
          >
          <input
          v-model="model.numberOfDevieces"
            class="w-full border border-gray-200 rounded-xl px-4 py-2 focus:ring-2 focus:ring-sky-300 outline-none"
            placeholder=" عدد الاجهزه"
          />
        </div>

        <!-- معرف الوسيط  -->
        <div class="">
          <label class="block text-sm font-medium text-gray-700 mb-1"
            >معرف/الوسيط
          </label>
          <input
          v-model="model.identification"
            class="w-full border border-gray-200 rounded-xl px-4 py-2 focus:ring-2 focus:ring-sky-300 outline-none"
            placeholder="  معرف/الوسيط "
          />
        </div>

        <!-- تاريخ  التسجيل الاول -->
        <div class="">
          <label class="block text-sm font-medium text-gray-700 mb-1"
            >تاريخ التسجيل الاول
          </label>
          <input
            type="date"
            disabled
            v-model="model.created_at"
            class="w-full border border-gray-200 rounded-xl px-4 py-2 focus:ring-2 bg-blue-500/50 focus:ring-sky-300 outline-none"
            placeholder=" تاريخ  التسجيل الاول  "
          />
        </div>

        <!--  اضيف بواسطه-->
        <div class="">
          <label class="block text-sm font-medium text-gray-700 mb-1">
            اضيف يواسطه
          </label>
          <input
            disabled
            v-model="model.addedBy"
            class="w-full border border-gray-200 rounded-xl px-4 py-2 focus:ring-2 bg-blue-500/50 outline-none"
            placeholder=" اضيف يواسطه  "
          />
        </div>
      </div>
    </section>
  </div>
</template>

<script setup>



import { ref, watch } from "vue";
import store from "../store";

// تعريف model كـ ref
const model = ref({
  id: "",
  name: "",
  email: "",
  password: "",
  phoneNumber: "",
  phoneCode: "",
  gender: "",
  typeOfWork: "",
  country: "",
  govenorty: "",
  tuft: "",
  localtion: "",
  subscribed_at: "",
  expired_at: "",
  typeOfStation: "",
  numberOfDevieces: "",
  identification: "",
  addedBy: "",
  created_at: "",
  image: ""
});

// watch لنسخ البيانات من الـ store إلى model
watch(
  () => store.state.currentcustomer.customer, 
  (newVal) => {
    if (newVal) {
      // نسخ جميع الخصائص من currentcustomer إلى model
      Object.keys(model.value).forEach(key => {
        if (newVal[key] !== undefined) {
          model.value[key] = newVal[key];
        }
      });
    }
    // console.log('the new value is ', newVal);
  },
  { immediate: true } // تشغيل الـ watch فوراً عند تحميل المكون
);
// watch(
//   () => model.value, 
//   (newVal) => {
//     if (newVal) {
//       // نسخ جميع الخصائص من currentcustomer إلى model
//       Object.keys(store.state.currentcustomer).forEach(key => {
//         if (newVal[key] !== undefined) {
//           store.state.currentcustomer[key] = newVal[key];
//         }
//       });
//     }
//     console.log('the new value is ', newVal);
//   },
//   { immediate: true } // تشغيل الـ watch فوراً عند تحميل المكون
// );

const emit = defineEmits(['saveinfo']);

const apiUrl = 'http://localhost:8000';


function savecustomerinfo() {
  store.commit('updatecustomerdata', model.value);
  emit('saveinfo');
}

function onfilechange(e) {
  const file = e.target.files[0];
  const reader = new FileReader();
  
  reader.onload = () => {
    model.value.image = reader.result;
    model.value.imageurl = reader.result;
  }
  
  reader.readAsDataURL(file);
}

function deletecustomer() {
  // console.log(model.value.id);
  store.dispatch('deletecustomer', model.value.id);
}

function emptymodel() {
  store.commit('emptycurrentcustomer');
  // إفراغ النموذج المحلي أيضاً
  Object.keys(model.value).forEach(key => {
    model.value[key] = "";
  });
}

function saveAndGo() {
  savecustomerinfo();
  emptymodel();
}



// import { computed, ref, watch } from "vue";
// import store from "../store";

// const model = ref({
//   id : "",
//   name: "",
//   email: "",
//   password: "",
//   phoneNumber:"",
//   phoneCode: "",
//   gender: "",
//   typeOfWork: "",
//   country: "",
//   govenorty: "",
//   tuft: "",
//   localtion: "",
//   subscribed_at: "",
//   expired_at: "",
//   typeOfStation: "",
//   numberOfDevieces: "",
//   identification: "",
//   addedBy: "",
//   created_at: "",
//   image : ""
// });




// const emit = defineEmits(['saveinfo']);

// function savecustomerinfo(){
//   store.commit('updatecustomerdata' , model.value.value  );
//   emit('saveinfo')
// }

// function onfilechange(e){
//   const file = e.target.files[0];


//   const reader = new FileReader();
  
//   reader.onload = () => {
//     model.value.image = reader.result;
//   }
  
//   reader.readAsDataURL(file);
  
// }

// function deletecustomer(){
//   console.log(model.value.value.id)
//   store.dispatch('deletecustomer' , model.value.value.id  );
// }
// function emptymodel(){
//     store.commit('emptycurrentcustomer');
// }
// function saveAndGo(){
//   savecustomerinfo();
//   emptymodel();
// }

// model.value = computed(()=>store.state.currentcustomer)

</script>

<style>
</style>