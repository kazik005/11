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
                } else if (!vm.$store.state.auth.user.is_admin) {
                    next({ name: 'error403' })
                }
            })
        },
        data() {
            return {
                year: new Date().getFullYear(),
                menu: [
                    {
                        route: 'pages',
                        title: 'Страницы',
                    },
                    {
                        route: 'posts',
                        title: 'Блог',
                    },
                    {
                        route: 'faq',
                        title: 'FAQ',
                    },
                    {
                        route: 'reviews',
                        title: 'Отзывы',
                    },
                    {
                        route: 'partners',
                        title: 'Партнёры',
                    },
                    {
                        route: 'paymentSystems',
                        title: 'Способы оплаты',
                    },
                    {
                        route: 'messages',
                        title: 'Строки',
                    },
                    {
                        route: 'settings',
                        title: 'Настройки',
                    },
                ],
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
