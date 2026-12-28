<template>
    <div id="user-page" class="page__content">
        <div class="container">
            <h2>Вход</h2>
            <form action="#" @submit.prevent="login()">
                <input type="email" name="email" placeholder="E-mail" v-model="email">
                <input type="password" name="password" placeholder="Password" v-model="password ">
                <button type="submit" class="btn">Войти</button>
            </form>
        </div>
    </div>
</template>

<script>
import {mapGetters} from 'vuex'
export default {
    name: "UsersLoginPageComponent",
    data() {
        return {
            email: null,
            password: null
        }
    },
    computed:mapGetters(['auth', 'user']),
    mounted() {
        if (this.auth) {
            this.$router.push({name: 'home'});
        }
    },
    methods: {
        login() {
            axios.post('/api/v1/auth/login', {
                email: this.email,
                password: this.password
            }).then(response => {
                const token = 'bearer ' + response.data.access_token;
                this.$store.commit('updateAuth', token);
                this.$store.commit('updateUser', response.data.user);
            }).then(() => {
                this.$router.push({name: 'profile'});
            }).catch(error => {
                if (error.response.status === 422) {
                    for (const [field, array] of Object.entries(error.response.data.errors)) {
                        array.forEach(item => this.flashError(item, {timeout: 5000}));
                    }
                }
                if (error.response.status === 401) {
                    this.flashError(error.response.data.error, {timeout: 5000});
                }
            });
        }
    }

}
</script>

<style scoped lang="scss">

.page__content {
    .container {
        overflow: auto;
        max-height: calc(100vh - 100px);
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;

        h2 {
            margin-bottom: 25px;
        }

        form {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            max-width: 300px;

            input {
                margin-bottom: 20px;
                height: 40px;
                border-radius: 5px;
                padding: 5px 15px;
            }

            .btn {
                width: 100%;
                border: none;
                outline: none;
                justify-content: center;
                align-items: center;
            }
        }
    }
}

</style>
