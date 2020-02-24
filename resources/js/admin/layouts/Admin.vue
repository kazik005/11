<template>
    <div class="admin">
        <b-container>
            <div class="row row-grid pt-4">
                <div class="col-lg-9 order-lg-2">
                    <router-view></router-view>
                </div>
                <div class="col-lg-3 order-lg-1">
                    <div ref="sticky">
                        <div class="card">
                            <div class="list-group list-group-sm list-group-flush">
                                <a href="/" class="list-group-item list-group-item-action d-flex justify-content-between">
                                    <div>
                                        <i class="fas fa-globe fa-fw mr-2"></i>
                                        <span>Перейти на сайт</span>
                                    </div>
                                    <div>
                                        <i class="fas fa-angle-right"></i>
                                    </div>
                                </a>
                                <router-link
                                   v-for="item in menu"
                                   :key="item.route"
                                   :to="{ name: item.route }"
                                   :class="'list-group-item list-group-item-action d-flex justify-content-between' + (isRoute(item.route) ? ' active' : '')">
                                    <div>
                                        <i :class="'fas fa-fw fa-' + item.icon + ' mr-2'"></i>
                                        <span v-text="item.title"></span>
                                    </div>
                                    <div>
                                        <i class="fas fa-angle-right"></i>
                                    </div>
                                </router-link>
                                <a href="#" class="list-group-item list-group-item-action d-flex justify-content-between" @click.prevent.stop="logout">
                                    <div>
                                        <i class="fas fa-fw fa-sign-out-alt mr-2"></i>
                                        <span>Выход</span>
                                    </div>
                                    <div>
                                        <i class="fas fa-angle-right"></i>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </b-container>

        <footer class="admin-footer mt-auto text-muted p-3">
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
    import $ from 'jquery'
    window.$ = window.jQuery = $
    import 'jquery-sticky'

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
                        icon: 'users',
                    })
                }
                if (this.$permission('roles:browse')) {
                    result.push({
                        route: 'roles',
                        title: 'Роли',
                        icon: 'award',
                    })
                }
                if (this.$permission('pages:browse')) {
                    result.push({
                        route: 'pages',
                        title: 'Страницы',
                        icon: 'file',
                    })
                }
                if (this.$permission('posts:browse')) {
                    result.push({
                        route: 'posts',
                        title: 'Блог',
                        icon: 'book',
                    })
                }
                if (this.$permission('faq:browse')) {
                    result.push({
                        route: 'faq',
                        title: 'FAQ',
                        icon: 'question',
                    })
                }
                if (this.$permission('reviews:browse')) {
                    result.push({
                        route: 'reviews',
                        title: 'Отзывы',
                        icon: 'thumbs-up',
                    })
                }
                if (this.$permission('partners:browse')) {
                    result.push({
                        route: 'partners',
                        title: 'Партнёры',
                        icon: 'piggy-bank',
                    })
                }
                if (this.$permission('payment_systems:browse')) {
                    result.push({
                        route: 'paymentSystems',
                        title: 'Способы оплаты',
                        icon: 'money-check-alt',
                    })
                }
                if (this.$permission('messages:browse')) {
                    result.push({
                        route: 'messages',
                        title: 'Строки',
                        icon: 'align-justify',
                    })
                }
                if (this.$permission('statistics:browse')) {
                    result.push({
                        route: 'statistics',
                        title: 'Статистика',
                        icon: 'chart-line',
                    })
                }
                if (this.$permission('settings:scripts') || this.$permission('settings:social')) {
                    result.push({
                        route: 'settings',
                        title: 'Настройки',
                        icon: 'cogs',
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
        mounted() {
            $(this.$refs.sticky).sticky({
                topSpacing: 20,
            });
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
