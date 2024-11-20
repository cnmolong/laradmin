<template>
<div v-if="pageLoading">
	<a-layout :style="{padding: '20px'}">
		<a-skeleton avatar :paragraph="{ rows: 4 }" />
	</a-layout>
</div>
<work v-if="dashboard=='1'" @on-mounted="onMounted"></work>
<widgets v-else @on-mounted="onMounted"></widgets>
</template>

<script>
import { defineAsyncComponent } from 'vue';
const work = defineAsyncComponent(() => import('./work'));
const widgets = defineAsyncComponent(() => import('./widgets'));

export default {
	name: "dashboard",
	components: {
		work,
		widgets
	},
	data(){
		return {
			pageLoading: true,
			dashboard: '0'
		}
	},
	created(){
		this.dashboard = this.$TOOL.data.get("USER_INFO").dashboard || '0';
	},
	mounted(){

	},
	methods: {
		onMounted(){
			this.pageLoading = false
		}
	}
}
</script>

<style scoped>
</style>