<template>
  <div id="user-page" class="page__content">
    <div class="container">
      <div class="sidebar">
        <ul class="profile_menu menu">
          <li
              v-for="(item, idx) in sections"
              class="menu__item"
              :class="{active: sections[idx].active}"
              :key="idx"
              @click.prevent="changeState(idx)"
          >
            <Icon v-if="item.icon" :icon="item.icon" width="24px"/>
            <span>{{ item.title }}</span>
          </li>
        </ul>
      </div>
      <profile-main-info-component v-if="sections.info.active"/>
      <user-card-component v-if="sections.mining.active"/>
    </div>
  </div>
</template>

<script>
import UserCardComponent from "../../includes/profile/UserCardComponent";
import ProfileMainInfoComponent from "../../includes/profile/ProfileMainInfoComponent";
import {mapGetters} from "vuex";
import {Icon} from '@iconify/vue2';

export default {
  name: "UsersPageComponent",
  components: {UserCardComponent, ProfileMainInfoComponent, Icon},
  computed: mapGetters(['auth', 'user']),
  data() {
    return {
      sections: {
        info: {
          active: true,
          title: 'Основная информация',
          icon: 'ant-design:info-circle-outlined'
        },
        mining: {
          active: false,
          title: 'Майнинг',
          icon: 'eos-icons:data-mining'
        },
      }
    }
  },
  beforeMount() {
    if (!this.auth || this.auth === 'undefined') {
      this.$router.push({name: 'login'});
    }

  },
  methods: {
    changeState(idx) {
      for (const [key, value] of Object.entries(this.sections)) {
        this.$set(value, 'active', false);
      }
      this.$set(this.sections[idx], 'active', true);
    }
  }

}
</script>

<style scoped lang="scss">

.page__content {
  justify-content: flex-start;
  margin-top: 40px;

  .container {
    display: flex;

    .sidebar {
      min-width: 300px;
      @media screen  and (max-width: 960px) {
        min-width: unset;
        width: fit-content;
      }
        .menu {
        padding-right: 30px;
          @media screen  and (max-width: 960px) {
            padding-right: 10px;
          }
            &__item {
          list-style: none;
          padding: 5px 5px 5px 8px;
          display: flex;
          justify-content: flex-start;
          align-items: center;
          @media screen  and (max-width: 960px) {
            padding: 5px;
          }
            svg{
            margin-right: 10px;
            @media screen  and (max-width: 960px) {
              margin-right: 0;
            }
              &+span{
              @media screen  and (max-width: 960px){
                display: none;
              }
            }
          }
          &:not(.active):hover {
            cursor: pointer;
            border-bottom: 1px solid #fff;
          }

          &.active {
            border: 1px solid #fff;
            border-radius: 5px;

            &:hover {
              cursor: default;
            }
          }
        }
      }
    }
  }
}

</style>
