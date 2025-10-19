<template>
  <div class="flex justify-end">
    <div
      class="flex items-center justify-between mb-6 border-2 px-3 py-1 rounded-2xl border-blue-500/60"
    >
    <div class="icon">
        <svg
          xmlns="http://www.w3.org/2000/svg"
          fill="none"
          viewBox="0 0 24 24"
          stroke-width="1.5"
          stroke="currentColor"
          class="size-6 hover:text-blue-500"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0M3.124 7.5A8.969 8.969 0 0 1 5.292 3m13.416 0a8.969 8.969 0 0 1 2.168 4.5"
          />
        </svg>
      </div>
      <div>
        <select
          name=""
          class="flex flex-col justify-center p-3 outline-0"
          @change="getcustomerdata"
          id=""
        >
        <option value="">select customer</option>
          <option
            v-for="(custommer, index) in custommers"
            :id="custommer.id"
            :key="index"
            :value="custommer.id"
            class="px-2 py-1 bg-blue-500/80 text-white"
          >
           
            {{ custommer.name }} 
          </option>
        </select>
      </div>
      <div
        class="w-10 h-10 mr-3 bg-sky-600 rounded-full flex items-center justify-center font-semibold"
      >
        al
      </div>
    </div>
  </div>
</template>

<script setup>
// import { onMounted } from "vue";
import { onMounted } from "vue";
import store from "../store";

const props = defineProps({
  custommers: Array,
});

const emit = defineEmits(["userselected"]);

// onMounted(()=>{
//   getcustomerdata(1)
// })

function getcustomerdata(e) {
  const selectedcustomer = e.target.value;
  props.custommers.map((customer) => {
    if (customer.id == selectedcustomer) {
      store.state.currentcustomer.customer = customer;
    }

  });
  // store.commit("setcustomernotes" ,store.state.currentcustomer.notes);
  emit("userselected");
}
</script>

<style>
</style>