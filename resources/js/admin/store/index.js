import Vue from 'vue'
import Vuex from 'vuex'
import auth from './auth'
import pages from './pages'
import posts from './posts'
import faq from './faq'
import reviews from './reviews'
import categories from './categories'
import settings from './settings'
import partners from './partners'

Vue.use(Vuex)

export default new Vuex.Store({
    modules: {
        auth,
        pages,
        posts,
        faq,
        reviews,
        categories,
        settings,
        partners,
    }
})
