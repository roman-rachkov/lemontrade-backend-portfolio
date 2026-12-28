<template>
  <header>
    <div class="container">
      <router-link :to="{name: 'home'}" class="logo">
        <img v-if="logo.img" :src="logo.img" :alt="logo.title">
        <h3>{{ logo.title }}</h3>
      </router-link>
      <!--      <div class="menu-wrapper">-->
      <nav>
        <ul class="menu">
          <router-link
              v-for="(link, idx ) in links"
              :to="{name: link.name}"
              custom
              v-slot="{ href, route, navigate, isExactActive }"
              :key="idx"
          >
            <li class="menu__item" :class="[isExactActive && 'active ']">
              <a class="menu__link" :href="href" @click="navigate">{{ link.title }}</a>
            </li>
          </router-link>

        </ul>
      </nav>
      <div class="user">

        <button-component v-if="!auth || auth === 'undefined'" :icon="'ic:twotone-login'" :route-name="'login'"
                          classes="btn user__login">Войти
        </button-component>

        <template v-else>
          <p class="user__profile">
            Привет,&nbsp
            <router-link :to="{name: 'profile'}">{{ user.name }}</router-link>
            !&nbsp;
            <a href="/logout" class="logout" @click.prevent="logout" @mouseenter.prevent="loginHovered = true"
               @mouseleave.prevent="loginHovered = false">
              <Icon icon="ic:twotone-logout" :color="(loginHovered) ? '#727272': '#fff  '" width="24"/>
            </a>
          </p>
          &nbsp;
        </template>

      </div>
      <button class="menuToggle" @click="toggleMenu(true)">
        <Icon icon="ic:baseline-menu"/>
      </button>

      <div class="mobile-menu" :class="{active: showMobileMenu}">

        <nav>
          <button class="close-button" @click.prevent="toggleMenu(false)">
            <Icon icon="ci:close-big" width="24" color="#fff"/>
          </button>
          <ul class="menu">
            <router-link
                v-for="(link, idx ) in links"
                :to="{name: link.name}"
                custom
                v-slot="{ href, route, navigate, isExactActive }"
                :key="idx"
            >
              <li class="menu__item" :class="[isExactActive && 'active ']">
                <a class="menu__link" :href="href" @click.prevent="mobileNavigate(route)">{{ link.title }}</a>
              </li>
            </router-link>

          </ul>
        </nav>
        <div class="user">

          <button-component
              v-if="!auth || auth === 'undefined'"
              icon="ic:twotone-login"
              classes="btn user__login"
              event-listener="clicked"
              @clicked="mobileNavigate({name: 'login'})"
          >
            Войти
          </button-component>

          <template v-else>
            <p class="user__profile">
              Привет,&nbsp
              <router-link :to="'#'" @click.native.prevent="mobileNavigate({name: 'profile'})">{{
                  user.name
                }}
              </router-link>
              !&nbsp;
              <a href="/logout" class="logout" @click.prevent="logout" @mouseenter.prevent="loginHovered = true"
                 @mouseleave.prevent="loginHovered = false">
                <Icon icon="ic:twotone-logout" :color="(loginHovered) ? '#727272': '#fff  '" width="24"/>
              </a>
            </p>
            &nbsp;
          </template>

        </div>
      </div>
      <!--      </div>-->
    </div>
  </header>
</template>

<script>

import {mapGetters} from 'vuex';
import ButtonComponent from "./components/ButtonComponent";
import {Icon} from '@iconify/vue2';

export default {
  name: "headerComponent",
  components: {ButtonComponent, Icon},
  props: {
    logo: {
      type: Object,
      default() {
        return {
          img: "/img/logo.png",
          title: 'LemonTrade'
        }
      }
    }
  },
  computed: mapGetters(['auth', 'user']),
  data() {
    return {
      showMobileMenu: false,
      links: [
        {
          title: "О нас",
          name: "home",
        }, {
          title: "Доверительное управление ",
          name: "trust-management",
        }, {
          title: "Обучение",
          name: "learning",
        }, {
          title: "Майнинг",
          name: "mining",
        }, {
          title: "Магазин",
          name: "shop",
        }, {
          title: "Контакты",
          name: "contacts",
        }, {
          title: "FAQ",
          name: "faq",
          active: false
        },
      ],
      loginHovered: false
    }
  },
  methods: {
    logout() {
      this.$emit('logout')
    },
    toggleMenu(state) {
      this.showMobileMenu = state;
    },
    mobileNavigate(route) {
      this.toggleMenu(false);
      this.$router.push(route);
    }
  }
}
</script>

<style lang="scss" scoped>
header {
  border-bottom: 1px solid #fff;

  .container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    //.menu-wrapper{
    //  display: flex;
    //  align-items: center;
    //  justify-content: space-between;
    nav {
    }

    .user {
      &__register {
        svg {
          margin-left: 10px;
        }
      }

      &__profile {
        display: flex;
        justify-content: center;
        align-items: center;

        a {
          display: inline;

          &.logout {
            height: 24px;
          }
        }
      }
    }

    .mobile-menu {
      display: none;
    }

    .menuToggle {
      display: none;
    }

    @media screen and (max-width: 1200px) {
      .menuToggle {
        display: block;
      }
      nav, .user {
        display: none;
      }
      nav {
        position: relative;
        .close-button {
          position: absolute;
          right: -20px;
          top: -30px;
          outline: none;
          border: none;
          width: 24px;
          height: 24px;
          background: transparent;
        }
      }
      .mobile-menu {
        position: absolute;
        top: 0;
        left: 0;
        background: rgba(0, 0, 0, .8);
        width: 100vw;
        height: 100vh;

        &.active {
          display: flex;
          flex-direction: column;
          justify-content: center;
          align-items: center;

          nav, .user {
            display: flex;
          }

          nav {
            margin-bottom: 30px;

            .menu {
              flex-direction: column;
              justify-content: center;
              align-items: center;

              &__item {
                margin-right: 0;
                text-transform: uppercase;
                margin-bottom: 10px;

                &.active {
                  text-decoration: underline;
                }
              }
            }
          }
        }
      }
    }

    //}
  }
}
</style>
