import axios from 'axios'

export default {
    namespaced: true,
    state: () => ({
        permissions: null,
    }),

    mutations: {
        SET_PERMISSIONS(state, permissions) {
            state.permissions = permissions
        },
    },

    actions: {
        get({ commit, dispatch }) {
            return new Promise(resolve => {
                dispatch('auth/withAuthorized', null, { root: true }).then(() => {
                    axios.get('/api/permissions').then(({data}) => {
                        commit('SET_PERMISSIONS', data.data)
                        resolve(data.data)
                    })
                })
            })
        },
    },
}
