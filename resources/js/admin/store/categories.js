import resource from './resource'
import axios from "axios";

var module = resource('categories')

module.state = () => ({
    select: null,
    total: null,
    perPage: null,
    items: {

    },
});

module.mutations.ADD_ITEM = (state, added) => {
    if (state.select !== null) {
        state.select.unshift({
            id: added.id,
            title: added.title,
        })
    }

    let keys = Object.keys(state.items).sort((a, b) => a < b ? -1 : 1)
    let toRemove = [];
    for(let i = 0; i < keys.length; i++) {
        if (keys[i] != (i + 1)) {
            toRemove = keys.splice(i)
            break;
        }
    }
    for(let i of toRemove) {
        delete state.items[i];
    }
    if (keys.length > 0) {
        let i;
        for (i of keys) {
            state.items[i].unshift(added)
            added = state.items[i].pop()
        }
        if (state.items[i].length < state.perPage) {
            state.items[i].push(added)
        }
    }
    state.total++
};

module.mutations.SET_SELECT = (state, select) => {
    state.select = select
};

module.actions.select = ({ commit, state, dispatch }) => {
    return new Promise((resolve) => {
        if (state.select !== null) {
            resolve(state.select)
        } else {
            axios.get('/api/categories/select').then(({ data }) => {
                commit('SET_SELECT', data)
                resolve(data)
            })
        }
    })
};

export default module

