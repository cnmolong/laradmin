<template>
<a-layout :style="{height: '100%'}">
	<a-layout-sider :style="{backgroundColor: '#ffffff', borderRight: '1px solid #efefef', padding: '10px'}">
		<a-directory-tree ref="menu" :tree-data="dicTypeList" @select="typeClick" :fieldNames="{children:'children', title:'title', key:'id'}" defaultExpandAll v-model:expandedKeys="expandedKeys" v-model:selectedKeys="selectedKeys"></a-directory-tree>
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
				{id: 0, title: '系统日志', children: [
					{id: 1, title: 'GET'},
					{id: 2, title: 'POST'},
					{id: 3, title: 'DELETE'},
					{id: 4, title: 'PUT'},
				]}
			],
			expandedKeys: [],
			selectedKeys: [],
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
