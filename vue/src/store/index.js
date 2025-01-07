import {createStore} from "vuex"

const store = createStore({
    state:{
        user:{
            data:{name:'George', surname:'Thomidis'},
            token:null
        }
    },
    getters:{},
    actions:{},
    mutations:{},
    modules:{}
})

export default store