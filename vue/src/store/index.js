// store/index.js
import { createStore } from 'vuex'

const SIDEBAR_WIDTH = 180
const SIDEBAR_WIDTH_COLLAPSED = 38

const store = createStore({
  state: {
    user: {
      data: { name: 'George', surname: 'Thomidis' }, //hereee is this used?
      token: null
    },
    sidebar: {
      collapsed: true
    }
  },
  getters: {
    sidebarWidth(state) {
      // to do maybe hereee make the getter better
      return `${state.sidebar.collapsed ? SIDEBAR_WIDTH_COLLAPSED : SIDEBAR_WIDTH}px`
    },
  },
  mutations: {
    toggleSidebar(state) {
      state.sidebar.collapsed = !state.sidebar.collapsed
    }
  },
  actions: {},
  modules: {}
})

export default store