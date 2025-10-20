<template>
<!-- المحتوى الرئيسي -->
<main class="w-[100%]  flex ">

  <sidbar />

  <div class="  md:w-full flex flex-col pr-3">
    <!-- <button @click="console.log(custommers)">lsdjflskd</button> -->
    <ListCustomers @userselected="getuserselectedid" :custommers ="custommers" />
    <CustomerForm @saveinfo="savecustomerinfo" :custommers="custommers" />
    <switches @updateswitches="updateswitches"/>
    <notes @notes="noteschange"/>
    <multistore/>
    <backup/> 
  </div>

</main>
</template>

<script setup>
import CustomerForm from "../components/customer-form.vue";
import sidbar from "../components/sidbar.vue";
import ListCustomers from "../components/list-customers.vue";
import switches from "../components/switches.vue";
import notes from "../components/notes.vue";
import multistore from "../components/multistore.vue";
import backup from "../components/backup.vue";
import { useStore } from 'vuex';
import { computed } from "vue";
import store from "../store";
// import store from '../store/index.js';

const Store = useStore();

Store.dispatch('fetchCustomers');

function noteschange(notes){
  console.log(notes)
  Store.commit('setcustomernotes',notes)
}
function updateswitches(switches){
  console.log(Store.state.currentcustomer)
  Store.commit('setcurrentcustomerswitches',switches)
}

function savecustomerinfo(){
  // console.log(Store.state.currentcustomer)
  Store.dispatch('savecustomerinfo', store.state.currentcustomer);
}


function getuserselectedid(){
  // console.log('clicked')
// store.commit('setswitchesvalue' , store.state.currentcustomer.switches);
// // store.commit('setswitchesvalue' , store.state.currentcustomer.switches);
// // store.commit('setswitchesvalue' , store.state.currentcustomer.switches);

Store.dispatch('getswitchesdvalue' ,store.state.currentcustomer.customer.id );
  Store.dispatch('getmultistoredata', store.state.currentcustomer.customer.id);
  Store.dispatch('getbackupdata', store.state.currentcustomer.customer.id);

} 


const custommers = computed(() => Store.state.users.data);



</script>

<style>

</style>