<template>
    <div>
        <p class="text-muted" v-if="updated_at">Последнее обновление {{ updated_at | dateTime | lower }}<p>
        <div class="form-group">
            <label class="form-label" for="head_append">Код перед закрытием head</label>
            <b-form-textarea id="head_append" v-model="head_append" rows="3" max-rows="1000"></b-form-textarea>
        </div>
        <div class="form-group">
            <label class="form-label" for="body_append">Код перед закрытием body</label>
            <b-form-textarea id="body_append" v-model="body_append" rows="3" max-rows="1000"></b-form-textarea>
        </div>

        <b-button variant="primary" @click.prevent.stop="save">Сохранить</b-button>
    </div>
</template>

<script>
    import dateTime from '../../filters/dateTime'
    import lower from '../../filters/lower'
    import Alert from '../../Alert'

    export default {
        beforeRouteEnter(to, from, next) {
            next(vm => {
                vm.$store.dispatch('auth/hasPermission', 'settings:scripts').then(result => {
                    if (!result) {
                        next({ name: 'error403' })
                    }
                })
            })
        },
        filters: {dateTime, lower},
        mounted() {
            this.$store.dispatch('settings/get', ['head_append', 'body_append'])
                .then(result => {
                    this.head_append = result.head_append
                    this.body_append = result.body_append
                    this.updated_at = result.updated_at
                })
        },
        data() {
            return {
                head_append: null,
                body_append: null,
                updated_at: null,
            }
        },
        methods: {
            save() {
                this.$store.dispatch('settings/set', {
                    head_append: this.head_append,
                    body_append: this.body_append,
                }).then(() => {
                    this.updated_at = new Date()
                    Alert.success('Настройки сохранены')
                }).catch(() => {
                    Alert.danger('Ошибка сервера')
                })
            },
        },
    }
</script>
