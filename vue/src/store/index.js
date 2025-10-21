import { createStore } from "vuex";
import axiosClient from "../axios";
const store = createStore({
    state: {
        users: {
            data: [],
            token: sessionStorage.getItem('token'),
        },
        currentcustomer: {
            customer: {},
            notes: {},
            switches: {},
            multistore: {},
            backup: {},
        },
        multistoredata: {},
        backupdata: {},
    },
    actions: {
        login({ commit }, user) {
            return axiosClient.post("/login", user).then((data) => {
                commit("setUserdata", data);
                return data;
            });
        },
        register({ commit }, user) {
            return axiosClient.post("/register", user).then((data) => {
                commit("setUserdata", data);
                return data;
            });
        },
        fetchCustomers({ commit }) {
            return axiosClient.get("users").then((res) => {
                commit("setCustomers", res.data);
            });
        },
        savecustomerinfo({ commit }, model) {
            try {
                if (model.customer.id) {
                    console.log("put");
                    return axiosClient
                        .put(`/users/${model.customer.id}`, { model })
                        .then((res) => {
                            console.log(res.data);
                        });
                } else {
                    console.log("create");
                    return axiosClient.post("/users", { model }).then((res) => {
                        console.log(res.data);
                    });
                }
            } catch (error) {
                console.log(error);
            }
        },
        deletecustomer({ commit }, id) {
            return axiosClient.delete(`/users/${id}`).then((res) => {
                console.log(res.data);
            });
        },
        getswitchesdvalue({ commit }, id) {
            return axiosClient.get(`/permistions/${id}`).then((res) => {
                // console.log(res.data)
                commit("setswitchesvalue", res.data);
            });
        },
        getmultistoredata({ commit }, id) {
            return axiosClient.get(`/multistore/${id}`).then((res) => {
                // console.log(res.data)
                commit("setmultistoredata", res.data);
            });
        },
        getbackupdata({ commit }, id) {
            return axiosClient.get(`/backup/${id}`).then((res) => {
                // console.log(res.data)
                commit("setbackupdata", res.data);
            });
        },
        deletemultistore({ commit }, id) {
            return axiosClient.delete(`/multistore/${id}`).then((res) => {
                console.log(res.data);
            });
        },
        deletebackupdata({ commit }, id) {
            return axiosClient.delete(`/backup/${id}`).then((res) => {
                console.log(res.data);
            });
        },
    },
    mutations: {
        setUserdata: (state, userdata) => {
            state.users.token = userdata.data.token;
            state.users.data = userdata.data;
            sessionStorage.setItem('token' , userdata.data.token);
            // console.log(userdata.data.token);
            console.log(state.user.token);
        },
        setCustomers: (state, customer) => {
            // console.log(customer.data)
            state.users.data = customer.data;
        },
        emptycurrentcustomer: (state) => {
            state.currentcustomer = {};
        },
        setswitchesvalue: (state, switchesvalue) => {
            // console.log(switchesvalue.data[0])
            // state.currentcustomer.switches = {}
            state.currentcustomer.switches = switchesvalue.data[0];
            console.log(state.currentcustomer.switches);
        },
        setmultistoredata: (state, multistoredata) => {
            state.multistoredata = multistoredata.data;
        },
        setbackupdata: (state, backupdata) => {
            state.backupdata = backupdata.data;
        },
        setcustomernotes: (state, notes) => {
            state.currentcustomer.notes = notes;
        },
        setcurrentcustomerswitches: (state, switches) => {
            state.currentcustomer.switches = switches;
        },
        updatecustomerdata: (state, customer) => {
            state.currentcustomer.customer = customer;
            console.log(state.currentcustomer);
        },
    },
});

export default store;
