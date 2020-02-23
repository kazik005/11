<template>
    <multiselect
            :searchable="multiple"
            :multiple="multiple"
            :value="multiselectValue"
            @input="onInput"
            track-by="value"
            label="text"
            :options="options"
            :placeholder="placeholder"
            select-label="Нажмите для выбора"
            selected-label="Выбрано"
            deselect-label="Нажмите для удаления"
            :loading="loading"
            :close-on-select="!multiple"
    ></multiselect>
</template>

<script>
    import Multiselect from 'vue-multiselect'
    import 'vue-multiselect/dist/vue-multiselect.min.css'

    export default {
        components: {
            Multiselect
        },
        model: {
            event: 'input',
            prop: 'value',
        },
        props: {
            placeholder: {
                type: String,
            },
            value: {
                type: [String, Array],
            },
            loading: {
                type: Boolean,
                default: false,
            },
            options: {
                type: Array,
            },
            multiple: {
                type: Boolean,
                default: false,
            },
        },
        computed: {
            multiselectValue() {
                if (Array.isArray(this.value)) {
                    let result = [];
                    for(let id of this.value) {
                        for(let option of this.options) {
                            if (option.value == id) {
                                result.push(option)
                                break
                            }
                        }
                    }
                    return result
                } else {
                    for(let option of this.options) {
                        if (this.value == option.value) {
                            return option
                        }
                    }
                }
            },
        },
        methods: {
            onInput(value) {
                if (this.multiple) {
                    this.$emit('input', value.map(el => el.value))
                } else {
                    this.$emit('input', value.value)
                }
            }
        }
    }
</script>
