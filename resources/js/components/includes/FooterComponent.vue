<template>
  <footer id="footer">
    <div class="container">
      <div class="copyright">
        &copy;2020-{{ new Date(Date.now()).getFullYear() }}
        <router-link :to="{name: 'home'}">
          {{ location.host }}
        </router-link>
      </div>
      <div class="links">
        <router-link class="links__item" :to="{name: 'policy'}">Политика конфидециальности</router-link>
        <router-link class="links__item" :to="{name: 'terms'}">Пользовательское соглашение</router-link>
        <router-link class="links__item" :to="{name: 'blog'}">LT</router-link>
      </div>
    </div>
  </footer>
</template>

<script>
export default {
  name: "FooterComponent",
  data() {
    return {
      location,

    }
  }
}
</script>

<style scoped lang="scss">
#footer {
  flex: 0 0 auto;
  border-top: 1px solid #fff;

  .container {
    display: flex;
    justify-content: space-between;
    @media screen and (max-width: 1200px){
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
    }
    a {
      &:hover {
        color: #737373;
        text-decoration: underline;
      }
    }

    .links {
      @media screen and (max-width: 1200px){
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
      }
      .links__item {
        &:not(:last-child) {
          &:after {
            content: ' |';
            @media screen and (max-width: 1200px){
              display: none;
            }
          }
        }
      }
    }

    @media screen and (max-width: 1200px){
      flex-direction: column;
    }

  }
}
</style>
