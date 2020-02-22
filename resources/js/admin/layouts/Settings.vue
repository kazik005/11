<template>
    <div class="card">
        <div class="card-header">
            <icon class="mr-3">cogs</icon> Настройки
        </div>
        <ul class="nav nav-tabs">
            <li class="nav-item" v-for="item in menu" :key="item.route">
                <router-link :class="{'nav-link': true, active: item.route == $route.name}" :to="{name: item.route}">
                    {{ item.title }}
                </router-link>
            </li>
        </ul>
        <div class="card-body">
            <router-view></router-view>
        </div>
    </div>
</template>

<script>
    import Icon from '../components/Icon'

    export default {
        components: {Icon},
        metaInfo: {
            title: 'Настройки',
        },
        data() {
            return {
                menu: [
                    { route: 'settingsScripts', title: 'Скрипты' },
                    { route: 'settingsSocial', title: 'Социальные сети' },
                ],
            }
        },
    }
</script>
