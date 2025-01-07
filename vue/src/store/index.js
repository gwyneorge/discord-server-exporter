import {createStore} from "vuex"

const store = createStore({
    state:{
        user:{
            data:{name:'nigga', title:'supa nigga'},
            token:null
        }
    },
    getters:{},
    actions:{},
    mutations:{},
    modules:{}
})

export default store