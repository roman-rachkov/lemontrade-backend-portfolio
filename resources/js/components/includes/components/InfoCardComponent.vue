<template>
  <div class="card-wrapper">
    <div v-if="divider" class="divider"></div>
    <div class="side" :class="{mobileHidden: hiddenOnMobile}">
      <slot name="first-side"/>
    </div>
    <div class="side about">
      <slot name="second-side"/>
    </div>
  </div>
</template>

<script>
export default {
  name: "InfoCardComponent",
  props: {
    divider: {
      type: Boolean,
      default: true
    },
    hiddenOnMobile: {
      type: Boolean,
      default: false
    }
  }
}
</script>

<style lang="scss">
.card-wrapper {
  position: relative;
  display: flex;
  padding: 40px 0;

  .side {
    display: flex;
    flex-direction: column;
    align-items: start;
    justify-content: center;
    @media screen and (max-width: 1200px) {
      width: 100%;
    }
    img, iframe, svg {
      //width: 100%;
      max-width: 100%;
      display: flex;
      margin: auto;
    }
  }
}
</style>