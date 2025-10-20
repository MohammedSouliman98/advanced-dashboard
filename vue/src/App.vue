<script setup>

// import clientes from "./views/clientes.vue";

// import Login from "./views/Login.vue";
</script>

<template >
<router-view></router-view>
</template>

<style >
.active-sidbar::after{
  content: "";
  position: absolute;
  left: -20px;
  height: 70%;
  width: 30px;
  border-radius: 30%;
}
</style>
