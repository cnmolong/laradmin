<template>
<a-layout :style="{height: 'calc(100vh - 85px)'}">
	<a-layout-sider :trigger="null" :style="{height: 'calc(100vh - 85px)', backgroundColor: '#ffffff'}">
		<div class="user-info-top">
			<a-avatar :size="70" :src="user.avatar">{{ user.username }}</a-avatar>
			<h2>{{ user.nickname || user.username }}</h2>
			<p><a-tag effect="dark" round size="large" v-for="item in user.roles" :key="item.id">{{ item.title }}</a-tag></p>
		</div>
		<a-menu v-model:selectedKeys="page">
			<a-menu-item-group v-for="(item, index) in menu" :key="index">
				<template #title>{{item.groupName}}</template>
				<a-menu-item :key="item.component" v-for="(item, index) in item.list" @click="openPage(item)">
					<template #icon><component :is="item.icon" /></template>
					{{ item.title }}
				</a-menu-item>
			</a-menu-item-group>
		</a-menu>
	</a-layout-sider>
	<a-layout-content :style="{padding: '10px', overflowY: 'auto'}">
		<component :is="page[0]" :icon="currentComponent.icon" :title="currentComponent.title" />
	</a-layout-content>
</a-layout>
</template>

<script>
import { defineAsyncComponent } from 'vue';

export default {
	name: 'ucenter',
	components: {
		account: defineAsyncComponent(() => import('./user/account.vue')),
		setting: defineAsyncComponent(() => import('./user/setting.vue')),
		password: defineAsyncComponent(() => import('./user/password.vue')),
		logs: defineAsyncComponent(() => import('./user/logs.vue'))
		// pushSettings: defineAsyncComponent(() => import('./user/pushSettings.vue')),
		// upToEnterprise: defineAsyncComponent(() => import('./user/upToEnterprise.vue'))
	},
	data(){
		return {
			menu: [
				{
					groupName: "基本设置",
					list: [
						{
							icon: "a-icon-idcard-outlined",
							title: "账号信息",
							component: "account"
						},
						{
							icon: "a-icon-setting-outlined",
							title: "个人设置",
							component: "setting"
						},
						{
							icon: "a-icon-lock-outlined",
							title: "修改密码",
							component: "password"
						},
						// {
						// 	icon: "el-icon-bell",
						// 	title: "通知设置",
						// 	component: "pushSettings"
						// }
					]
				},
				{
					groupName: "数据管理",
					list: [
						// {
						// 	icon: "el-icon-coin",
						// 	title: "存储空间信息",
						// 	component: "space"
						// },
						{
							icon: "a-icon-ie-outlined",
							title: "操作日志",
							component: "logs"
						}
					]
				},
				// {
				// 	groupName: "账号升级",
				// 	list: [
				// 		{
				// 			icon: "el-icon-office-building",
				// 			title: "升级为企业账号",
				// 			component: "upToEnterprise"
				// 		}
				// 	]
				// }
			],
			user: {
				nickname: "Sakuya",
				roles: {}
			},
			page: ["account"],
			currentComponent: {icon: "a-icon-idcard-outlined", title: "账号信息", component: "account"}
		}
	},
	mounted(){
		this.getUserInfo();
	},
	methods:{
		async getUserInfo(){
			let res = await this.$API.auth.user.get();
			if(res.code == 1){
				this.user = res.data
				this.user.roles = res.data.roles
			}
		},
		openPage(item){
			this.page = [item.component]
			this.currentComponent = item
		}
	}
}
</script>

<style scoped>
.user-info-top {text-align: center; margin-top: 20px; border-bottom: 1px solid #e4e7ed;}
.user-info-top h2 {font-size: 18px;margin-top: 5px;}
.user-info-top p {margin: 8px 0 10px 0;}
.ant-menu {background: none;}
.ant-menu .el-menu-item {font-size: 12px;--el-menu-item-height:50px;}
.ant-menu .ant-menu-item-group {border-top: 1px solid #e4e7ed;}
.ant-menu .ant-menu-item-group:first-child {border: 0;}
</style>