<template>
	<div v-if="navMenus.length<=0" style="padding:20px;">
		<a-alert message="无子集菜单" type="info" />
	</div>
	<template v-for="navMenu in navMenus" v-bind:key="navMenu">
		<template v-if="!hasChildren(navMenu)">
			<a-menu-item :key="navMenu.path">
				<component :is="'a-icon-file-text-outlined'"/>
				<span>{{navMenu.meta.title}}</span>
			</a-menu-item>
		</template>
		<template v-else>
			<a-sub-menu :key="navMenu.path">
				<template #title>
					<component :is="'a-icon-file-text-outlined'"/>
					<span>{{navMenu.meta.title}}</span>
				</template>
				<NavMenu :navMenus="navMenu.children"></NavMenu>
			</a-sub-menu>
		</template>
	</template>
</template>

<script>
export default {
	name: 'NavMenu',
	props: ['navMenus'],
	data() {
		return {}
	},
	methods: {
		hasChildren(item) {
			return item.children && !item.children.every(item => item.meta.hidden)
		}
	}
}
</script>
