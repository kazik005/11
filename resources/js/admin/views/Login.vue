<template>
    <div class="login-page">
        <b-card class="login m-auto">
            <img src="/assets/images/brand/favicon.png" class="login-logo">
            <validation-observer v-slot="{ handleSubmit }">
                <form @submit.prevent.stop="handleSubmit(submit)">
                    <validation-provider rules="required|email" v-slot="{ errors }">
                        <b-form-group
                                label="Email"
                                label-for="email"
                                :invalid-feedback="errors.length ? errors[0] : null"
                                :state="errors.length ? false : null"
                        >
                            <b-form-input id="email"
                                          v-model="form.email"
                                          name="email"
                                          type="email"
                                          :state="errors.length ? false : null"
                            ></b-form-input>
                        </b-form-group>
                    </validation-provider>

                    <validation-provider rules="required" v-slot="{ errors }">
                        <b-form-group
                                label="Пароль"
                                label-for="password"
                                :invalid-feedback="errors.length ? errors[0] : null"
                                :state="errors.length ? false : null"
                        >
                            <b-form-input id="password"
                                          v-model="form.password"
                                          name="password"
                                          type="password"
                                          :state="errors.length ? false : null"
                            ></b-form-input>
                        </b-form-group>
                    </validation-provider>

                    <b-button variant="primary" type="submit">Войти</b-button>
                </form>
            </validation-observer>
        </b-card>
    </div>
</template>

<style>
    .login-page {
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }
    .login {
        max-width: 500px;
        margin: auto;
        width: 100%;
    }
    .login-logo {
        max-width: 150px;
        height: auto;
        border: 1px solid #dce6f7;
        border-radius: 50%;
        margin-left: auto;
        margin-top: -100px;
        display: block;
        margin-right: auto;
    }
</style>

<script>
    import Alert from '../Alert'

    export default {
        beforeRouteEnter(to, from, next) {
            next(vm => {
                if (vm.$store.state.auth.user) {
                    vm.$store.dispatch('auth/logout')
                }
            })
        },
        metaInfo: {
            title: 'Вход - VPN',
        },
        data() {
            return {
                form: {
                    email: null,
                    password: null,
                },
            }
        },
        methods: {
            submit() {
                this.$store.dispatch('auth/login', this.form)
                    .then(() => {
                        const redirectTo = this.$store.state.auth.redirectTo
                        this.$store.commit('auth/RESET_REDIRECT_TO')
                        this.$router.push(redirectTo)
                    })
                    .catch(() => Alert.danger('Неверный логин или пароль'))
            },
        },
    }
</script>
