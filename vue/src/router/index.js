import { createRouter, createWebHistory } from 'vue-router'
import Login from '../views/Login.vue'
import Register from '../views/Register.vue'
import store from '../store'


const routes = [
  
   {
      path: '/',
      name: 'Dashboard',
      meta: {requersAuth: true},
      component: ()=> import('../views/clientes.vue'),
      
   },
   {
      path: '/auth',
      redirect: '/login',
      name: 'Auth',
      meta : {isauth : true},
      component: ()=> import('../components/authLayout.vue'), 
      children : [
         {
            path: '/login',
            name: 'Login',
            component: Login
         },
         {
            path: '/register',
            name: 'Register',
            component: Register
         }
      ]
   }
]
const router = createRouter({
   history : createWebHistory(),
   routes
}) 

router.beforeEach((to , form, next )=>{
   if(to.meta.requersAuth && !store.state.users.token){
      next('/login')
   }
   else if(to.meta.isauth && store.state.users.token){
      next('/')
   }else{
      next()
   }
})

export default router