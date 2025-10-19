<template>
  <div class="my-5">
      <h1 class="mb-2 font-bold">ملاحظات ذيل الفاتورة</h1>
      <textarea :value="notes" @input="$emit('notes' , $event.target.value)" class="w-full border border-blue-500/50 p-3 rounded-lg" placeholder="اضف الملاحظات هنا" name="" id="" rows="1"></textarea> 
  </div>
</template>

<script setup >

import { computed } from 'vue';
import store from '../store';


const notes = computed(()=>store.state.currentcustomer.customer.notes || '')



</script>

<style>

</style>