export default {
    state: {
        auth: false,//window.localStorage.getItem('authToken') ?? false,
        user: {},//JSON.parse((window.localStorage.getItem('user') ?? 'null')),
    },
    mutations: {
        updateAuth(state, token) {
            state.auth = token;
            window.localStorage.setItem('authToken', token)
            window.axios.defaults.headers.common['Authorization'] = token;
            Echo.connector.socket.io.opts.auth.headers['Authorization'] = token;
        },
        updateUser(state, user) {
            state.user = user;
        },
        updateInfo(state, info) {
            state.info = info;
        }
    },
    actions: {
        initAuth(ctx) {
            if (window.localStorage.getItem('authToken') !== 'undefined') {
                ctx.commit('updateAuth', window.localStorage.getItem('authToken'));
            } else {
                ctx.commit('updateAuth', false);
            }
        },
        async refreshUser(ctx) {
            if (ctx.getters.auth && ctx.getters.auth !== 'undefined') {
                axios.post('/api/v1/auth/refresh', {})
                    .then(response => {
                        const token = 'bearer ' + response.data.access_token;
                        ctx.commit('updateAuth', token);
                        ctx.commit('updateUser', response.data.user);
                    })
                    .catch(response => {
                        ctx.dispatch('clearUserData');
                        ctx.commit('updateAuth', false);
                        ctx.commit('updateUser', {});

                    });
            }
        },
        logout(ctx) {
            axios.post('/api/v1/auth/logout')
                .then(response => {
                    ctx.dispatch('clearUserData')
                    window.location.href = '/';
                })
                .catch(response => console.log(response))
            ;

        },
        clearUserData(){
            const cookies = document.cookie;
            for (let i = 0; i < cookies.split(";").length; ++i) {
                let myCookie = cookies[i];
                let pos = myCookie.indexOf("=");
                let name = pos > -1 ? myCookie.substr(0, pos) : myCookie;
                document.cookie = name + "=;expires=Thu, 01 Jan 1970 00:00:00 GMT";
            }
            sessionStorage.clear();
            localStorage.clear();
        }
    },
    getters: {
        auth(state) {
            return state.auth;
        },
        user(state) {
            return state.user;
        },
    },
    modules: {}

}
