<template>
    <div>
        <div class="row">
            <div class="col-lg-6">
                <div class="h5 text-center filter-header">
                    <span class="filter-header-placeholder text-muted">Сумма микрозайма</span>
                    <template v-if="amountFilter !== null">
                        {{ amountFilter | currency }}
                    </template>
                </div>
                <input type="range" class="custom-range" v-model="amountStep" min="0" :max="amountSteps.length - 1" step="1">
                <div class="d-flex mb-5">
                    <span class="text-muted small">{{ minAmount | currency }}</span>
                    <span class="text-muted small ml-auto">{{ maxAmount | currency }}</span>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="h5 text-center filter-header">
                    <span class="filter-header-placeholder text-muted">Срок микрозайма</span>
                    <template v-if="termFilter !== null">
                        {{ termFilter | days }}
                    </template>
                </div>
                <input type="range" class="custom-range" v-model="termStep" min="0" :max="termSteps.length - 1" step="1">
                <div class="d-flex mb-5">
                    <span class="text-muted small">{{ minTerm | days }}</span>
                    <span class="text-muted small ml-auto">{{ maxTerm | days }}</span>
                </div>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-cards align-items-center">
                <tbody class="list">
                    <template v-for="partner in partnersFiltered">
                        <tr :key="partner.id">
                            <th><img alt="Image placeholder" :src="partner.image"></th>
                            <td>
                                <div class="h4 m-0" v-text="partner.name"></div>
                            </td>
                            <td>
                                <div class="text-muted" v-text="amount(partner)"></div>
                                <div class="text-muted" v-text="rate(partner)"></div>
                            </td>
                            <td>
                                <div class="text-muted" v-text="age(partner)"></div>
                                <div class="text-muted" v-text="term(partner)"></div>
                            </td>
                            <td class="text-right">
                                <a :href="'/c/' + partner.hash" class="btn btn-primary" target="_blank">Подать заявку</a>
                            </td>
                        </tr>
                        <tr class="table-divider"></tr>
                    </template>
                </tbody>
            </table>
        </div>
    </div>
</template>

<style>
    .filter-header {
        height: 26px;
        display: block;
        position: relative;
    }
    .filter-header-placeholder {
        position: absolute;
        left: 0;
    }
</style>

