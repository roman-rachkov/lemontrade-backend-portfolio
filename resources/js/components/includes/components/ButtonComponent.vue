<template>
    <router-link
        :to="{name: routeName}"
        :class="classes"
        event
        @mouseover.native="buttonHovered = true"
        @mouseout.native="buttonHovered = false"
        @click.native.prevent="clicked"
    >
        <slot/>&nbsp;<Icon v-if="icon" :icon="icon" :color="(buttonHovered) ? '#727272': '#fff  '" width="24"/>
    </router-link>
</template>

<script>
import {Icon} from '@iconify/vue2';

export default {
    name: "ButtonComponent",
    components: {Icon},
    props: {
        routeName: {
            type: String,
            default: '#'
        },
        icon: {
            type: String | Boolean,
            default: false
        },
        classes: {
            type: String,
            default: 'btn'
        },
        eventListener: {
            type: Boolean | String | Function,
            default: false

        }
    },
    data() {
        return {
            buttonHovered: false,
        }
    },
    methods: {
        clicked(event) {
            if (!this.eventListener) {
                this.$router.push({name: this.routeName});
                return;
            }
            if (typeof (this.eventListener) === 'string') {
                this.$emit(this.eventListener);
            }
        }
    }
}
</script>

<style scoped>

</style>
