<template>
<div ref="" class="mobile-nav-button" @click="showMobileNav($event)" v-drag draggable="false"><a-icon-menu-outlined /></div>
</template>

<script>
import NavMenu from './NavMenu.vue';

export default {
	components: {
		NavMenu
	},
}
</script>