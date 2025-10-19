<template>
  <div class="w-full md:w-[50%]">
    <h2 class="text-xl font-semibold mb-4">Login</h2>
      <form @submit="login">
        
        <div class="mb-4">
          <label for="Email"  class="block text-sm font-medium text-gray-700">Email</label>
          <input type="Email" id="Email" v-model="user.email" placeholder="Enter your Email" class="mt-1 p-2 block w-full border-gray-300 rounded-md shadow-sm outline-0">
        </div>
        <div class="mb-4">
          <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
          <input type="password" id="password" v-model="user.password" placeholder="Your Password" class="mt-1 p-2 block w-full border-gray-300 rounded-md shadow-sm outline-0">
        </div>
        <div class="flex justify-between">
         <button :disabled="loading" type="submit" :class="{'bg-blue-500/60' : loading , 'hover:bg-blue-500/60': loading}"  class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 cursor-pointer">{{ loading ? 'loading' : 'Login' }}</button>
         <a href="register" class="text-sm text-blue-500 hover:underline self-center">Don't Have Account</a>
        </div>
      </form>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import store from '../store';
import { useRouter } from 'vue-router';

const router = useRouter();
const loading = ref(false);

const user = {
  email: '',
  password: '',
}

function login(e) {
e.preventDefault();
loading.value = true;
store.dispatch('login', user).then(
  () => {
    loading.value = false;
    router.push('/');
  }
).catch((err)=>{
  loading.value = false;
});
}

</script>

<style>

</style>