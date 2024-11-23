<template>
<a-layout :style="{height: '100%'}">
	<a-layout-sider :style="{backgroundColor: '#ffffff', borderRight: '1px solid #efefef'}">
		<a-tree ref="menu" :tree-data="dicTypeList" @select="typeClick" :fieldNames="{children:'children', title:'title', key:'id'}" :blockNode="true" defaultExpandAll>
			<template #title="node">
				<span><component :is="node.icon ? node.icon : 'a-icon-file-outlined'" /> {{ node.title }}</span>
			</template>
		</a-tree>
	</a-layout-sider>
	<a-layout class="admin-page-main">
		<a-layout-content>
			<list :category_id="dicTypeId" />
		</a-layout-content>
	</a-layout>
</a-layout>
</template>

<script>
import list from './list'

export default {
	name: "system.dic",
	components: {
		list
	},
	data(){
		return {
			menuloading: false,
			dicTypeList: [
				{id: 0, title: '系统日志', icon: 'a-icon-folder-open-outlined', children: [
					{id: 1, title: 'GET', icon: 'a-icon-file-outlined'},
					{id: 2, title: 'POST', icon: 'a-icon-file-outlined'},
					{id: 3, title: 'DELETE', icon: 'a-icon-file-outlined'},
					{id: 4, title: 'PUT', icon: 'a-icon-file-outlined'},
				]}
			],
			dicTypeId: 0,
			dicTypeFilterText: ""
		}
	},
	watch: {
		dicTypeFilterText(val){
			this.$refs.menu.filter(val);
		}
	},
	mounted(){
	},
	methods:{
		typeClick(){

		},
		onContextMenuClick(node, menuKey){
			switch(menuKey){
				case 'add':
					this.add(node)
					break;
				case 'delete':
					this.delMenu(node)
					break;
			}
		}
	}
}
</script>

<style scoped>
</style>
