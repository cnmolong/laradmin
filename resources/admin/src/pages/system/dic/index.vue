<template>
<a-layout :style="{height: '100%'}">
	<a-layout-sider :style="{backgroundColor: '#ffffff', borderRight: '1px solid #efefef'}">
		<a-layout-header :style="{backgroundColor: '#ffffff', borderBottom: '1px solid #efefef', padding: '0 10px', height: '50px', lineHeight: 'normal', display: 'flex', alignItems: 'center'}">
			<a-input placeholder="关键字进行过滤" v-model:value="dicTypeFilterText"/>
			<a-button type="primary" @click="add()" style="margin-left: 10px;"><AIconPlusOutlined /></a-button>
		</a-layout-header>
		<a-layout-content :style="{padding: '10px'}">
			<a-directory-tree ref="menu" :tree-data="dicTypeList" @select="typeClick" :fieldNames="{children:'children', title:'title', key:'id'}" v-model:expandedKeys="expandedKeys" v-model:selectedKeys="selectedKeys">
				<template #title="node">
					<a-dropdown :trigger="['contextmenu']">
						<span>{{ node.title }}</span>
						<template #overlay>
							<a-menu @click="({ key: menuKey }) => onContextMenuClick(node, menuKey)">
								<a-menu-item key="add">添加子菜单</a-menu-item>
								<a-menu-item key="delete">删除菜单</a-menu-item>
							</a-menu>
						</template>
					</a-dropdown>
				</template>
			</a-directory-tree>
		</a-layout-content>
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
			dicTypeList: [],
			menuProps: {
				label: (data)=>{
					return data.title
				}
			},
			selectedKeys: [],
			expandedKeys: [],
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
		this.getDicTypeList();
	},
	methods:{
		async getDicTypeList(){
			let res = await this.$API.system.dictionary.category.get({is_tree: 1})
			if(res.code == 1){
				this.dicTypeList = res.data;
			}
		},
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
.ant-tree-switcher-noop{display: none !important;}
</style>