<script>
    import axios from 'axios'
    import plural from 'plural-ru'

    export default {
        data() {
            return {
                partners: [],
                amountStep: null,
                amountFilter: null,
                termStep: null,
                termFilter: null,
            }
        },
        filters: {
            currency(value) {
                return value.toLocaleString() + ' ₽'
            },
            days(term) {
                let years = 0;
                let weeks = 0;
                let days = 0;
                if (term >= 365) {
                    years = Math.floor(term / 365);
                    term = term - years * 365
                }
                if (term >= 7) {
                    weeks = Math.floor(term / 7)
                    term = term - weeks * 7
                }
                days = term
                let result = '';
                if (years > 0) {
                    result += plural(years, '%d год', ' %d года', '%d лет') + ' '
                }
                if (weeks > 0) {
                    result += plural(weeks, '%d неделя', ' %d недели', '%d недель') + ' '
                }
                if (days > 0) {
                    result += plural(days, '%d день', ' %d дня', '%d дней') + ' '
                }
                return result.trim()
            },
        },
        watch: {
            amountStep(step) {
                this.amountFilter = this.amountSteps[Number(step)]
            },
            termStep(step) {
                this.termFilter = this.termSteps[Number(step)]
            },
        },
        mounted() {
            axios.post('/ajax/partners', {
                type: 'loan'
            }).then(({ data }) => {
                this.partners = data
            })
        },
        computed: {
            minAmount() {
                let result = null;
                for(let partner of this.partners) {
                    if (result == null || partner.min < result) {
                        result = partner.min
                    }
                }
                return result
            },
            maxAmount() {
                let result = null;
                for(let partner of this.partners) {
                    if (result == null || partner.max > result) {
                        result = partner.max
                    }
                }
                return result
            },
            amountSteps() {
                let lastStep = this.minAmount;
                let result = [lastStep];
                while(true) {
                    if (lastStep < 1000) {
                        lastStep += 100;
                    } else if (lastStep < 10000) {
                        lastStep += 1000;
                    } else if (lastStep < 100000) {
                        lastStep += 10000;
                    } else if (lastStep < 1000000) {
                        lastStep += 100000;
                    } else {
                        lastStep += 500000;
                    }
                    if (lastStep > this.maxAmount) {
                        if (result[result.length - 1] < this.maxAmount) {
                            result.push(this.maxAmount)
                        }
                        break
                    } else {
                        result.push(lastStep);
                    }
                }
                return result
            },
            termSteps() {
                let lastStep = this.minTerm;
                let result = [lastStep];
                while(true) {
                    if (lastStep < 28) {
                        lastStep += 1;
                    } else {
                        lastStep += 7;
                    }
                    if (lastStep > this.maxTerm) {
                        if (result[result.length - 1] < this.maxTerm) {
                            result.push(this.maxTerm)
                        }
                        break
                    } else {
                        result.push(lastStep);
                    }
                }
                return result
            },
            minTerm() {
                let result = null;
                for(let partner of this.partners) {
                    if (result == null || partner.min_term < result) {
                        result = partner.min_term
                    }
                }
                return result
            },
            maxTerm() {
                let result = null;
                for(let partner of this.partners) {
                    if (result == null || partner.max_term > result) {
                        result = partner.max_term
                    }
                }
                return result
            },
            partnersFiltered() {
                let result = [];
                for(let partner of this.partners) {
                    if (this.termFilter !== null) {
                        if (partner.min_term !== null && this.termFilter < partner.min_term) {
                            continue;
                        }
                        if (partner.max_term !== null && this.termFilter > partner.max_term) {
                            continue;
                        }
                    }
                    if (this.amountFilter !== null) {
                        if (this.amountFilter < partner.min) {
                            continue;
                        }
                        if (this.amountFilter > partner.max) {
                            continue;
                        }
                    }
                    result.push(partner)
                }
                return result
            },
        },
        methods: {
            rate(partner) {
                return 'Ставака от ' + partner.rate + '% в день'
            },
            amount(partner) {
                if (partner.min == null && partner.max == null) {
                    return ''
                }

                let result = 'Сумма займа '
                if (partner.min !== null) {
                    result += ' от ' + partner.min.toLocaleString() + ' ₽'
                }
                if (partner.max !== null) {
                    result += ' до ' + partner.max.toLocaleString() + ' ₽'
                }

                return result
            },
            age(partner) {
                if (partner.min_age == null && partner.max_age == null) {
                    return ''
                }
                let agePlural = age => plural(age, '%d года', '%d лет', '%d лет')
                let result = 'Возраст '
                if (partner.min_age) {
                    result += ' от ' + agePlural(partner.min_age)
                }
                if (partner.max_age) {
                    result += ' до ' + agePlural(partner.max_age)
                }
                return result
            },
            term(partner) {
                if (partner.min_term == null && partner.max_term == null) {
                    return ''
                }
                let termPlural = term => {
                    if (term >= 365) {
                        return plural(Math.floor(term / 365), '%d года', ' %d лет', '%d лет')
                    }
                    if (term >= 7) {
                        return plural(Math.floor(term / 7), '%d недели', ' %d недель', '%d недель')
                    }
                    return plural(term, '%d дня', ' %d дней', '%d дней')
                }
                let result = 'Срок '
                if (partner.min_term) {
                    result += ' от ' + termPlural(partner.min_term)
                }
                if (partner.max_term) {
                    result += ' до ' + termPlural(partner.max_term)
                }
                return result
            },
        },
    }
</script>
