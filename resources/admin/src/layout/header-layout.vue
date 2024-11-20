<template>
<a-layout class="admin-layout" id="admin-layout">
	<a-layout-header class="admin-dock-header" :style="{padding:'0 10px', height: '50px', background:'#fff', borderBottom: `1px solid #e8e8e8`}">
		<div class="logo">
			<img :src="'/static/images/logo.png'" width="30px" height="30px" />
			<span v-if="!menuIsCollapse">{{ $CONFIG.APP_NAME }}</span>
		</div>
		<ul class="admin-mini-menu">
			<li v-for="(item, index) in menuList" :key="index" :class="{active: pmenu.path==item.path}" @click="showMenu(item)">
				<component :is="item.meta.icon || 'a-icon-file-text-outlined'" />
				<span>{{item.title}}</span>
			</li>
		</ul>
		<userbar />
	</a-layout-header>
	<a-layout>
		<a-layout-sider v-if="!ismobile && nextMenu.length>0 || !pmenu.component" class="admin-side layout-menu" theme="light" width="200px" collapsedWidth="60px" v-model:collapsed="menuIsCollapse" :trigger="null" collapsible>
			<div v-if="!menuIsCollapse" class="admin-side-top"><h2><component :is="pmenu.meta.icon || 'a-icon-file-text-outlined'" /> {{ pmenu.meta.title }}</h2></div>
			<a-menu class="admin-side-scroll":selectedKeys="selectedKeys" :openKeys="openKeys" :inlineIndent="15" mode="inline" theme="light" @click="menuClick">
				<NavMenu :navMenus="nextMenu"></NavMenu>
			</a-menu>
			<div class="admin-side-bottom" @click="$store.commit('TOGGLE_menuIsCollapse')">
				<a-icon-menu-unfold-outlined v-if="menuIsCollapse" /><a-icon-menu-fold-outlined v-else />
			</div>
		</a-layout-sider>
		<a-layout class="admin-main">
			<tags v-if="!ismobile && layoutTags" />
			<a-layout-content :style="{overflowY: 'auto'}">
				<router-view v-slot="{ Component }">
					<keep-alive :include="this.$store.state.keepAlive.keepLiveRoute">
						<component :is="Component" :key="$route.fullPath" v-if="$store.state.keepAlive.routeShow"/>
					</keep-alive>
				</router-view>
			</a-layout-content>
		</a-layout>
	</a-layout>
</a-layout>
</template>

<script>
export default {
	data(){
		return {
		}
	},
	mounted(){
	},
	methods:{
	}
}
</script>

<style scoped>
</style>
