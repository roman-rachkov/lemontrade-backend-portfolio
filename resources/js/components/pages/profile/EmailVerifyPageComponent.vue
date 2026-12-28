<template>

</template>

<script>
export default {
    name: "EmailVerifyPage",
    mounted() {
        if (!this.$root.auth) {
            this.$router.push({name: 'login'});
        }
        setTimeout(() => {
            console.log(axios);
            console.log(window.axios.defaults.headers.common['Authorization']);
            if (window.axios.defaults.headers.common['Authorization'] === null || window.axios.defaults.headers.common['Authorization'] === 'undefined') {
                window.axios.defaults.headers.common['Authorization'] = this.$root.auth;
            }
            console.log(window.axios.defaults.headers.common['Authorization']);
            axios.get('/api/v1/auth/email/verify/' + this.$route.params.id + '/' + this.$route.params.hash)
                .then(response => {
                    console.log(response)
                })
        }, 0);
    }
}
</script>

<style scoped>

</style>
