import store from './store';
import axios from 'axios';

const axiosClient = axios.create({
   baseURL : 'http://localhost:8000/api',
})

axiosClient.interceptors.request.use((config) => {
   config.headers.Authorization  = `Bearer ${store.state.users.token}`;
   console.log(config.headers.Authorization)
   return config;
})

export default axiosClient ;