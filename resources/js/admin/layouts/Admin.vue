<template>
    <div class="admin">
        <b-navbar toggleable="lg" type="dark" variant="dark" class="mb-3">
            <b-container>
                <b-navbar-toggle target="nav-collapse"></b-navbar-toggle>

                <b-collapse id="nav-collapse" is-nav>
                    <b-navbar-nav>
                        <b-nav-item v-for="item in menu" :key="item.route" :to="{ name: item.route }" :active="isRoute(item.route)">
                            {{ item.title }}
                        </b-nav-item>
                    </b-navbar-nav>
                    <b-navbar-nav class="ml-auto">
                        <b-nav-item @click.prevent.stop="logout">Выход</b-nav-item>
                    </b-navbar-nav>
                </b-collapse>
            </b-container>
        </b-navbar>

        <b-container>
            <router-view></router-view>
        </b-container>

        <footer class="admin-footer bg-dark mt-auto text-white p-3">
            <b-container>
                &copy; {{ year }} - Все права защищены!
            </b-container>
        </footer>
    </div>
</template>

<style>
    .admin {
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }
</style>

<script>
    export default {
        beforeRouteEnter(to, from, next) {
            next(vm => {
                if (!vm.$store.state.auth.user) {
                    vm.$store.commit('auth/SET_REDIRECT_TO', to.fullPath)
                    next({ name: 'login' })
                }
            })
        },
        computed: {
            menu() {
                let result = [];
                if (this.$permission('users:browse')) {
                    result.push({
                        route: 'users',
                        title: 'Пользователи',
                    })
                }
                if (this.$permission('roles:browse')) {
                    result.push({
                        route: 'roles',
                        title: 'Роли',
                    })
                }
                if (this.$permission('pages:browse')) {
                    result.push({
                        route: 'pages',
                        title: 'Страницы',
                    })
                }
                if (this.$permission('posts:browse')) {
                    result.push({
                        route: 'posts',
                        title: 'Блог',
                    })
                }
                if (this.$permission('faq:browse')) {
                    result.push({
                        route: 'faq',
                        title: 'FAQ',
                    })
                }
                if (this.$permission('reviews:browse')) {
                    result.push({
                        route: 'reviews',
                        title: 'Отзывы',
                    })
                }
                if (this.$permission('partners:browse')) {
                    result.push({
                        route: 'partners',
                        title: 'Партнёры',
                    })
                }
                if (this.$permission('payment_systems:browse')) {
                    result.push({
                        route: 'paymentSystems',
                        title: 'Способы оплаты',
                    })
                }
                if (this.$permission('messages:browse')) {
                    result.push({
                        route: 'messages',
                        title: 'Строки',
                    })
                }
                if (this.$permission('settings:scripts') || this.$permission('settings:social')) {
                    result.push({
                        route: 'settings',
                        title: 'Настройки',
                    })
                }
                return result
            }
        },
        data() {
            return {
                year: new Date().getFullYear(),
            }
        },
        methods: {
            isRoute(name) {
                if (this.$route.name == name) {
                    return true;
                }

                if ((new RegExp('^' + name)).test(this.$route.name)) {
                    return true;
                }

                return false;
            },
            logout() {
                this.$store.dispatch('auth/logout').then(() => {
                    this.$router.push({
                        name: 'login'
                    })
                })
            },
        }
    }
</script>
