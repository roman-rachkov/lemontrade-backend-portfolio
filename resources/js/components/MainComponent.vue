<template>
    <div class="page">
        <div class="content">
            <header-component v-on:logout="logout"/>
            <div class="container info-wrapper">
                <flash-message class="message"></flash-message>
            </div>
            <transition>
                <router-view/>
            </transition>
        </div>
        <footer-component/>
    </div>
</template>

<script>
import HeaderComponent from './includes/HeaderComponent'
import FooterComponent from "./includes/FooterComponent";
import {mapGetters} from 'vuex'
require('vue-flash-message/dist/vue-flash-message.min.css');
export default {
    name: "MainComponent",
    components: {
        HeaderComponent,
        FooterComponent
    },
    computed: mapGetters(['auth', 'user']),
    async mounted() {
        this.$store.dispatch('initAuth');
        this.$store.dispatch('refreshUser');
        const refresh = setInterval(() => {
            this.$store.dispatch('refreshUser');
        }, 1000 * 60 * 20);
    },
    methods: {
        logout() {
            this.$store.dispatch('logout');
        },
    }
}
</script>

<style scoped lang="scss">
.page {
    display: flex;
    flex-direction: column;
    position: relative;
    .content {
        flex: 1 0 auto;
        .info-wrapper{
            position: relative;
            .message{
              position: fixed;
              top: 123px;
              width: 100%;
              max-width: 1440px;
              z-index: 99999999999999999999999999999999;

            }
        }
    }
}

</style>
